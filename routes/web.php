
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AdminAuthController;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('dashboard');
});

// LOGIN PELANGGAN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// REGISTER PELANGGAN
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

// PESANAN
Route::post('/pesan', [TransactionController::class, 'store']);

// ROUTE PELANGGAN
Route::middleware('auth')->group(function () {

    Route::post('/riwayat/{id}/upload-bukti',
        [TransactionController::class, 'uploadBukti']
    )->name('transaksi.upload-bukti');

    Route::get('/riwayat', [TransactionController::class, 'index']);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


// DASHBOARD ADMIN
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard',
        [AdminAuthController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::post('/admin/transaksi/{id}/status',
        [AdminAuthController::class, 'updateStatus']
    )->name('admin.transactions.status');

});