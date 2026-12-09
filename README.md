# Inventory Management System

Aplikasi Inventory Management sederhana berbasis Laravel 13, MySQL, dan Livewire 4 untuk mengelola data produk, transaksi stok masuk dan keluar, histori transaksi, serta laporan stok menipis.

Aplikasi ini dirancang untuk membantu operasional gudang dalam mencatat dan memantau persediaan barang secara sederhana, dengan validasi stok dan antarmuka transaksi interaktif.

## Tech Stack

- **Framework:** Laravel 13
- **Backend:** PHP 8.3+
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Template
- **CSS Framework:** Bootstrap 5
- **Interactive UI:** Livewire 4
- **API:** REST API
- **Dependency Management:** Composer

## Features

### 1. Product Management

- Menampilkan daftar produk.
- Menambahkan produk baru.
- Mengedit data produk.
- Menghapus produk yang belum memiliki transaksi.
- Validasi kode produk agar unik.
- Informasi kode produk, nama, satuan, stok, dan harga satuan.
- Pengaturan batas minimum stok setiap produk.

### 2. Product Search

- Pencarian produk berdasarkan kode produk.
- Pencarian produk berdasarkan nama produk.
- Menggunakan query database dengan pencarian `LIKE`.

### 3. Stock Transaction

- Transaksi stok masuk.
- Transaksi stok keluar.
- Pemilihan produk.
- Input jumlah transaksi.
- Input tanggal transaksi.
- Input keterangan transaksi.
- Otomatis memperbarui stok produk setelah transaksi berhasil.
- Daftar transaksi dengan pagination.

### 4. Real-Time Stock Transaction with Livewire

Menggunakan Livewire 4 untuk membuat form transaksi stok yang interaktif tanpa memerlukan frontend framework terpisah.

Features:

- Dynamic product selection.
- Menampilkan informasi stok saat ini secara real-time.
- Menampilkan batas minimum stok produk.
- Real-time stock calculation preview.
- Preview perubahan stok untuk transaksi masuk dan keluar.
- Peringatan ketika jumlah transaksi keluar melebihi stok tersedia.
- Peringatan ketika perkiraan stok akhir mencapai atau berada di bawah batas minimum.
- Loading indicator ketika transaksi sedang disimpan.
- Validasi input di sisi server.
- Integrasi dengan `StockTransactionService` untuk menjaga konsistensi logika bisnis.

Livewire hanya digunakan pada form transaksi stok. Halaman produk, histori transaksi, laporan, dan REST API tetap menggunakan implementasi Laravel Controller dan Blade.

### 5. Stock Validation

- Mencegah stok menjadi negatif.
- Memeriksa ketersediaan stok sebelum transaksi keluar.
- Menolak transaksi jika jumlah pengeluaran melebihi stok tersedia.
- Menampilkan pesan kesalahan yang informatif.
- Menggunakan database transaction dan row-level locking untuk menjaga konsistensi stok ketika terjadi transaksi bersamaan.
- Menggunakan satu service bisnis yang sama untuk transaksi melalui web, Livewire, maupun API.

### 6. Product Transaction History

- Melihat histori transaksi berdasarkan produk.
- Menampilkan tanggal transaksi.
- Menampilkan jenis transaksi (masuk/keluar).
- Menampilkan jumlah barang.
- Menampilkan keterangan transaksi.
- Mengurutkan histori dari transaksi terbaru.
- Pagination untuk histori transaksi.

### 7. Low Stock Report

- Menampilkan daftar produk dengan stok mencapai atau di bawah batas minimum.
- Pengaturan batas minimum stok secara individual untuk setiap produk.
- Status stok:
  - Aman: stok lebih besar dari batas minimum.
  - Menipis: stok lebih kecil atau sama dengan batas minimum.
  - Habis: stok sama dengan nol.
- Menampilkan jumlah produk yang masuk kategori stok menipis.
- Mengurutkan produk berdasarkan jumlah stok terendah.

### 8. REST API

