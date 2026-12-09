<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'code' => 'BRG-001',
                'name' => 'Buku Tulis',
                'unit' => 'pcs',
                'stock' => 100,
                'minimum_stock' => 20,
                'price' => 4500,
            ],
            [
                'code' => 'BRG-002',
                'name' => 'Pulpen',
                'unit' => 'pcs',
                'stock' => 80,
                'minimum_stock' => 15,
                'price' => 3000,
            ],
            [
                'code' => 'BRG-003',
                'name' => 'Kertas A4',
                'unit' => 'rim',
                'stock' => 25,
                'minimum_stock' => 5,
                'price' => 55000,
            ],
            [
                'code' => 'BRG-004',
                'name' => 'Map Plastik',
                'unit' => 'pcs',
                'stock' => 45,
                'minimum_stock' => 10,
                'price' => 2500,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }
    }
}
