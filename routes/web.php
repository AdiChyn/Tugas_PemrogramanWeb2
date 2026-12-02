<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LaporanController;

// Login
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin']);
Route::get('/logout', [AuthController::class, 'logout']);

// Dashboard & Protected Routes
Route::group(['middleware' => 'auth.session'], function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Barang
    Route::get('/barang', [BarangController::class, 'index']);
    Route::post('/barang/export/excel', [BarangController::class, 'exportExcel']);
    Route::post('/barang/export/pdf', [BarangController::class, 'exportPdf']);
    Route::get('/barang/create', [BarangController::class, 'create']);
    Route::post('/barang', [BarangController::class, 'store']);
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit']);
    Route::put('/barang/{id}', [BarangController::class, 'update']);
    Route::delete('/barang/{id}', [BarangController::class, 'destroy']);
    
    // Barang Masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::post('/barang-masuk/export/excel', [BarangMasukController::class, 'exportExcel']);
    Route::post('/barang-masuk/export/pdf', [BarangMasukController::class, 'exportPdf']);
    Route::get('/barang-masuk/create', [BarangMasukController::class, 'create']);
    Route::post('/barang-masuk', [BarangMasukController::class, 'store']);
    Route::delete('/barang-masuk/{id}', [BarangMasukController::class, 'destroy']);
    
    // Barang Keluar
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index']);
    Route::post('/barang-keluar/export/excel', [BarangKeluarController::class, 'exportExcel']);
    Route::post('/barang-keluar/export/pdf', [BarangKeluarController::class, 'exportPdf']);
    Route::get('/barang-keluar/create', [BarangKeluarController::class, 'create']);
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store']);
    Route::delete('/barang-keluar/{id}', [BarangKeluarController::class, 'destroy']);
    
    // Supplier
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::get('/supplier/create', [SupplierController::class, 'create']);
    Route::post('/supplier', [SupplierController::class, 'store']);
    Route::get('/supplier/{id}/edit', [SupplierController::class, 'edit']);
    Route::put('/supplier/{id}', [SupplierController::class, 'update']);
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy']);
    
    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/barang', [LaporanController::class, 'barang']);
    Route::get('/laporan/barang/export/excel', [LaporanController::class, 'exportBarangExcel']);
    Route::get('/laporan/barang/export/pdf', [LaporanController::class, 'exportBarangPdf']);
    Route::get('/laporan/masuk', [LaporanController::class, 'masuk']);
    Route::get('/laporan/masuk/export/excel', [LaporanController::class, 'exportMasukExcel']);
    Route::get('/laporan/masuk/export/pdf', [LaporanController::class, 'exportMasukPdf']);
    Route::get('/laporan/keluar', [LaporanController::class, 'keluar']);
    Route::get('/laporan/keluar/export/excel', [LaporanController::class, 'exportKeluarExcel']);
    Route::get('/laporan/keluar/export/pdf', [LaporanController::class, 'exportKeluarPdf']);
    Route::get('/laporan/stok', [LaporanController::class, 'stok']);
    Route::get('/laporan/stok/export/excel', [LaporanController::class, 'exportStokExcel']);
    Route::get('/laporan/stok/export/pdf', [LaporanController::class, 'exportStokPdf']);
});