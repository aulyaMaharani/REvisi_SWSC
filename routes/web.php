<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

// =========================
// HALAMAN AWAL
// =========================
Route::get('/', function () {
    return view('Dashboard.dashboard'); 
})->name('home');

// =========================
// LOGIN & LOGOUT
// =========================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process');

Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'update'])->name('password.update');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// =========================
// HALAMAN SETELAH LOGIN
// =========================
Route::get('/index', [DashboardController::class, 'index'])
    ->name('index')
    ->middleware('auth');

// =========================
// DATA NASABAH
// =========================
// Hapus route duplikat nasabah yang pakai closure
// Diganti 1 route saja, yang benar:
Route::get('/nasabah', [NasabahController::class, 'index'])
    ->name('nasabah')
    ->middleware('auth');

Route::post('/nasabah/simpan', [NasabahController::class, 'store'])->name('nasabah.store');
Route::put('/nasabah/update/{id}', [NasabahController::class, 'update'])->name('nasabah.update');
Route::delete('/nasabah/hapus/{id}', [NasabahController::class, 'destroy'])->name('nasabah.destroy');

// =========================
// DATA SAMPAH
// =========================
Route::get('/sampah', function () {
    return view('Halaman_Utama.data_sampah');
})->name('sampah')->middleware('auth');

Route::get('/master/sampah', [JenisSampahController::class, 'index']);
Route::post('/master/sampah', [JenisSampahController::class, 'store']);
Route::get('/master/sampah/{id}', [JenisSampahController::class, 'show']);
Route::put('/master/sampah/update/{id}', [JenisSampahController::class, 'update']);
Route::delete('/master/sampah/{id}', [JenisSampahController::class, 'destroy']);

// ... (Bagian atas file routes Anda tetap sama) ...


// =========================
// TRANSAKSI
// =========================
Route::middleware('auth')->group(function () {

     // Halaman form transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi');

    Route::post('/transaksi/store', [TransaksiController::class, 'store'])
        ->name('transaksi.store');
        
    // Simpan transaksi awal (PENDING)
    Route::post('/transaksi/simpan-awal', [TransaksiController::class, 'simpanAwal'])
        ->name('transaksi.simpan_awal');

        Route::get(
            '/transaksi/{id}/pembayaran',
            [TransaksiController::class, 'pembayaran']
        )->name('transaksi.pembayaran');
    
        // konfirmasi tunai
        Route::post(
            '/transaksi/konfirmasi-tunai',
            [TransaksiController::class, 'konfirmasiTunai']
        )->name('transaksi.konfirmasi_tunai');        
    
        Route::post(
            '/transaksi/konfirmasi-transfer',
            [TransaksiController::class, 'konfirmasiTransfer']
        )->name('transaksi.konfirmasi_transfer');        

    // Cari no induk nasabah (AJAX)
    Route::get('/nasabah/cari-no-induk', [NasabahController::class, 'cariNoInduk'])
        ->name('nasabah.cari_no_induk');   

});

// =========================
// LAPORAN (FIXED)
// =========================
Route::middleware('auth')->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/data-sampah', [LaporanController::class, 'dataSampah'])
        ->name('laporan.sampah');

    // Halaman utama penimbangan
    Route::get('/laporan/data-penimbangan', [LaporanController::class, 'dataPenimbangan'])
        ->name('laporan.penimbangan');

    // TABUNG (dari transaksi pending)
    Route::post('/laporan/penimbangan/{id}/tabung', [LaporanController::class, 'tabung'])
        ->name('laporan.penimbangan.tabung');

    // BAYAR → pilih metode
    Route::get('/laporan/penimbangan/{id}/bayar', [LaporanController::class, 'bayar'])
        ->name('laporan.penimbangan.bayar');

    // CETAK
    Route::get('/laporan/cetak/penimbangan/{transaksi_id}', [LaporanController::class, 'cetakPenimbangan'])
        ->name('laporan.cetak_penimbangan');
});
