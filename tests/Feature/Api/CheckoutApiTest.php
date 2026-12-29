<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_with_single_active_product_returns_whatsapp_url_and_db_total(): void
    {
        config()->set('services.whatsapp.owner_number', '6281122334455');

        $product = Product::query()->create([
            'name' => 'SPTRDITZ Cyber Chrome Blue Boxy Tee',
            'slug' => 'sptrditz-cyber-chrome-blue-boxy-tee',
            'price' => 225000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/checkout/whatsapp', [
            'items' => [
                ['product_id' => $product->id, 'size' => 'L', 'quantity' => 2],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('total_items', 2)
            ->assertJsonPath('total_price', 450000)
            ->assertJsonPath('formatted_total', 'Rp450.000');

        $this->assertStringStartsWith('https://wa.me/6281122334455?text=', (string) $response->json('whatsapp_url'));
        $this->assertStringContainsString('SPTRDITZ Cyber Chrome Blue Boxy Tee', (string) $response->json('message'));
        $this->assertStringContainsString('Ukuran: L | Qty: 2', (string) $response->json('message'));
    }

    public function test_checkout_with_multiple_products_and_different_sizes_calculates_combined_total(): void
    {
        $teeA = Product::query()->create([
            'name' => 'SPTRDITZ Tee A',
            'slug' => 'sptrditz-tee-a',
            'price' => 200000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $teeB = Product::query()->create([
            'name' => 'SPTRDITZ Tee B',
            'slug' => 'sptrditz-tee-b',
            'price' => 250000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/checkout/whatsapp', [
            'items' => [
                ['product_id' => $teeA->id, 'size' => 'M', 'quantity' => 1],
                ['product_id' => $teeA->id, 'size' => 'XL', 'quantity' => 2],
                ['product_id' => $teeB->id, 'size' => 'L', 'quantity' => 1],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('total_items', 4)
            ->assertJsonPath('total_price', 850000)
            ->assertJsonPath('formatted_total', 'Rp850.000');
    }

    public function test_checkout_rejects_empty_cart(): void
    {
        $this->postJson('/api/checkout/whatsapp', [
            'items' => [],
        ])->assertUnprocessable();
    }

    public function test_checkout_blocks_zero_stock_insufficient_stock_and_inactive_products(): void
    {
        $outOfStock = Product::query()->create([
            'name' => 'Sold Out Tee',
            'slug' => 'sold-out-tee',
            'price' => 180000,
            'stock' => 0,
            'is_active' => true,
        ]);

        $inactive = Product::query()->create([
            'name' => 'Archived Tee',
            'slug' => 'archived-tee',
            'price' => 180000,
            'stock' => 10,
            'is_active' => false,
        ]);

        $limited = Product::query()->create([
            'name' => 'Limited Tee',
            'slug' => 'limited-tee',
            'price' => 210000,
            'stock' => 3,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/checkout/whatsapp', [
            'items' => [
                ['product_id' => $outOfStock->id, 'size' => 'L', 'quantity' => 1],
                ['product_id' => $inactive->id, 'size' => 'M', 'quantity' => 1],
                ['product_id' => $limited->id, 'size' => 'M', 'quantity' => 2],
                ['product_id' => $limited->id, 'size' => 'L', 'quantity' => 2],
            ],
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('valid', false);

        $errorsText = implode(' ', (array) $response->json('errors'));
        $this->assertStringContainsString('sedang habis (0)', $errorsText);
        $this->assertStringContainsString('sedang nonaktif', $errorsText);
        $this->assertStringContainsString('hanya tersisa 3', $errorsText);
    }
}
