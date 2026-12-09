<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\StockTransactionController;

// GET: Daftar produk dan pencarian
Route::get('/produk', [ProductController::class, 'index']);

// POST: Tambah produk
Route::post('/produk', [ProductController::class, 'store']);

// POST: Transaksi stok masuk/keluar
Route::post('/transaksi', [StockTransactionController::class, 'store']);
