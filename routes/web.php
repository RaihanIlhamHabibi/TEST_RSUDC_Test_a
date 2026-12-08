<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ditaruh sebelum resource agar tidak bentrok dengan route {barang}.
    Route::get('barang/export', [BarangController::class, 'export'])->name('barang.export');
    Route::get('barang/{barang}/label', [BarangController::class, 'label'])->name('barang.label');
    Route::resource('barang', BarangController::class);

    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
});
