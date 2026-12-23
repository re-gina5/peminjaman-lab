<?php

use App\Http\Controllers\LabController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/katalog');

// LOGIN
Route::get('/login', [LabController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [LabController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('lab.login.submit');

Route::middleware('auth')->group(function () {

    // KATALOG BISA DIAKSES MAHASISWA DAN PETUGAS
    Route::get('/katalog', [LabController::class, 'katalog'])
        ->name('lab.katalog');

    // KHUSUS MAHASISWA
    Route::middleware('mahasiswa')->group(function () {

        Route::get('/riwayat', [LabController::class, 'riwayat'])
            ->name('lab.riwayat');

        Route::post('/peminjaman', [LabController::class, 'ajukan'])
            ->name('lab.peminjaman.ajukan');
    });

    // KHUSUS PETUGAS
    Route::middleware('petugas')->group(function () {

        Route::get('/pengajuan', [LabController::class, 'daftarPengajuan'])
            ->name('lab.pengajuan');

        Route::get('/petugas/alat', [LabController::class, 'daftarAlat'])
            ->name('lab.alat.index');

        Route::post('/petugas/alat', [LabController::class, 'simpanAlat'])
            ->name('lab.alat.simpan');

        Route::put('/petugas/alat/{id}', [LabController::class, 'ubahAlat'])
            ->name('lab.alat.ubah');

        Route::delete('/petugas/alat/{id}', [LabController::class, 'hapusAlat'])
            ->name('lab.alat.hapus');
    });

    // LOGOUT
    Route::post('/logout', [LabController::class, 'logout'])
        ->name('lab.logout');
});
