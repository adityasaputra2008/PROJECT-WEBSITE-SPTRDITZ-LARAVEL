<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductMediaUploadTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(): User
    {
        return User::factory()->create([
            'email' => config('app.admin_email', env('ADMIN_EMAIL', 'admin@sptrditz.com')),
        ]);
    }

    private function createFakeValidGlb(string $filename = 'drop-01.glb'): UploadedFile
    {
        $json = json_encode([
            'asset' => ['version' => '2.0'],
            'meshes' => [['name' => 'TeeMesh', 'primitives' => []]],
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

    public function test_admin_can_store_product_with_back_image_glb_model_and_material_tags(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        $response = $this->actingAs($owner)->post(route('admin.products.store'), [
            'name' => 'SPTRDITZ Drop 01 Test',
            'price' => 225000,
            'stock' => 20,
            'category' => 'boxy-tees',
            'color' => 'Black',
            'material_tags' => 'cotton-280gsm, boxy-fit, chrome-plastisol, boxy-fit',
            'image' => UploadedFile::fake()->image('front.png', 1080, 1350),
            'image_back' => UploadedFile::fake()->image('back.png', 1080, 1350),
            'model_3d' => $this->createFakeValidGlb('drop-01.glb'),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'sptrditz-drop-01-test')->firstOrFail();

        $this->assertNotNull($product->image);
        $this->assertNotNull($product->image_back);
        $this->assertNotNull($product->model_3d);
        $this->assertStringEndsWith('.glb', $product->model_3d);
        $this->assertSame(['cotton-280gsm', 'boxy-fit', 'chrome-plastisol'], $product->material_tags);

        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertExists($product->image_back);
        Storage::disk('public')->assertExists($product->model_3d);
    }

    public function test_admin_update_replaces_and_deletes_old_image_back_and_model_3d(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        Storage::disk('public')->put('products/old-back.png', 'old-back');
        Storage::disk('public')->put('models/old-model.glb', 'old-glb');

        $product = Product::query()->create([
            'name' => 'SPTRDITZ Editable Product',
            'slug' => 'sptrditz-editable-product',
            'price' => 200000,
            'stock' => 15,
            'image_back' => 'products/old-back.png',
            'model_3d' => 'models/old-model.glb',
            'is_active' => true,
        ]);

        $response = $this->actingAs($owner)->put(route('admin.products.update', $product), [
            'name' => 'SPTRDITZ Editable Product',
            'slug' => 'sptrditz-editable-product',
            'price' => 210000,
            'stock' => 15,
            'material_tags' => 'heavyweight, updated-tag',
            'image_back' => UploadedFile::fake()->image('new-back.webp', 1080, 1350),
            'model_3d' => $this->createFakeValidGlb('new-model.glb'),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product->refresh();

        Storage::disk('public')->assertMissing('products/old-back.png');
        Storage::disk('public')->assertMissing('models/old-model.glb');
        Storage::disk('public')->assertExists($product->image_back);
        Storage::disk('public')->assertExists($product->model_3d);
        $this->assertSame(['heavyweight', 'updated-tag'], $product->material_tags);
    }

    public function test_admin_destroy_deletes_stored_image_back_and_model_3d(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        Storage::disk('public')->put('products/front-del.png', 'front');
        Storage::disk('public')->put('products/back-del.png', 'back');
        Storage::disk('public')->put('models/model-del.glb', 'glb');

        $product = Product::query()->create([
            'name' => 'SPTRDITZ Delete Target',
            'slug' => 'sptrditz-delete-target',
            'price' => 195000,
            'stock' => 5,
            'image' => 'products/front-del.png',
            'image_back' => 'products/back-del.png',
            'model_3d' => 'models/model-del.glb',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        Storage::disk('public')->assertMissing('products/front-del.png');
        Storage::disk('public')->assertMissing('products/back-del.png');
        Storage::disk('public')->assertMissing('models/model-del.glb');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_rejects_spoofed_glb_file_with_invalid_binary_header(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        $fakeMaliciousGlb = UploadedFile::fake()->createWithContent('evil.glb', '<?php echo "hacked"; ?>');

        $response = $this->actingAs($owner)->post(route('admin.products.store'), [
            'name' => 'Spoofed Model Product',
            'price' => 150000,
            'stock' => 5,
            'model_3d' => $fakeMaliciousGlb,
            'is_active' => '1',
        ]);

        $response->assertSessionHasErrors('model_3d');
        $this->assertDatabaseMissing('products', ['name' => 'Spoofed Model Product']);
    }

    public function test_admin_rejects_non_image_uploads_and_disallowed_model_extensions(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        $fakeScript = UploadedFile::fake()->createWithContent('shell.php', '<?php phpinfo(); ?>', 'text/plain');

        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'Malicious Upload Product',
                'price' => 150000,
                'stock' => 5,
                'image' => $fakeScript,
                'image_back' => UploadedFile::fake()->createWithContent('bad.svg', '<svg onload=alert(1)></svg>', 'image/svg+xml'),
                'model_3d' => UploadedFile::fake()->createWithContent('payload.exe', 'MZ...'),
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['image', 'image_back', 'model_3d']);

        $this->assertDatabaseMissing('products', ['name' => 'Malicious Upload Product']);
    }

    public function test_admin_rejects_truncated_glb_wrong_version_glb_and_malformed_gltf(): void
    {
        Storage::fake('public');
        $owner = $this->createOwner();

        // 1. Truncated .glb (< 12 bytes)
        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'Truncated GLB',
                'price' => 150000,
                'stock' => 5,
                'model_3d' => UploadedFile::fake()->createWithContent('short.glb', 'glTF'),
            ])
            ->assertSessionHasErrors('model_3d');

        // 2. glTF version 1 .glb (must be v2)
        $v1Glb = UploadedFile::fake()->createWithContent('v1.glb', pack('VVV', 0x46546C67, 1, 12));
        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'Old Version GLB',
                'price' => 150000,
                'stock' => 5,
                'model_3d' => $v1Glb,
            ])
            ->assertSessionHasErrors('model_3d');

        // 3. Malformed .gltf JSON
        $badGltf = UploadedFile::fake()->createWithContent('broken.gltf', '{invalid-json');
        $this->actingAs($owner)
            ->post(route('admin.products.store'), [
                'name' => 'Malformed GLTF',
                'price' => 150000,
                'stock' => 5,
                'model_3d' => $badGltf,
            ])
            ->assertSessionHasErrors('model_3d');
    }
}
