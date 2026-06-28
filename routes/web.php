<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\barangController;
use App\Http\Controllers\pelangganController;
use App\Http\Controllers\pemesananController;
use App\Http\Controllers\detailpemesananController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\AuthController;

// GUEST ROUTES
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// AUTHENTICATED ROUTES
Route::middleware(['auth'])->group(function () {
    
    // Dashboard & Awal
    Route::get('/', function () { return redirect()->route('dashboard'); });
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');

    // Barang
    Route::get('/barang', [barangController::class, 'index'])->name('barang');
    Route::get('/barang/create', [barangController::class, 'create'])->name('barang.create');
    Route::post('/barang/create', [barangController::class, 'store'])->name('barang.store');
    Route::delete('/barang/{id}', [barangController::class, 'destroy'])->name('barang.destroy');
    Route::get('/barang/{id}/show', [barangController::class, 'show'])->name('barang.show');
    Route::get('/barang/{id}/edit', [barangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [barangController::class, 'update'])->name('barang.update');

    // Pelanggan
    Route::get('/pelanggan', [pelangganController::class, 'index'])->name('pelanggan');
    Route::get('/pelanggan/create', [pelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan/create', [pelangganController::class, 'store'])->name('pelanggan.store');
    Route::delete('/pelanggan/{id}', [pelangganController::class, 'destroy'])->name('pelanggan.destroy');
    Route::get('/pelanggan/{id}/show', [pelangganController::class, 'show'])->name('pelanggan.show');
    Route::get('/pelanggan/{id}/edit', [pelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/{id}', [pelangganController::class, 'update'])->name('pelanggan.update');

    // Pemesanan
    Route::get('/pemesanan', [pemesananController::class, 'index'])->name('pemesanan');
    Route::get('/pemesanan/create', [pemesananController::class, 'create'])->name('pemesanan.create');
    Route::post('/pemesanan/create', [pemesananController::class, 'store'])->name('pemesanan.store');
    Route::delete('/pemesanan/{id}', [pemesananController::class, 'destroy'])->name('pemesanan.destroy');
    Route::get('/pemesanan/{id}/show', [pemesananController::class, 'show'])->name('pemesanan.show');
    Route::get('/pemesanan/{id}/edit', [pemesananController::class, 'edit'])->name('pemesanan.edit');
    Route::put('/pemesanan/{id}', [pemesananController::class, 'update'])->name('pemesanan.update');

    // Detail Pemesanan
    Route::post('/detailpemesanan/create', [detailpemesananController::class, 'store'])->name('detailpemesanan.store');
    Route::delete('/detailpemesanan/{id}', [detailpemesananController::class, 'destroy'])->name('detailpemesanan.destroy');
});