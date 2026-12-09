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
                'price' => 4500,
            ],
            [
                'code' => 'BRG-002',
                'name' => 'Pulpen',
                'unit' => 'pcs',
                'stock' => 80,
                'price' => 3000,
            ],
            [
                'code' => 'BRG-003',
                'name' => 'Kertas A4',
                'unit' => 'rim',
                'stock' => 25,
                'price' => 55000,
            ],
            [
                'code' => 'BRG-004',
                'name' => 'Map Plastik',
                'unit' => 'pcs',
                'stock' => 45,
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
