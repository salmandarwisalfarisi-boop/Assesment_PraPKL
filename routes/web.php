<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Redirect awal ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Siswa & Kunjungan (Bisa diakses Admin & Guru)
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');

    // Area Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('obat', ObatController::class)->except('show');

        // Export Kunjungan
        Route::get('kunjungan/export/excel', [ExcelController::class, 'kunjungan'])->name('kunjungan.export.excel');
        Route::get('kunjungan/export/pdf', [PDFController::class, 'kunjungan'])->name('kunjungan.export.pdf');
        Route::resource('kunjungan', KunjunganController::class)->except(['index', 'show']);
    });
});

require __DIR__.'/auth.php';
