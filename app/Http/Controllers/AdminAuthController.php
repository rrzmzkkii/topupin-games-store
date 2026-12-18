<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class AdminAuthController extends Controller
{
    // Halaman login admin
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role !== 'admin') {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun ini bukan akun admin.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }


public function dashboard(Request $request)
{
    $query = Transaction::query();

    // Pencarian transaksi
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('kode_transaksi', 'like', "%{$search}%")
              ->orWhere('user_id', 'like', "%{$search}%")
              ->orWhere('game', 'like', "%{$search}%");
        });
    }

    // Filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $transaksi = $query->latest()->paginate(15)->withQueryString();

    $total = Transaction::count();

    $pending = Transaction::where('status', 'Pending')->count();

    $berhasil = Transaction::where('status', 'Berhasil')->count();

    $dibatalkan = Transaction::where('status', 'Dibatalkan')->count();

    $pendapatan = Transaction::where('status', 'Berhasil')
        ->sum('harga');

    return view('admin.dashboard', compact(
        'transaksi',
        'total',
        'pending',
        'berhasil',
        'dibatalkan',
        'pendapatan'
    ));
}

    // Mengubah status transaksi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Berhasil,Dibatalkan',
        ]);

        $item = Transaction::findOrFail($id);

        if ($item->status !== 'Pending') {
            return back()->with('error',
                'Transaksi ini sudah tidak berstatus Pending.'
            );
        }

        // Cek apakah pembayaran sudah melewati batas waktu
        if (
            $item->expired_at &&
            $item->expired_at->isPast()
        ) {
            $item->status = 'Dibatalkan';
            $item->save();

            return back()->with('error',
                'Waktu pembayaran sudah habis. Pesanan dibatalkan.'
            );
        }

        $item->status = $request->status;
        $item->save();

        return back()->with('success',
            'Status transaksi berhasil diperbarui!'
        );
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}