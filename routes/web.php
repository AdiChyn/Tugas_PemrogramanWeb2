<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusAuthController;

Route::prefix('perpus')->group(function () {
    // Rute Publik (Registrasi & Login)
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Rute Terproteksi (Wajib Login)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        // Khusus Role Pustakawan
        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Koleksi Buku</h1>
                    <p>Selamat datang, Pustakawan! Anda dapat menambah, mengubah, dan menghapus katalog buku perpustakaan di sini.</p>
                    <a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        // Khusus Role Anggota
        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku Mahasiswa</h1>
                    <p>Selamat datang, Anggota! Silakan pilih buku yang ingin Anda pinjam semester ini.</p>
                    <a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});