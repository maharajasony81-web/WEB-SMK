<?php

use App\Http\Controllers\Admin\{BeritaController, DashboardController, GaleriController, KontakController, PengumumanController, ProfilController};
use App\Http\Controllers\{AuthController, GuestController};
use Illuminate\Support\Facades\Route;

// Guest
Route::controller(GuestController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/berita', 'berita')->name('berita');
    Route::get('/berita/{slug}', 'beritaDetail')->name('berita.detail');
    Route::get('/pengumuman', 'pengumuman')->name('pengumuman');
    Route::get('/galeri', 'galeri')->name('galeri');
    Route::get('/kontak', 'kontak')->name('kontak');
});

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update']);
    Route::get('/kontak', [KontakController::class, 'edit'])->name('kontak');
    Route::put('/kontak', [KontakController::class, 'update']);
    Route::resource('berita', BeritaController::class)->except('show')->parameters(['berita' => 'id']);
    Route::resource('pengumuman', PengumumanController::class)->except('show')->parameters(['pengumuman' => 'id']);
    Route::resource('galeri', GaleriController::class)->except('show')->parameters(['galeri' => 'id']);
    Route::delete('/foto/{id}', [GaleriController::class, 'hapusFoto'])->name('foto.hapus');
});
