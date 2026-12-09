# Inventory Management System

Aplikasi inventory sederhana menggunakan Laravel 13 dan MySQL
untuk mengelola data produk serta transaksi stok masuk dan keluar.

## Tech Stack

- Laravel 13
- PHP 8.1+
- MySQL / MariaDB
- Blade Template
- Bootstrap 5
- REST API

## Features

1. CRUD Produk
2. Pencarian produk berdasarkan kode dan nama
3. Transaksi stok masuk
4. Transaksi stok keluar
5. Validasi stok tidak boleh minus
6. REST API produk
7. REST API transaksi stok
8. Database migration dan seeder

## Installation

### 1. Clone repository

git clone https://github.com/NanaSuryana22/InventoryTest

cd inventory-test

### 2. Install dependencies

composer install

### 3. Setup environment

Copy file .env.example menjadi .env.

Atur konfigurasi database:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_test
DB_USERNAME=root
DB_PASSWORD=

### 4. Generate application key

php artisan key:generate

### 5. Run migration and seeder

php artisan migrate --seed

### 6. Run application

php artisan serve

Open:

http://127.0.0.1:8000

## API Documentation

### GET /api/produk

Menampilkan daftar produk.

Query parameter:
- q: Pencarian berdasarkan kode atau nama produk.

### POST /api/produk

Menambahkan produk.

Example:

{
    "code": "BRG-005",
    "name": "Pensil 2B",
    "unit": "pcs",
    "stock": 50,
    "price": 2500
}

### POST /api/transaksi

Input transaksi stok.

Example:

{
    "product_id": 1,
    "type": "keluar",
    "quantity": 5,
    "transaction_date": "2026-12-09",
    "notes": "Pengeluaran barang"
}

Jenis transaksi:
- masuk
- keluar

## Stock Validation

Stock changes are handled by
App\Services\StockTransactionService.

The service uses database transactions and row-level
locking to prevent concurrent stock updates from
causing negative inventory.

If the requested outgoing quantity exceeds available
stock, the transaction is rejected and rolled back.

## Project Structure

app/
  Http/Controllers/
    Api/
  Models/
  Services/

database/
  migrations/
  seeders/

resources/
  views/
    layouts/
    products/
    transactions/

routes/
  api.php
  web.php
