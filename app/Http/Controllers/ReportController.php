<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ReportController extends Controller
{
    public function lowStock()
    {
        // Ambil produk yang stoknya mencapai
        // atau berada di bawah batas minimum.
        $query = Product::query()
            ->whereColumn('stock', '<=', 'minimum_stock');

        // Hitung seluruh produk yang masuk kategori stok menipis.
        $totalLowStock = (clone $query)->count();

        // Urutkan dari stok yang paling sedikit.
        $products = $query
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(15);

        return view('reports.low-stock', compact(
            'products',
            'totalLowStock'
        ));
    }
}
