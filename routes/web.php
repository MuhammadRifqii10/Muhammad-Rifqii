<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\homeController; // Pastikan huruf kecil/besar sesuai nama file
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman depan untuk umum
Route::get('/', [homeController::class, 'index'])->name('home');

// Rute khusus ADMIN
// Perhatikan: Saya hapus 'verified' dulu supaya tidak menghambat kalau kamu belum setup email
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // Dashboard Admin (Sekarang alamatnya jadi /admin)
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Berita & Kategori
    Route::resource('posts', PostController::class);
    Route::resource('categories', CategoryController::class);

    // Rute upload gambar
    Route::post('upload-image', [PostController::class, 'uploadImage'])->name('posts.uploadImage');
});

// Rute Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';