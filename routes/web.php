<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;

Route::redirect('/', '/produk');

Route::resource('produk', ProductController::class)
    ->parameters(['produk' => 'product'])
    ->except(['show']);

Route::get('/transaksi', [
    StockTransactionController::class,
    'index'
])->name('transaksi.index');

Route::post('/transaksi', [
    StockTransactionController::class,
    'store'
])->name('transaksi.store');
