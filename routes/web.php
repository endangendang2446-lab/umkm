<?php

use App\Http\Controllers\authcontroller;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\kategoricontroller;
use App\Http\Controllers\kelolausercontroller;
use App\Http\Controllers\mitracontroller;
use App\Http\Controllers\produkcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', [homecontroller::class, 'index']);

Route::get('/beranda', [homecontroller::class, 'index'])->name('beranda');

Route::get('/login', [authcontroller::class, 'login'])->name('login');
Route::post('/login', [authcontroller::class, 'login_post'])->name('login.post');

Route::get('/daftar', [authcontroller::class, 'daftar'])->name('daftar');

Route::get('/dashboard', [dashboardcontroller::class, 'index'])->name('dashboard');
Route::get('/admin/users', [kelolausercontroller::class, 'admin'])->name('kelolauser');
Route::get('/admin/kategori', [kategoricontroller::class, 'admin'])->name('admin.kategori');
Route::get('/admin/produk', [produkcontroller::class, 'admin'])->name('admin.produk');
Route::get('/admin/mitra', [mitracontroller::class, 'admin'])->name('admin.mitra');

Route::get('/produk', [produkcontroller::class, 'index'])->name('produk');
Route::get('/produk/tambah', [produkcontroller::class, 'tambah'])->name('produk.tambah');
Route::get('/menu', [produkcontroller::class, 'menu'])->name('menu');

Route::get('/kategori', [kategoricontroller::class, 'index'])->name('kategori');
