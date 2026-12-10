<?php

use App\Http\Controllers\Api\WargaSuratController;
use Illuminate\Support\Facades\Route;

Route::prefix('warga')->group(function () {
    // Public endpoints (no auth required)
    Route::post('/cek-nik', [WargaSuratController::class, 'cekNik'])
        ->middleware('throttle:30,1');
    Route::get('/jenis-surat', [WargaSuratController::class, 'jenisSurat']);
    Route::get('/jenis-surat/{id}/fields', [WargaSuratController::class, 'fields']);

    // Submit surat - public but with rate limiting
    Route::post('/surat', [WargaSuratController::class, 'store'])
        ->middleware('throttle:10,1'); // 10 requests per minute

    // Check status by token
    Route::get('/surat/{token}/status', [WargaSuratController::class, 'status']);

    // Download PDF by token (public access for warga)
    Route::get('/surat/{token}/pdf', [WargaSuratController::class, 'pdf']);

    // Verification page (existing, but also accessible via API)
    Route::get('/verifikasi/{token}', [WargaSuratController::class, 'verifikasi']);
});
