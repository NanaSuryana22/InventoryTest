<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Services\StockTransactionService;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $transactions = StockTransaction::with('product')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('transactions.index', compact(
            'products',
            'transactions'
        ));
    }

    public function history(Product $product)
    {
        $transactions = $product->transactions()
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('transactions.history', compact(
            'product',
            'transactions'
        ));
    }

    public function store(
        Request $request,
        StockTransactionService $stockService
    ) {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $stockService->create($validated);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi stok berhasil disimpan.');
    }
}
