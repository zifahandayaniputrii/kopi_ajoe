<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BaristaController;
use App\Http\Controllers\UserController;

// 1. HALAMAN UTAMA & LOGIN
Route::get('/', [HomeController::class, 'index']);
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// 2. LOGOUT
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// 3. ROUTE KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/gerobak', function () { return view('admin.gerobak'); })->name('gerobak');
    
    // Rute Produk
    Route::get('/produk', [DashboardController::class, 'daftarProduk'])->name('produk');
    Route::post('/produk', [DashboardController::class, 'storeProduk'])->name('produk.store');
    Route::put('/produk/{id}', [DashboardController::class, 'updateProduk'])->name('produk.update');
    Route::delete('/produk/{id}', [DashboardController::class, 'destroyProduk'])->name('produk.destroy');

    Route::get('/peta', [DashboardController::class, 'peta'])->name('peta');

    // PERBAIKAN: Hapus duplikasi prefiks 'admin/' dan 'admin.' karena sudah di-handle oleh group
    Route::post('/gerobak/store', [DashboardController::class, 'storeGerobak'])->name('gerobak.store');

    // Manajemen Transaksi (Cukup tulis sekali saja)
    Route::get('/transaksi', [DashboardController::class, 'transaksi'])->name('transaksi');

    // Manajemen Akun Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// 4. ROUTE KHUSUS BARISTA
Route::middleware(['auth'])->prefix('barista')->name('barista.')->group(function () {
    Route::get('/dashboard', [BaristaController::class, 'index'])->name('dashboard');
    Route::post('/update-stok', [BaristaController::class, 'updateStok'])->name('updateStok');
    Route::get('/peta', [BaristaController::class, 'peta'])->name('peta');
    Route::post('/update-lokasi', [BaristaController::class, 'updateLokasi'])->name('updateLokasi');
    Route::get('/riwayat', [BaristaController::class, 'riwayat'])->name('riwayat');
});

// 5. API ENDPOINTS
Route::middleware(['auth'])->group(function () {
    Route::post('/api/update-lokasi', [TrackingController::class, 'update']);
    Route::get('/get-lokasi-terkini', [TrackingController::class, 'getLokasiTerkini']);
});

use App\Http\Controllers\KendaraanController; // Sesuaikan dengan nama controller Anda

// Route untuk mengupdate koordinat kendaraan dari halaman peta
Route::put('/admin/gerobak/update-koordinat', [KendaraanController::class, 'updateKoordinat'])->name('admin.gerobak.updateKoordinat');