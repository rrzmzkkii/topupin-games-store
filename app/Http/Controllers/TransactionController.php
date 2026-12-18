<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    // Menyimpan pesanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'game' => 'required|string',
            'user_id' => 'required|string',
            'server_id' => 'nullable|string',
            'nominal' => 'required|string',
            'harga' => 'required|integer',
            'pembayaran' => 'required|string',
        ]);

        if (!Auth::check()) {
            session(['pending_order' => $data]);

            return redirect('/login')
                ->with('success', 'Login untuk melanjutkan pesanan.');
        }

        $this->buatTransaksi($data);

        return redirect('/riwayat')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    // Membuat transaksi dengan batas waktu 15 menit
    public function buatTransaksi($data)
    {
        return Transaction::create([
            'customer_id' => Auth::id(),
            'kode_transaksi' => 'TOP-' . strtoupper(uniqid()),
            'game' => $data['game'],
            'user_id' => $data['user_id'],
            'server_id' => $data['server_id'] ?? null,
            'nominal' => $data['nominal'],
            'harga' => $data['harga'],
            'pembayaran' => $data['pembayaran'],
            'status' => 'Pending',
            'expired_at' => now()->addMinutes(15),
        ]);
    }

    // Menampilkan riwayat dan mengecek pesanan kedaluwarsa
    public function index()
    {
        Transaction::where('customer_id', Auth::id())
            ->where('status', 'Pending')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', now())
            ->update([
                'status' => 'Dibatalkan',
            ]);

        $transaksi = Transaction::where('customer_id', Auth::id())
            ->latest()
            ->get();

        return view('riwayat', compact('transaksi'));
    }

    // Upload bukti pembayaran
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $transaksi = Transaction::where('id', $id)
            ->where('customer_id', Auth::id())
            ->firstOrFail();

        if ($transaksi->status !== 'Pending') {
            return back()->with('error', 'Pesanan sudah tidak dapat diubah.');
        }

        if ($transaksi->expired_at && $transaksi->expired_at->isPast()) {
            $transaksi->update([
                'status' => 'Dibatalkan',
            ]);

            return back()->with('error', 'Waktu pembayaran sudah habis.');
        }

        if ($transaksi->bukti_pembayaran) {
            Storage::disk('public')->delete($transaksi->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        $transaksi->update([
            'bukti_pembayaran' => $path,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }
}