<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Look;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndAdminAndBuyerFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createFakeValidGlb(string $filename = 'e2e-drop.glb'): UploadedFile
    {
        $json = json_encode([
            'asset' => ['version' => '2.0'],
            'meshes' => [['name' => 'GarmentMesh', 'primitives' => []]],
        ], JSON_THROW_ON_ERROR);

        $padding = (4 - (strlen($json) % 4)) % 4;
        $jsonPadded = $json.str_repeat(' ', $padding);
        $chunkLength = strlen($jsonPadded);
        $totalLength = 12 + 8 + $chunkLength;

        $binary = pack('VVV', 0x46546C67, 2, $totalLength)
            .pack('VV', $chunkLength, 0x4E4F534A)
            .$jsonPadded;

        return UploadedFile::fake()->createWithContent($filename, $binary);
    }

    public function test_admin_complete_e2e_lifecycle_login_create_3d_edit_deactivate_delete(): void
    {
        Storage::fake('public');
        $ownerEmail = 'admin@sptrditz.com';
        config()->set('admin.email', $ownerEmail);

        User::factory()->create([
            'name' => 'Owner SPTRDITZ',
            'email' => $ownerEmail,
            'password' => Hash::make('StrongPass123!'),
        ]);

        // 1. Guest blocked from Admin routes
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));

        // 2. Invalid credentials rejected on /admin/login
        $this->get(route('admin.login'))->assertOk();
        $this->post(route('admin.login.submit'), [
            'email' => $ownerEmail,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        // 3. Valid owner login succeeds
        $this->post(route('admin.login.submit'), [
            'email' => $ownerEmail,
            'password' => 'StrongPass123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.products.index'), false)
            ->assertSee(route('admin.looks.index'), false)
            ->assertSee(route('admin.settings.edit'), false);

        // 4. Create product with front photo + back photo + .glb 3D model
        $this->get(route('admin.products.create'))->assertOk();

        $this->post(route('admin.products.store'), [
            'name' => 'SPTRDITZ E2E Chrome Hoodie',
            'description' => 'Heavyweight 3D flagship streetwear piece.',
            'price' => 350000,
            'compare_at_price' => 500000,
            'stock' => 12,
            'category' => 'hoodies',
            'color' => 'Obsidian',
            'tier_label' => 'limited',
            'is_new' => '1',
            'material_tags' => 'cotton-400gsm, boxy-fit, puff-chrome',
            'image' => UploadedFile::fake()->image('front.webp', 1080, 1350),
            'image_back' => UploadedFile::fake()->image('back.webp', 1080, 1350),
            'model_3d' => $this->createFakeValidGlb('chrome-hoodie.glb'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'sptrditz-e2e-chrome-hoodie')->firstOrFail();

        $this->assertTrue($product->is_active);
        $this->assertSame(12, $product->stock);
        Storage::disk('public')->assertExists((string) $product->image);
        Storage::disk('public')->assertExists((string) $product->image_back);
        Storage::disk('public')->assertExists((string) $product->model_3d);

        // Verify product is immediately visible on Product Detail with 3D model-viewer & API
        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('SPTRDITZ E2E Chrome Hoodie')
            ->assertSee('data-has-3d="true"', false)
            ->assertSee('<model-viewer', false)
            ->assertSee('LIMITED')
            ->assertSee('-30%');

        $this->getJson('/api/products/'.$product->slug)
            ->assertOk()
            ->assertJsonPath('data.has_3d_model', true)
            ->assertJsonPath('data.stock', 12)
            ->assertJsonPath('data.discount_percent', 30);

        // 5. Edit product data & stock (lower to 4 -> triggers low_stock badge & cache invalidation)
        $this->get(route('admin.products.edit', $product))->assertOk();

        $this->put(route('admin.products.update', $product), [
            'name' => 'SPTRDITZ E2E Chrome Hoodie V2',
            'slug' => $product->slug,
            'description' => 'Updated heavyweight streetwear hoodie.',
            'price' => 360000,
            'compare_at_price' => 500000,
            'stock' => 4,
            'category' => 'hoodies',
            'color' => 'Obsidian',
            'tier_label' => 'exclusive',
            'is_new' => '1',
            'material_tags' => 'cotton-400gsm, updated-tag',
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('SPTRDITZ E2E Chrome Hoodie V2', $product->name);
        $this->assertSame(4, $product->stock);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('SPTRDITZ E2E Chrome Hoodie V2')
            ->assertSee('STOK MENIPIS (4)')
            ->assertSee('EXCLUSIVE');

        // 6. Deactivate product (omit is_active checkbox)
        $this->put(route('admin.products.update', $product), [
            'name' => 'SPTRDITZ E2E Chrome Hoodie V2',
            'slug' => $product->slug,
            'price' => 360000,
            'stock' => 4,
            'category' => 'hoodies',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertFalse($product->is_active);

        // Inactive product must vanish from storefront, detail, API, and checkout
        $this->get(route('shop'))->assertOk()->assertDontSee('SPTRDITZ E2E Chrome Hoodie V2');
        $this->get(route('collection'))->assertOk()->assertDontSee('SPTRDITZ E2E Chrome Hoodie V2');
        $this->get(route('products.show', $product->slug))->assertNotFound();
        $this->getJson('/api/products')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/products/'.$product->slug)->assertNotFound();

        $this->postJson('/api/checkout/whatsapp', [
            'items' => [
                ['product_id' => $product->id, 'size' => 'L', 'quantity' => 1],
            ],
        ])->assertUnprocessable()->assertJsonPath('valid', false);

        // 7. Delete product and verify all stored media assets are purged
        $frontPath = (string) $product->image;
        $backPath = (string) $product->image_back;
        $modelPath = (string) $product->model_3d;

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($frontPath);
        Storage::disk('public')->assertMissing($backPath);
        Storage::disk('public')->assertMissing($modelPath);

        // 8. Logout revokes admin session
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_buyer_complete_e2e_journey_home_3d_rail_detail_cart_checkout(): void
    {
        Storage::fake('public');
        config()->set('services.whatsapp.owner_number', '6281122334455');

        Storage::disk('public')->put('products/flagship-front.webp', 'front');
        Storage::disk('public')->put('products/flagship-back.webp', 'back');
        Storage::disk('public')->put('models/flagship.glb', 'glb');

        $flagship = Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Buyer Journey Tee',
            'slug' => 'sptrditz-drop-01-buyer-journey-tee',
            'description' => 'Boxy heavyweight tee for E2E buyer verification.',
            'price' => 225000,
            'compare_at_price' => 450000,
            'category' => 'boxy-tees',
            'color' => 'Black',
            'image' => 'products/flagship-front.webp',
            'image_back' => 'products/flagship-back.webp',
            'model_3d' => 'models/flagship.glb',
            'material_tags' => ['cotton-280gsm', 'boxy-fit'],
            'stock' => 10,
            'is_active' => true,
            'is_new' => true,
            'tier_label' => 'limited',
        ]);

        $soldOut = Product::query()->create([
            'name' => 'SPTRDITZ Sold Out Archive Tee',
            'slug' => 'sptrditz-sold-out-archive-tee',
            'price' => 199000,
            'category' => 'boxy-tees',
            'stock' => 0,
            'is_active' => true,
        ]);

        $look = Look::query()->create([
            'name' => 'Drop 01 Street Fit',
            'slug' => 'drop-01-street-fit',
            'model_image' => 'hero-image.webp',
            'is_active' => true,
        ]);
        $look->products()->sync([$flagship->id => ['sort_order' => 0]]);
        Look::flushStorefrontCache();

        // 1. Home 3D (Hero Chrome Emblem + Scrollytelling 3D)
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-hero-3d', false)
            ->assertSee('data-scrollytelling-3d', false)
            ->assertSee('SPTRDITZ Drop 01 Buyer Journey Tee')
            ->assertDontSee('src=""', false);

        // 2. Collection (3D Clothing Rail + Try the Look)
        $this->get(route('collection'))
            ->assertOk()
            ->assertSee('data-clothing-rail', false)
            ->assertSee('data-rail-hanger', false)
            ->assertSee('data-try-the-look', false)
            ->assertSee(route('products.show', $flagship->slug), false)
            ->assertDontSee('src=""', false);

        // 3. Shop (3D Depth Carousel)
        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('data-shop-carousel-3d', false)
            ->assertSee('SPTRDITZ Drop 01 Buyer Journey Tee')
            ->assertDontSee('src=""', false);

        // 4. Product Detail (3D Viewer + Front/Back Flip + Stock + Size + Add to Cart)
        $this->get(route('products.show', $flagship->slug))
            ->assertOk()
            ->assertSee('data-product-viewer', false)
            ->assertSee('data-has-3d="true"', false)
            ->assertSee('data-product-stock="10"', false)
            ->assertSee('data-viewer-side="front"', false)
            ->assertSee('data-viewer-side="back"', false)
            ->assertSee('data-size="L"', false)
            ->assertSee('ADD TO CART')
            ->assertDontSee('src=""', false);

        // Sold-out product detail disables Add to Cart
        $this->get(route('products.show', $soldOut->slug))
            ->assertOk()
            ->assertSee('data-product-stock="0"', false)
            ->assertSee('STOK HABIS')
            ->assertSee('disabled', false);

        // 5. Cart page + Cart Drawer shell
        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('id="cart-items"', false)
            ->assertSee('id="checkout-button"', false)
            ->assertSee('data-cart-drawer-root', false);

        // 6. WhatsApp Checkout API verification
        $checkoutResponse = $this->postJson('/api/checkout/whatsapp', [
            'items' => [
                ['product_id' => $flagship->id, 'size' => 'L', 'quantity' => 2],
            ],
        ]);

        $checkoutResponse->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('total_items', 2)
            ->assertJsonPath('total_price', 450000)
            ->assertJsonPath('formatted_total', 'Rp450.000');

        $this->assertStringStartsWith(
            'https://wa.me/6281122334455?text=',
            (string) $checkoutResponse->json('whatsapp_url')
        );
    }
}
