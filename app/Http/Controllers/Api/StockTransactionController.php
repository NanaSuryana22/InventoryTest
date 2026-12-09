<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StockTransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    public function store(
        Request $request,
        StockTransactionService $stockService
    ) {
        $validator = Validator::make($request->all(), [
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:masuk,keluar'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data gagal.',
                'data' => null,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $transaction = $stockService->create(
                $validator->validated()
            );

            $transaction->load('product');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi stok berhasil disimpan.',
                'data' => $transaction,
                'errors' => [],
            ], 201);

        } catch (ValidationException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal diproses.',
                'data' => null,
                'errors' => $exception->errors(),
            ], 422);
        }
    }
}
