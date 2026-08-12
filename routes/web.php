<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PdfSplitController; 
use App\Http\Controllers\OcrController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DownloadController; 
use App\Http\Controllers\KabagController; // <-- BARU: Import KabagController
use Illuminate\Support\Facades\Route;

// =========================
// LANDING PAGE
// =========================
Route::get('/', function () {
    return redirect('/dashboard');
});

// =========================
// DASHBOARD & SISTEM CORE
// =========================
Route::middleware(['auth', 'verified'])->group(function () {

    /* ------------------------------------------------------------
     * A. JALUR KHUSUS STAF (Operator)
     * Hanya Staf yang boleh mengunggah berkas & memproses OCR
     * ------------------------------------------------------------ */
    Route::middleware(['role:staf'])->group(function () {
        // Halaman Upload
        Route::get('/upload', [DashboardController::class, 'upload'])->name('upload');

        // OCR Deteksi Halaman IA/Laporan (UI Upload)
        Route::post('/ocr/detect', [OcrController::class, 'detectPages'])->name('ocr.detect');

        // OCR + Split otomatis
        Route::post('/ocr-split', [OcrController::class, 'hybridDetectAndSplit'])->name('ocr.split');
    });

    /* ------------------------------------------------------------
     * B. JALUR KHUSUS KABAG (Auditor / Pengawas)
     * Hanya Kabag yang boleh melihat log audit manipulasi data
     * ------------------------------------------------------------ */
    Route::middleware(['role:kabag'])->group(function () {
        // Halaman Pemantauan Audit Log
        Route::get('/kabag/audit-log', [KabagController::class, 'auditLog'])->name('kabag.audit');
    });

    /* ------------------------------------------------------------
     * C. JALUR BERSAMA (Staf & Kabag)
     * Kedua peran sama-sama berhak melihat dashboard, profil, 
     * histori umum, dan mengunduh berkas.
     * ------------------------------------------------------------ */
    Route::middleware(['role:staf,kabag'])->group(function () {
        // Dashboard utama
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Histori & Hapus Histori
        Route::get('/history', [DashboardController::class, 'history'])->name('history');
        Route::delete('/history/{id}', [DashboardController::class, 'deleteHistory'])->name('history.delete');

        // Profil & Ganti Password
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

        // Download Berkas Terenkripsi
        Route::get('/download/{file}', [DownloadController::class, 'downloadFile'])->name('download');
    });
});
    
// =========================
// PROFIL BAWAAN BREEZE
// =========================
Route::middleware('auth')->group(function () {
    Route::get('/profile-settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile-settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile-settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AUTH ROUTES (login, register, forgot password)
require __DIR__ . '/auth.php';