<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Look;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_active_looks_with_bundled_products_and_bundle_total(): void
    {
        $tee = Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Tee',
            'slug' => 'sptrditz-drop-01-tee',
            'price' => 225000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $longsleeve = Product::query()->create([
            'name' => 'SPTRDITZ Flame Longsleeve',
            'slug' => 'sptrditz-flame-longsleeve',
            'price' => 265000,
            'stock' => 15,
            'is_active' => true,
        ]);

        $inactiveProduct = Product::query()->create([
            'name' => 'Archived Piece',
            'slug' => 'archived-piece',
            'price' => 999000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $activeLook = Look::query()->create([
            'name' => 'Underground Cyber Fit 01',
            'slug' => 'underground-cyber-fit-01',
            'description' => 'Full-body brutalist street outfit.',
            'model_image' => 'hero-image.webp',
            'is_active' => true,
        ]);

        $activeLook->products()->sync([
            $tee->id => ['sort_order' => 0],
            $longsleeve->id => ['sort_order' => 1],
            $inactiveProduct->id => ['sort_order' => 2],
        ]);

        Look::query()->create([
            'name' => 'Draft Look',
            'slug' => 'draft-look',
            'is_active' => false,
        ]);

        $this->getJson('/api/looks')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'underground-cyber-fit-01')
            ->assertJsonPath('data.0.products_count', 2)
            ->assertJsonPath('data.0.bundle_total', 490000)
            ->assertJsonPath('data.0.formatted_bundle_total', 'Rp490.000');
    }

    public function test_show_returns_single_active_look_and_404_for_inactive(): void
    {
        $tee = Product::query()->create([
            'name' => 'SPTRDITZ Tee',
            'slug' => 'sptrditz-tee',
            'price' => 200000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $look = Look::query()->create([
            'name' => 'Street Look 02',
            'slug' => 'street-look-02',
            'is_active' => true,
        ]);
        $look->products()->attach($tee->id, ['sort_order' => 0]);

        Look::query()->create([
            'name' => 'Hidden Look',
            'slug' => 'hidden-look',
            'is_active' => false,
        ]);

        $this->getJson('/api/looks/street-look-02')
            ->assertOk()
            ->assertJsonPath('data.bundle_total', 200000);

        $this->getJson('/api/looks/hidden-look')->assertNotFound();
    }
}
