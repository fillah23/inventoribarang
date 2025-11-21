<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Auth Routes (Public)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root to barang if authenticated, else to login
Route::get('/', function () {
    return redirect('/barang');
})->middleware('auth');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    // Routes untuk Barang
    Route::resource('barang', BarangController::class);
    Route::post('barang/{id}/masuk', [BarangController::class, 'barangMasuk'])->name('barang.masuk');
    Route::post('barang/{id}/keluar', [BarangController::class, 'barangKeluar'])->name('barang.keluar');

    // Routes untuk Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    // Routes untuk User Management
    Route::resource('users', UserController::class);
});
