<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VillageController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Routes Publik dan Otentikasi)
|--------------------------------------------------------------------------
*/

// Route Beranda (Root) - Tetap ke VillageController untuk halaman utama publik
Route::get('/', [VillageController::class, 'showDashboard'])->name('desa.home'); 

// =========================================================================
// ROUTE HALAMAN KONTEN DESA (Memanggil VillageController) - DINAMIS
// =========================================================================

// Halaman Profil Desa
Route::get('/profil', [VillageController::class, 'showProfile'])->name('desa.profile');

// Halaman Data Penduduk
Route::get('/penduduk', [VillageController::class, 'showPopulation'])->name('desa.population');

// Halaman APB Desa
Route::get('/apb', [VillageController::class, 'showApd'])->name('desa.apb'); 

// Halaman Potensi Desa
Route::get('/potensi', [VillageController::class, 'showPotensi'])->name('desa.potensi');

// Halaman DAFTAR BERITA (Index)
Route::get('/berita', [VillageController::class, 'showBerita'])->name('desa.news.index');

// Halaman DETAIL BERITA (Dinamis)
Route::get('/berita/{slug}', [VillageController::class, 'showDetailBerita'])->name('desa.news.show');

// =========================================================================
// ROUTE LARAVEL BREEZE (OTENTIKASI & PENGALIHAN ADMIN)
// =========================================================================

// SOLUSI UTAMA: Rute 'dashboard' sekarang hanya berfungsi sebagai pengalih (redirect).
Route::get('/dashboard', function () {
    // Ganti '/admin' di bawah ini JIKA rute admin Filament Anda berbeda.
    return redirect()->to('/admin'); 
})->middleware(['auth', 'verified'])->name('dashboard');

// Tambahkan rute admin panel utama (ini opsional jika Filament sudah memiliki provider untuk /admin)
// Route::get('/admin', function () {
//     return redirect()->route('filament.admin.pages.dashboard'); 
// })->middleware(['auth', 'verified'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =========================================================================
// !!! SOLUSI PENTING UNTUK ERROR 'Route [login] not defined.' !!!
// Baris ini memuat semua route otentikasi (login, register, logout, dll.) dari Laravel Breeze.
// =========================================================================
require __DIR__.'/auth.php';
