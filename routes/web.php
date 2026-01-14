<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// 1. Ubah ini agar saat dibuka langsung muncul Login
Route::get('/', function () {
    return view('login'); 
});

// 2. Route untuk menampilkan halaman login (GET)
Route::get('/login', function () {
    return view('login');
})->name('login');

// 3. Route untuk memproses data login (POST)
Route::post('/login', [LoginController::class, 'login']);

// admin route
Route::get('/admin', [AdminController::class, 'admin']);

// routing crud Barang
Route::get('/admin/barang', [AdminController::class, 'barang']);
Route::get('/admin/barang/tambah', [AdminController::class, 'tambah_barang']);
Route::get('/admin/barang/edit/{id}', [AdminController::class, 'edit_barang']);
Route::get('/admin/barang/delete/{id}', [AdminController::class, 'delete_barang']);
Route::post('/admin/barang/simpan', [AdminController::class, 'simpan_barang']);
Route::post('/admin/barang/update/{id}', [AdminController::class, 'update_barang']);

// routing Barang Masuk
Route::get('/admin/barangmasuk', [AdminController::class, 'barang_masuk']);
Route::get('/admin/barangmasuk/tambah', [AdminController::class, 'tambah_barang_masuk']);
Route::post('/admin/barangmasuk/simpan', [AdminController::class, 'simpan_barang_masuk']);
Route::get('/admin/barangmasuk/delete/{id}', [AdminController::class, 'delete_barang_masuk']);
Route::get('/admin/barangmasuk/edit/{id}', [AdminController::class, 'edit_barang_masuk']);
Route::post('/admin/barangmasuk/update/{id}', [AdminController::class, 'update_barang_masuk']);
// ------

// Routing Barang Keluar
Route::get('/admin/barangkeluar', [AdminController::class, 'barang_keluar']);
Route::get('/admin/barangkeluar/tambah', [AdminController::class, 'tambah_barang_keluar']);
Route::post('/admin/barangkeluar/simpan', [AdminController::class, 'simpan_barang_keluar']);
Route::get('/admin/barangkeluar/edit/{id}', [AdminController::class, 'edit_barang_keluar']);
Route::post('/admin/barangkeluar/update/{id}', [AdminController::class, 'update_barang_keluar']);
Route::get('/admin/barangkeluar/delete/{id}', [AdminController::class, 'delete_barang_keluar']);

// Routing Laporan
Route::get('/admin/laporan', [LaporanController::class, 'index']);
Route::get('/admin/laporan/barang', [LaporanController::class, 'cetak_barang']);