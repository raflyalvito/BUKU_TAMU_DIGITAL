<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemindaianController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Tamu)
|--------------------------------------------------------------------------
*/
Route::get('/', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/tiket/{kode_qr}', [PendaftaranController::class, 'sukses'])->name('pendaftaran.sukses');

/*
|--------------------------------------------------------------------------
| Autentikasi Petugas & Admin
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Portal Petugas (Main Gate & Pos Area Operasional)
|--------------------------------------------------------------------------
*/
Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'aktif', 'peran:petugas'])
    ->group(function () {
        Route::get('/beranda', [KunjunganController::class, 'beranda'])->name('beranda');
        Route::get('/tamu', [KunjunganController::class, 'index'])->name('tamu');
        Route::get('/riwayat', [KunjunganController::class, 'riwayat'])->name('riwayat');
        Route::get('/kunjungan/{kunjungan}', [KunjunganController::class, 'show'])->name('kunjungan.show');

        // Pemindaian QR tersedia untuk kedua pos (Main Gate: check-out final; Operasional: verifikasi & keluar operasional)
        Route::get('/pindai', [PemindaianController::class, 'index'])->name('pindai');
        Route::post('/pindai/cari', [PemindaianController::class, 'cari'])->name('pindai.cari');

        // Check-out Final (Selesai) di Main Gate
        Route::post('/kunjungan/{kunjungan}/checkout', [KunjunganController::class, 'checkout'])->name('kunjungan.checkout');

        // Alihkan tujuan Office/Camp menjadi Area Operasional
        Route::post('/kunjungan/{kunjungan}/alihkan-operasional', [KunjunganController::class, 'alihkanKeOperasional'])->name('kunjungan.alihkan_operasional');

        // Hanya petugas pos area operasional yang dapat memverifikasi masuk & mencatat keluar area operasional
        Route::middleware('pos.operasional')->group(function () {
            Route::post('/kunjungan/{kunjungan}/verifikasi', [VerifikasiController::class, 'store'])->name('kunjungan.verifikasi');
            Route::post('/kunjungan/{kunjungan}/checkout-operasional', [KunjunganController::class, 'checkoutOperasional'])->name('kunjungan.checkout_operasional');
        });
    });

/*
|--------------------------------------------------------------------------
| Portal Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'aktif', 'peran:admin'])
    ->group(function () {
        Route::get('/beranda', [LaporanController::class, 'beranda'])->name('beranda');

        Route::get('/qr-pendaftaran', [PendaftaranController::class, 'qrPendaftaran'])->name('qr-pendaftaran');

        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
        Route::put('/pengguna/{user}', [PenggunaController::class, 'update'])->name('pengguna.update');
        Route::patch('/pengguna/{user}/toggle', [PenggunaController::class, 'toggleAktif'])->name('pengguna.toggle');

        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::put('/pos/{pos}', [PosController::class, 'update'])->name('pos.update');
        Route::patch('/pos/{pos}/toggle', [PosController::class, 'toggleAktif'])->name('pos.toggle');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/ekspor', [LaporanController::class, 'exportCsv'])->name('laporan.ekspor');
        Route::get('/kunjungan/{kunjungan}', [LaporanController::class, 'show'])->name('kunjungan.show');
    });
