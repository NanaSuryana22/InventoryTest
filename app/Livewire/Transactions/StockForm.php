<?php

namespace App\Livewire\Transactions;

use App\Models\Product;
use App\Services\StockTransactionService;
use Livewire\Component;

class StockForm extends Component
{
    public $productId = '';

    public $type = 'masuk';

    public $quantity = '';

    public $transactionDate;

    public $notes = '';

    public function mount(): void
    {
        $this->transactionDate = now()->toDateString();
    }

    protected function rules(): array
    {
        return [
            'productId' => [
                'required',
                'exists:products,id',
            ],
            'type' => [
                'required',
                'in:masuk,keluar',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'transactionDate' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function updatedProductId(): void
    {
        $this->resetValidation();
    }

    public function updatedType(): void
    {
        $this->resetValidation();
    }

    public function updatedQuantity(): void
    {
        $this->resetValidation();
    }

    public function save(StockTransactionService $stockService)
    {
        $validated = $this->validate();

        // Gunakan service yang sama dengan controller web dan API.
        $stockService->create([
            'product_id' => $validated['productId'],
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'transaction_date' => $validated['transactionDate'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Setelah berhasil, refresh daftar transaksi.
        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi stok berhasil disimpan.');
    }

    public function render()
    {
        $products = Product::query()
            ->orderBy('name')
            ->get();

        $selectedProduct = null;

        if (
            $this->productId !== ''
            && is_numeric($this->productId)
        ) {
            $selectedProduct = Product::find($this->productId);
        }

        $previewStock = null;
        $stockSufficient = true;

        if (
            $selectedProduct
            && is_numeric($this->quantity)
            && (int) $this->quantity > 0
        ) {
            $quantity = (int) $this->quantity;

            if ($this->type === 'masuk') {
                $previewStock = $selectedProduct->stock + $quantity;
            } else {
                $stockSufficient = $quantity <= $selectedProduct->stock;

                if ($stockSufficient) {
                    $previewStock = $selectedProduct->stock - $quantity;
                }
            }
        }

        return view('livewire.transactions.stock-form', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'previewStock' => $previewStock,
            'stockSufficient' => $stockSufficient,
        ]);
    }
}
