<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OpacController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;

Route::get('/', [OpacController::class, 'index'])->name('opac.index');
Route::get('/opac', [OpacController::class, 'index'])->name('opac.search');
Route::get('/opac/{buku}', [OpacController::class, 'show'])->name('opac.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class);

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');

    Route::get('/peminjaman/cari-anggota', [PeminjamanController::class, 'cariAnggota'])
        ->name('peminjaman.cariAnggota');

    Route::get('/peminjaman/cari-buku', [PeminjamanController::class, 'cariBuku'])
        ->name('peminjaman.cariBuku');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');

    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');

    Route::get('/pengembalian/cari-peminjaman', [PengembalianController::class, 'cariPeminjaman'])
        ->name('pengembalian.cariPeminjaman');

    Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    Route::get('/pengembalian/{pengembalian}', [PengembalianController::class, 'show'])->name('pengembalian.show');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});