- `GET /api/produk` — Menampilkan daftar produk.
- `POST /api/produk` — Menambahkan produk.
- `POST /api/transaksi` — Membuat transaksi stok masuk/keluar.
- Pencarian produk berdasarkan kode atau nama.
- Response JSON dengan format sukses dan error yang konsisten.
- Validasi stok melalui service yang sama dengan aplikasi web dan Livewire.

### 9. Database

- Laravel Database Migration.
- Database Seeder.
- Relasi One-to-Many antara Product dan StockTransaction.
- Foreign key untuk menjaga integritas data.
- Minimum stock threshold untuk setiap produk.

---

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/NanaSuryana22/InventoryTest.git

cd InventoryTest
```

### 2. Install Dependencies

Install seluruh dependency Laravel dan Livewire menggunakan Composer:

```bash
composer install
```

Pastikan PHP CLI memiliki ekstensi ZIP aktif atau tersedia aplikasi `unzip` / `7z` untuk proses ekstraksi dependency Composer.

### 3. Setup Environment

Copy file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Kemudian sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_test
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database `inventory_test` sudah dibuat di MySQL atau MariaDB.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migration and Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat seluruh tabel yang diperlukan dan memasukkan beberapa data dummy produk.

### 6. Clear Application Cache

```bash
php artisan optimize:clear
```

### 7. Run Application

```bash
php artisan serve
```

Buka aplikasi melalui browser:

http://127.0.0.1:8000

---

## Application Pages

| Page | URL | Description |
|---|---|---|
| Product List | `/produk` | Menampilkan daftar produk |
| Add Product | `/produk/create` | Menambahkan produk |
| Edit Product | `/produk/{id}/edit` | Mengedit produk |
| Stock Transaction | `/transaksi` | Form transaksi interaktif dan daftar transaksi |
| Product History | `/produk/{id}/histori` | Histori transaksi per produk |
| Low Stock Report | `/laporan/stok-menipis` | Laporan stok menipis |

---

## API Documentation

Base URL:

```text
http://127.0.0.1:8000/api
```

All API requests should use the following headers:

```text
Accept: application/json
Content-Type: application/json
```

### 1. GET /api/produk

Menampilkan seluruh produk.

Endpoint:

```http
GET /api/produk
```

Contoh request:

```text
GET http://127.0.0.1:8000/api/produk
```

Pencarian produk menggunakan query parameter `q`:

```text
GET http://127.0.0.1:8000/api/produk?q=buku
```

Contoh response sukses:

```json
{
    "success": true,
    "message": "Data produk berhasil diambil.",
    "data": [
        {
            "id": 1,
            "code": "BRG-001",
            "name": "Buku Tulis",
            "unit": "pcs",
            "stock": 100,
            "minimum_stock": 20,
            "price": "4500.00"
        }
    ],
    "errors": []
}
```

### 2. POST /api/produk

Menambahkan produk baru.

Endpoint:

```http
POST /api/produk
```

Example request:

```json
{
    "code": "BRG-005",
    "name": "Pensil 2B",
    "unit": "pcs",
    "stock": 50,
    "minimum_stock": 10,
    "price": 2500
}
```

Field description:

| Field | Type | Required |
|---|---|---|
| code | String | Yes |
| name | String | Yes |
| unit | String | Yes |
| stock | Integer | No |
| minimum_stock | Integer | No |
| price | Numeric | Yes |

Default values:

- `stock`: 0
- `minimum_stock`: 10

Success status: `201 Created`

### 3. POST /api/transaksi

Membuat transaksi stok masuk atau keluar.

Endpoint:

```http
POST /api/transaksi
```

Example request - Stock In:

```json
{
    "product_id": 1,
    "type": "masuk",
    "quantity": 20,
    "transaction_date": "2026-12-09",
    "notes": "Pembelian stok baru"
}
```

Example request - Stock Out:

```json
{
    "product_id": 1,
    "type": "keluar",
    "quantity": 5,
    "transaction_date": "2026-12-09",
    "notes": "Pengeluaran barang"
}
```

Field description:

| Field | Type | Required |
|---|---|---|
| product_id | Integer | Yes |
| type | String | Yes |
| quantity | Integer | Yes |
| transaction_date | Date | Yes |
| notes | String | No |

Supported transaction types:

- `masuk`
- `keluar`

Success status: `201 Created`

Error status: `422 Unprocessable Entity`

Example error response when stock is insufficient:

```json
{
    "success": false,
    "message": "Transaksi gagal diproses.",
    "data": null,
    "errors": {
        "quantity": [
            "Stok Buku Tulis tidak mencukupi. Stok tersedia: 3, jumlah yang diminta: 10."
        ]
    }
}
```

---

## Livewire Implementation

Livewire 4 is used to provide a reactive stock transaction form.

Component location:

```text
app/Livewire/Transactions/StockForm.php
```

Blade view location:

```text
resources/views/livewire/transactions/stock-form.blade.php
```

The Livewire component provides:

1. Dynamic product selection.
2. Real-time stock information.
3. Real-time transaction quantity updates.
4. Stock-in and stock-out preview calculations.
5. Insufficient stock warnings.
6. Minimum stock warnings.
7. Loading state during form submission.
8. Server-side validation before saving transactions.

Livewire does not replace the existing stock transaction business logic. It calls the same `StockTransactionService` used by the regular web controller and REST API.

---

## Stock Management Business Logic

All stock transactions are handled by:

```text
app/Services/StockTransactionService.php
```

The service is responsible for:

1. Retrieving the selected product.
2. Locking the product database row using `lockForUpdate()`.
3. Checking available stock for outgoing transactions.
4. Updating product stock.
5. Creating the stock transaction record.
6. Rolling back all database changes if the transaction fails.

Stock calculation:

**Stock In**

```text
Current Stock + Incoming Quantity
```

**Stock Out**

```text
Current Stock - Outgoing Quantity
```

An outgoing transaction is rejected when the requested quantity exceeds the available stock.

All database operations are wrapped in a database transaction to maintain data consistency.

The same service is used by:

- Regular web transactions.
- Livewire interactive transactions.
- REST API transactions.

---

## Low Stock Business Rules

Each product has an individual minimum stock threshold.

Example:

| Product | Current Stock | Minimum Stock | Status |
|---|---:|---:|---|
| Buku Tulis | 100 | 20 | Aman |
| Pulpen | 10 | 15 | Menipis |
| Kertas A4 | 5 | 5 | Menipis |
| Map Plastik | 0 | 10 | Habis |

Products are considered low stock when:

```sql
stock <= minimum_stock
```

The report is accessible through:

```text
/laporan/stok-menipis
```

---

## Project Structure

```text
InventoryTest/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Api/
│   │       │   ├── ProductController.php
│   │       │   └── StockTransactionController.php
│   │       ├── ProductController.php
│   │       ├── StockTransactionController.php
│   │       └── ReportController.php
│   │
│   ├── Livewire/
│   │   └── Transactions/
│   │       └── StockForm.php
│   │
│   ├── Models/
│   │   ├── Product.php
│   │   └── StockTransaction.php
│   │
│   └── Services/
│       └── StockTransactionService.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ProductSeeder.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       ├── livewire/
│       │   └── transactions/
│       │       └── stock-form.blade.php
│       │
│       ├── products/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── _form.blade.php
│       │
│       ├── transactions/
│       │   ├── index.blade.php
│       │   └── history.blade.php
│       │
│       └── reports/
│           └── low-stock.blade.php
│
└── routes/
    ├── api.php
    ├── web.php
    └── console.php
```

---

## Development Notes

- Product stock is initialized when a product is created.
- Existing product stock is not directly editable through the edit form.
- Stock adjustments must be performed through stock-in or stock-out transactions.
- Products with existing transactions cannot be deleted.
- Transaction history is stored in the `stock_transactions` table.
- Minimum stock thresholds can be configured individually for each product.
- Both web and API transactions use the same stock validation service.
- Livewire is used exclusively for the interactive stock transaction form.
- Stock preview is informational; final stock validation is always performed on the server.
- Database transactions and row-level locking are used to help prevent concurrent stock updates from causing negative inventory.

---

## Author

**Nana Suryana**

GitHub: https://github.com/NanaSuryana22
