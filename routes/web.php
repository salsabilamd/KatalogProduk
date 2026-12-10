<?php
// routes/web.php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');

Route::get('/produk/ekspor', [ProdukController::class, 'ekspor'])->name('produk.ekspor');

Route::resource('produk', ProdukController::class)->only(['index', 'create', 'store']);