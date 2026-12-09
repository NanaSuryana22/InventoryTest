<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ReportController;

Route::redirect('/', '/produk');

Route::resource('produk', ProductController::class)
    ->parameters(['produk' => 'product'])
    ->except(['show']);

Route::get('/produk/{product}/histori', [
    StockTransactionController::class,
    'history'
])->name('produk.histori');

Route::get('/transaksi', [
    StockTransactionController::class,
    'index'
])->name('transaksi.index');

Route::post('/transaksi', [
    StockTransactionController::class,
    'store'
])->name('transaksi.store');

Route::get('/laporan/stok-menipis', [
    ReportController::class,
    'lowStock'
])->name('reports.low-stock');
