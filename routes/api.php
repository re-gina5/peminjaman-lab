<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;

// ==========================================
// API KATALOG ALAT
// ==========================================

Route::get('/alat', [LabController::class, 'apiAlat']);

// ==========================================
// API KHUSUS MAHASISWA
// ==========================================

Route::middleware(['auth:sanctum', 'mahasiswa'])->group(function () {

    // Mengajukan peminjaman alat
    Route::post('/peminjaman', [LabController::class, 'apiAjukan']);

});

// ==========================================
// API KHUSUS PETUGAS
// ==========================================

Route::middleware(['auth:sanctum', 'petugas'])
    ->prefix('petugas')
    ->group(function () {

        // Melihat seluruh pengajuan
        Route::get('/peminjaman', [LabController::class, 'apiDaftarPengajuan']);

        // Menyetujui pengajuan
        Route::post('/peminjaman/{id}/setujui', [LabController::class, 'apiSetujui']);

        // Menolak pengajuan
        Route::post('/peminjaman/{id}/tolak', [LabController::class, 'apiTolak']);

        // Menyerahkan alat
        Route::post('/peminjaman/{id}/serahkan', [LabController::class, 'apiSerahkan']);

        // Mengonfirmasi pengembalian alat
        Route::post('/peminjaman/{id}/kembalikan', [LabController::class, 'apiKembalikan']);

    });