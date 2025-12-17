<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController; 
use App\Http\Controllers\GalleryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Bagian ini mengatur semua jalur/URL yang bisa diakses di website.
*/

// === JALUR UMUM (Bisa diakses siapa saja) ===

// Halaman Depan / Beranda
Route::get('/', [BookController::class, 'publicIndex'])->name('home');

// Halaman Sejarah
Route::get('/sejarah', [BookController::class, 'history'])->name('history');

// Halaman Daftar Toko
Route::get('/daftar-toko', [ShopController::class, 'publicIndex'])->name('shops.public');

// Halaman Detail Toko (Modal tidak butuh ini lagi, tapi bagus untuk SEO)
Route::get('/toko/{id}', [ShopController::class, 'show'])->name('shops.show');

// Halaman Detail Buku
Route::get('/buku/{id}', [BookController::class, 'show'])->name('books.show');

// Halaman Galeri
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('gallery.public');


// === AUTHENTICATION (Login & Logout) ===
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// === JALUR KHUSUS ADMIN (Harus Login Dulu) ===
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // CRUD Buku
    Route::resource('books', BookController::class);

    // CRUD Toko
    Route::resource('shops', ShopController::class); 

    // CRUD Galeri
    Route::resource('galleries', GalleryController::class);
});