<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_active_products_with_3d_asset_urls_and_material_tags(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/drop-01-front.webp', 'front');
        Storage::disk('public')->put('products/drop-01-back.webp', 'back');
        Storage::disk('public')->put('models/drop-01-flagship.glb', 'glb');

        Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Flagship',
            'slug' => 'sptrditz-drop-01-flagship',
            'description' => 'Flagship heavy cotton tee.',
            'price' => 250000,
            'category' => 't-shirts',
            'color' => 'Black',
            'image' => 'products/drop-01-front.webp',
            'image_back' => 'products/drop-01-back.webp',
            'model_3d' => 'models/drop-01-flagship.glb',
            'material_tags' => ['cotton-280gsm', 'puff-print', 'boxy-fit'],
            'stock' => 25,
            'is_active' => true,
        ]);

        Product::query()->create([
            'name' => 'Inactive Draft Product',
            'slug' => 'inactive-draft-product',
            'price' => 150000,
            'category' => 't-shirts',
            'stock' => 0,
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'sptrditz-drop-01-flagship')
            ->assertJsonPath('data.0.has_3d_model', true)
            ->assertJsonPath('data.0.material_tags', ['cotton-280gsm', 'puff-print', 'boxy-fit'])
            ->assertJsonPath('data.0.image_url', asset('storage/products/drop-01-front.webp'))
            ->assertJsonPath('data.0.image_back_url', asset('storage/products/drop-01-back.webp'))
            ->assertJsonPath('data.0.model_3d_url', asset('storage/models/drop-01-flagship.glb'));
    }

    public function test_index_can_filter_products_that_have_3d_models(): void
    {
        Product::query()->create([
            'name' => 'Product With 3D',
            'slug' => 'product-with-3d',
            'price' => 250000,
            'model_3d' => 'drop-01.glb',
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::query()->create([
            'name' => 'Product Without 3D',
            'slug' => 'product-without-3d',
            'price' => 180000,
            'model_3d' => null,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->getJson('/api/products?has_3d=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'product-with-3d');
    }

    public function test_show_returns_single_active_product_by_slug(): void
    {
        Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Flagship',
            'slug' => 'sptrditz-drop-01-flagship',
            'price' => 250000,
            'material_tags' => ['heavyweight', 'chrome-ink'],
            'stock' => 15,
            'is_active' => true,
        ]);

        $this->getJson('/api/products/sptrditz-drop-01-flagship')
            ->assertOk()
            ->assertJsonPath('data.name', 'SPTRDITZ Drop 01 Flagship')
            ->assertJsonPath('data.material_tags', ['heavyweight', 'chrome-ink']);
    }

    public function test_show_returns_404_json_for_missing_or_inactive_product(): void
    {
        Product::query()->create([
            'name' => 'Hidden Product',
            'slug' => 'hidden-product',
            'price' => 190000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $this->getJson('/api/products/hidden-product')->assertNotFound();
        $this->getJson('/api/products/non-existent-slug')->assertNotFound();
    }
}
