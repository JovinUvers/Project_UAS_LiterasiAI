<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

/*
| PinjamAset — Aplikasi Peminjaman Aset Perusahaan
| Peran: admin (mengelola aset & menyetujui) · karyawan (meminjam)
*/

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
    Route::post('/masuk', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // Daftar aset, jadwal aset & riwayat peminjaman — semua peran
    Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
    Route::get('/aset/{aset}', [AsetController::class, 'show'])->whereNumber('aset')->name('aset.show');
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');

    // Karyawan: ajukan & batalkan pinjaman
    Route::middleware('peran:karyawan')->group(function () {
        Route::get('/peminjaman/ajukan', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('/peminjaman/{peminjaman}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    });

    // Admin: kelola aset, proses peminjaman, kelola akun
    Route::middleware('peran:admin')->group(function () {
        Route::resource('aset', AsetController::class)->except(['index', 'show'])->parameters(['aset' => 'aset']);

        Route::post('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::post('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::post('/peminjaman/{peminjaman}/selesai', [PeminjamanController::class, 'selesai'])->name('peminjaman.selesai');

        Route::resource('pengguna', PenggunaController::class)->except(['show'])->parameters(['pengguna' => 'pengguna']);
    });
});
