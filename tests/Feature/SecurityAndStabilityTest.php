<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Look;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAndStabilityTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(): User
    {
        $ownerEmail = 'owner-test@sptrditz.com';
        config()->set('admin.email', $ownerEmail);

        return User::factory()->create([
            'email' => $ownerEmail,
        ]);
    }

    public function test_public_pages_include_security_headers_and_3d_compatible_csp(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("'wasm-unsafe-eval'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
    }

    public function test_contact_form_validates_and_accepts_valid_inquiry(): void
    {
        config()->set('services.whatsapp.owner_number', '6281122334455');

        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $response = $this->post(route('contact.store'), [
            'name' => 'Aditya Client',
            'email' => 'client@example.com',
            'subject' => 'Custom Drop Collaboration',
            'message' => 'Halo SPTRDITZ, saya ingin berdiskusi tentang kolaborasi Drop 02.',
            'website' => '',
        ]);

        $response->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $waUrl = (string) session('contact_whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/6281122334455?text=', $waUrl);
    }

    public function test_contact_form_rejects_honeypot_spam_submission(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.example',
            'subject' => 'Buy Crypto',
            'message' => 'This is an automated spam message payload.',
            'website' => 'https://spam.example',
        ]);

        $response->assertSessionHasErrors(['website']);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Rate Test User',
            'email' => 'rate@example.com',
            'subject' => 'Inquiry Test',
            'message' => 'Testing rate limiter threshold on contact form.',
            'website' => '',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $payload)->assertRedirect(route('contact'));
        }

        $this->post(route('contact.store'), $payload)->assertStatus(429);
    }

    public function test_admin_rejects_gltf_with_external_uri_and_accepts_embedded_data_uri(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        $maliciousGltf = UploadedFile::fake()->createWithContent(
            'external-ref.gltf',
            json_encode([
                'asset' => ['version' => '2.0'],
                'buffers' => [['uri' => 'https://attacker.example/payload.bin', 'byteLength' => 4]],
            ], JSON_THROW_ON_ERROR)
        );

        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'External URI GLTF Product',
                'price' => 250000,
                'stock' => 10,
                'model_3d' => $maliciousGltf,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('model_3d');

        $selfContainedGltf = UploadedFile::fake()->createWithContent(
            'embedded.gltf',
            json_encode([
                'asset' => ['version' => '2.0'],
                'buffers' => [['uri' => 'data:application/octet-stream;base64,AAAA', 'byteLength' => 3]],
            ], JSON_THROW_ON_ERROR)
        );

        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'Embedded GLTF Product',
                'price' => 250000,
                'stock' => 10,
                'model_3d' => $selfContainedGltf,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Embedded GLTF Product']);
    }

    public function test_storefront_product_and_look_caches_invalidate_immediately_on_mutations(): void
    {
        // Warm cache while empty
        $this->getJson('/api/products')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/looks')->assertOk()->assertJsonCount(0, 'data');

        $product = Product::query()->create([
            'name' => 'Cached Tee V1',
            'slug' => 'cached-tee-v1',
            'price' => 225000,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Must reflect immediately after create
        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Cached Tee V1');

        // Must reflect immediately after update
        $product->update(['name' => 'Cached Tee V2']);
        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Cached Tee V2');

        // Must reflect immediately after look create + sync
        $look = Look::query()->create([
            'name' => 'Cached Fit 01',
            'slug' => 'cached-fit-01',
            'is_active' => true,
        ]);
        $look->products()->sync([$product->id => ['sort_order' => 0]]);
        Look::flushStorefrontCache();

        $this->getJson('/api/looks')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.products_count', 1);
    }

    public function test_serialized_database_cache_works_with_serializable_classes_disabled(): void
    {
        config()->set('cache.default', 'database');
        config()->set('cache.serializable_classes', false);
        app('cache')->forgetDriver('database');

        $product = Product::query()->create([
            'name' => 'SPTRDITZ Serialized Cache Tee',
            'slug' => 'sptrditz-serialized-cache-tee',
            'price' => 225000,
            'compare_at_price' => 450000,
            'category' => 'boxy-tees',
            'material_tags' => ['cotton-280gsm', 'boxy-fit'],
            'stock' => 15,
            'is_active' => true,
        ]);

        $look = Look::query()->create([
            'name' => 'Serialized Cache Look',
            'slug' => 'serialized-cache-look',
            'is_active' => true,
        ]);
        $look->products()->sync([$product->id => ['sort_order' => 0]]);
        Look::flushStorefrontCache();

        // First request populates database cache; second request reads & unserializes it
        foreach ([route('home'), route('shop'), route('collection')] as $url) {
            $this->get($url)->assertOk()->assertSee('SPTRDITZ Serialized Cache Tee');
            $this->get($url)->assertOk()->assertSee('SPTRDITZ Serialized Cache Tee');
        }

        $this->getJson('/api/products')->assertOk()->assertJsonPath('data.0.material_tags', ['cotton-280gsm', 'boxy-fit']);
        $this->getJson('/api/products')->assertOk()->assertJsonPath('data.0.material_tags', ['cotton-280gsm', 'boxy-fit']);

        $this->getJson('/api/looks')->assertOk()->assertJsonPath('data.0.bundle_total', 225000);
        $this->getJson('/api/looks')->assertOk()->assertJsonPath('data.0.bundle_total', 225000);
    }
}
