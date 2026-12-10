<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Route;

// Public Citizen Portal Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/layanan-surat', [FrontendController::class, 'layananSurat'])->name('layanan-surat');
Route::get('/cek-surat/{token?}', [FrontendController::class, 'cekSurat'])->name('cek-surat');

Route::get('/verifikasi-surat/{token}', [SuratController::class, 'verifikasi'])
    ->name('surat.verifikasi');

Route::get('/admin/kas/{kas}/laporan/cetak', [LaporanKeuanganController::class, 'cetak'])
    ->middleware(['auth', 'active'])
    ->name('kas.laporan.cetak');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/admin/surat/{surat}/pdf', [SuratController::class, 'pdf'])
        ->name('surat.pdf');

    Route::get('/admin/laporan/penduduk', [LaporanController::class, 'penduduk'])
        ->name('laporan.penduduk');
    Route::get('/admin/laporan/penduduk/excel', [LaporanController::class, 'pendudukExcel'])
        ->name('laporan.penduduk.excel');
    Route::get('/admin/laporan/kartu-keluarga', [LaporanController::class, 'kartuKeluarga'])
        ->name('laporan.kartu-keluarga');
    Route::get('/admin/laporan/kartu-keluarga/excel', [LaporanController::class, 'kartuKeluargaExcel'])
        ->name('laporan.kartu-keluarga.excel');
});
