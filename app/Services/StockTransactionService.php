<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockTransactionService
{
    public function create(array $data): StockTransaction
    {
        return DB::transaction(function () use ($data) {

            // Ambil data produk dan kunci baris selama transaksi berjalan.
            $product = Product::query()
                ->whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $data['quantity'];

            // Validasi stok sebelum melakukan transaksi keluar.
            if ($data['type'] === 'keluar' && $product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => [
                        "Stok {$product->name} tidak mencukupi. "
                        . "Stok tersedia: {$product->stock}, "
                        . "jumlah yang diminta: {$quantity}."
                    ]
                ]);
            }

            // Update stok produk.
            if ($data['type'] === 'masuk') {
                $product->stock += $quantity;
            } else {
                $product->stock -= $quantity;
            }

            $product->save();

            // Simpan histori transaksi.
            return StockTransaction::create([
                'product_id' => $product->id,
                'type' => $data['type'],
                'quantity' => $quantity,
                'transaction_date' => $data['transaction_date'],
                'notes' => $data['notes'] ?? null,
            ]);

        }, 5);
    }
}
