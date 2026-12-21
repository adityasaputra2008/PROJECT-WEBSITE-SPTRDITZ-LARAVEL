<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ValidateCustomerAssetsCommandTest extends TestCase
{
    use RefreshDatabase;

    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = storage_path('framework/testing/customer-assets-'.uniqid());
        File::makeDirectory($this->tempDir.'/products', 0755, true);
        File::makeDirectory($this->tempDir.'/brand', 0755, true);
        File::makeDirectory($this->tempDir.'/models', 0755, true);
    }

    protected function tearDown(): void
    {
        if (isset($this->tempDir) && is_dir($this->tempDir)) {
            File::deleteDirectory($this->tempDir);
        }

        parent::tearDown();
    }

    public function test_command_fails_when_required_2d_and_3d_assets_are_missing(): void
    {
        Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Flagship Tee',
            'slug' => 'sptrditz-drop-01-flagship-tee',
            'price' => 250000,
            'image' => 'missing-front.png',
            'image_back' => null,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->artisan('assets:validate', [
            '--products-dir' => $this->tempDir.'/products',
            '--brand-dir' => $this->tempDir.'/brand',
            '--models-dir' => $this->tempDir.'/models',
        ])
            ->expectsOutputToContain('Foto tampak depan belum tersedia.')
            ->expectsOutputToContain('Foto tampak belakang (image_back) belum tersedia.')
            ->expectsOutputToContain('Belum ada file logo vektor SPTRDITZ (.svg atau .ai)')
            ->expectsOutputToContain('Belum ada file model 3D flagship (.glb)')
            ->assertFailed();
    }

    public function test_command_passes_when_all_2d_vector_and_3d_glb_assets_are_valid(): void
    {
        $this->createTransparentPng($this->tempDir.'/products/drop-01-front.png', 1200, 1500);
        $this->createTransparentPng($this->tempDir.'/products/drop-01-back.png', 1200, 1500);

        File::put(
            $this->tempDir.'/brand/logo-sptrditz.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M10 10 L90 10 L50 90 Z" /></svg>'
        );

        $this->createValidGlb($this->tempDir.'/models/drop-01-flagship.glb');

        Product::query()->create([
            'name' => 'SPTRDITZ Drop 01 Flagship Tee',
            'slug' => 'sptrditz-drop-01-flagship-tee',
            'price' => 250000,
            'image' => 'drop-01-front.png',
            'image_back' => 'drop-01-back.png',
            'model_3d' => 'drop-01-flagship.glb',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->artisan('assets:validate', [
            '--products-dir' => $this->tempDir.'/products',
            '--brand-dir' => $this->tempDir.'/brand',
            '--models-dir' => $this->tempDir.'/models',
        ])
            ->expectsOutputToContain('HASIL: SEMUA ASET 2D/3D LOLOS VALIDASI.')
            ->assertSuccessful();
    }

    public function test_command_rejects_opaque_png_raster_svg_and_corrupted_glb(): void
    {
        $this->createOpaquePng($this->tempDir.'/products/opaque-front.png', 1200, 1500);
        $this->createOpaquePng($this->tempDir.'/products/opaque-back.png', 1200, 1500);

        File::put(
            $this->tempDir.'/brand/logo-bad.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><image href="data:image/png;base64,AAAA" /><path d="M0 0 L10 10" /></svg>'
        );

        File::put($this->tempDir.'/models/broken.glb', 'NOT_A_VALID_GLTF_BINARY_FILE_AT_ALL');

        Product::query()->create([
            'name' => 'SPTRDITZ Broken Asset Tee',
            'slug' => 'sptrditz-broken-asset-tee',
            'price' => 200000,
            'image' => 'opaque-front.png',
            'image_back' => 'opaque-back.png',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->artisan('assets:validate', [
            '--products-dir' => $this->tempDir.'/products',
            '--brand-dir' => $this->tempDir.'/brand',
            '--models-dir' => $this->tempDir.'/models',
        ])
            ->expectsOutputToContain('tidak memiliki channel transparansi (alpha)')
            ->expectsOutputToContain('mengandung elemen raster <image>')
            ->expectsOutputToContain('bukan file glTF 2.0 binary (.glb) yang valid')
            ->assertFailed();
    }

    private function createTransparentPng(string $path, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
        imagefilledrectangle($image, 0, 0, $width, $height, $transparent);
        imagepng($image, $path);
        imagedestroy($image);
    }

    private function createOpaquePng(string $path, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        $black = imagecolorallocate($image, 0, 0, 0);
        imagefilledrectangle($image, 0, 0, $width, $height, $black);
        imagepng($image, $path);
        imagedestroy($image);
    }

    private function createValidGlb(string $path): void
    {
        $json = json_encode([
            'asset' => ['version' => '2.0', 'generator' => 'SPTRDITZ-Test'],
            'scenes' => [['nodes' => [0]]],
            'nodes' => [['mesh' => 0]],
            'meshes' => [['name' => 'Drop01Flagship', 'primitives' => []]],
            'extensionsUsed' => ['KHR_draco_mesh_compression'],
        ], JSON_THROW_ON_ERROR);

        $padding = (4 - (strlen($json) % 4)) % 4;
        $jsonPadded = $json.str_repeat(' ', $padding);

        $chunkLength = strlen($jsonPadded);
        $totalLength = 12 + 8 + $chunkLength;

        $glb = pack('VVV', 0x46546C67, 2, $totalLength)
            .pack('VV', $chunkLength, 0x4E4F534A)
            .$jsonPadded;

        File::put($path, $glb);
    }
}
