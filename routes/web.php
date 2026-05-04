<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/**
 * Rute Publik: Hanya halaman login
 */
Route::get('/login', [LoginController::class, 'index'])->name('login'); // Halaman login
Route::post('/login', [LoginController::class, 'login']); // Proses login
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); // Proses logout

Route::redirect('/', '/login'); // Redirect root ke login sebagai tampilan awal

/**
 * Rute Auth: Seluruh aplikasi kini diproteksi
 * Hanya bisa diakses oleh Admin (setelah login)
 */
// Rute Dashboard dan Detail Buku (Bisa diakses publik/pembaca)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/buku/{buku}', [DashboardController::class, 'show'])->name('dashboard.buku.show');

/**
 * Rute Auth: Fitur administrasi diproteksi
 * Hanya bisa diakses oleh Admin (setelah login)
 */
Route::middleware(['auth'])->group(function () {
    // Resource routes untuk pengelolaan data
    Route::resource('genre', GenreController::class);
    Route::resource('buku', BukuController::class);
});
