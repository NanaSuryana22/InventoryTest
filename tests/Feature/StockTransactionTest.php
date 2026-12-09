<?php

namespace Tests\Feature;

use App\Livewire\Transactions\StockForm;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Services\StockTransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class StockTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_rejects_stock_out_larger_than_available_stock(): void
    {
        $product = $this->createProduct();

        try {
            app(StockTransactionService::class)->create([
                'product_id' => $product->id,
                'type' => 'keluar',
                'quantity' => 15,
                'transaction_date' => now()->toDateString(),
            ]);

            $this->fail('Expected the stock transaction to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString(
                'tidak mencukupi',
                $exception->errors()['quantity'][0]
            );
        }

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('stock_transactions', [
            'product_id' => $product->id,
        ]);
    }

    public function test_api_rejects_stock_out_larger_than_available_stock(): void
    {
        $product = $this->createProduct();

        $response = $this->postJson('/api/transaksi', [
            'product_id' => $product->id,
            'type' => 'keluar',
            'quantity' => 15,
            'transaction_date' => now()->toDateString(),
        ]);

        $response
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Transaksi gagal diproses.',
                'data' => null,
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'errors' => ['quantity'],
            ]);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('stock_transactions', [
            'product_id' => $product->id,
        ]);
    }

    public function test_api_saves_valid_stock_out_and_updates_stock(): void
    {
        $product = $this->createProduct();

        $response = $this->postJson('/api/transaksi', [
            'product_id' => $product->id,
            'type' => 'keluar',
            'quantity' => 10,
            'transaction_date' => now()->toDateString(),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertSame(0, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'type' => 'keluar',
            'quantity' => 10,
        ]);
    }

    public function test_livewire_rejects_stock_out_larger_than_available_stock(): void
    {
        $product = $this->createProduct();

        Livewire::test(StockForm::class)
            ->set('productId', $product->id)
            ->set('type', 'keluar')
            ->set('quantity', 15)
            ->call('save')
            ->assertHasErrors(['quantity']);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('stock_transactions', [
            'product_id' => $product->id,
        ]);
    }

    public function test_web_controller_rejects_stock_out_larger_than_available_stock(): void
    {
        $product = $this->createProduct();

        $response = $this->from('/transaksi')->post('/transaksi', [
            'product_id' => $product->id,
            'type' => 'keluar',
            'quantity' => 15,
            'transaction_date' => now()->toDateString(),
        ]);

        $response
            ->assertRedirect('/transaksi')
            ->assertSessionHasErrors('quantity');

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('stock_transactions', [
            'product_id' => $product->id,
        ]);
    }

    public function test_web_controller_saves_stock_in_and_records_history(): void
    {
        $product = $this->createProduct();

        $response = $this->post('/transaksi', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'quantity' => 20,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('transaksi.index'));

        $this->assertSame(30, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_transactions', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'quantity' => 20,
        ]);
        $this->assertSame(1, $product->transactions()->count());
    }

    private function createProduct(): Product
    {
        return Product::create([
            'code' => 'TEST-' . fake()->unique()->numerify('#####'),
            'name' => 'Test Product',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 2,
            'price' => 1000,
        ]);
    }
}
