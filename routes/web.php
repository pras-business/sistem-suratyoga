<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Sisi User (publik, tidak perlu login)
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::post('/validasi-nik', [UserController::class, 'validasiNik'])->name('user.validasi-nik');
Route::get('/pilih-surat', [UserController::class, 'pilihSurat'])->name('user.pilih-surat');
Route::get('/form-pengajuan/{jenisSuratId}', [UserController::class, 'formPengajuan'])->name('user.form-pengajuan');
Route::post('/submit-pengajuan/{jenisSuratId}', [UserController::class, 'submitPengajuan'])->name('user.submit-pengajuan');
Route::get('/sukses', [UserController::class, 'sukses'])->name('user.sukses');
// Ubah route sukses dari tidak ada param menjadi ada param
Route::get('/sukses/{pengajuanId}', [UserController::class, 'sukses'])->name('user.sukses');

// Cek status pengajuan via AJAX
Route::post('/cek-status', [UserController::class, 'cekStatus'])->name('user.cek-status');

// Validasi QR Surat
Route::get('/validasi', [UserController::class, 'validasiQr'])->name('user.validasi-qr');

// API Form Fields
Route::get('/api/jenis-surat/{id}/fields', [JenisSuratController::class, 'getFields'])->name('api.jenis-surat.fields');

// Sisi Admin (perlu login)
Route::get('/admin', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/penduduk/import', [PendudukController::class, 'importForm'])->name('penduduk.import.form');
    Route::post('/penduduk/import', [PendudukController::class, 'import'])->name('penduduk.import');
    Route::resource('penduduk', PendudukController::class);
    Route::resource('kategori-surat', KategoriSuratController::class);
    Route::resource('jenis-surat', JenisSuratController::class);
    
    // Antrean Surat FIFO
    Route::get('/antrean', [\App\Http\Controllers\AntreanController::class, 'index'])->name('antrean.index');
    Route::post('/antrean/eksekusi', [\App\Http\Controllers\AntreanController::class, 'eksekusiPertama'])->name('antrean.eksekusi');
    Route::get('/antrean/proses/{id}', [\App\Http\Controllers\AntreanController::class, 'proses'])->name('antrean.proses');
    Route::post('/antrean/generate/{id}', [\App\Http\Controllers\AntreanController::class, 'generate'])->name('antrean.generate');

    // Data Permohonan
    Route::get('/permohonan', [\App\Http\Controllers\PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/edit/{id}', [\App\Http\Controllers\PermohonanController::class, 'edit'])->name('permohonan.edit');
    Route::put('/permohonan/update/{id}', [\App\Http\Controllers\PermohonanController::class, 'update'])->name('permohonan.update');
    Route::get('/permohonan/preview/{id}', [\App\Http\Controllers\PermohonanController::class, 'preview'])->name('permohonan.preview');

    // Arsip Digital Surat (Admin)
    Route::get('/arsip', [\App\Http\Controllers\ArsipController::class, 'index'])->name('arsip.index');
    Route::get('/arsip/edit/{id}', [\App\Http\Controllers\ArsipController::class, 'edit'])->name('arsip.edit');
    Route::put('/arsip/update/{id}', [\App\Http\Controllers\ArsipController::class, 'update'])->name('arsip.update');
    Route::delete('/arsip/{id}', [\App\Http\Controllers\ArsipController::class, 'destroy'])->name('arsip.destroy');
});

// Route Download Dokumen (Bisa diakses Publik & Admin)
Route::get('/arsip/download/{id}', [\App\Http\Controllers\ArsipController::class, 'download'])->name('arsip.download');

require __DIR__ . '/auth.php';
