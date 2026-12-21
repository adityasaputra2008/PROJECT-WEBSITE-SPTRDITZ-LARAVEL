<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use DOMDocument;
use Illuminate\Support\Collection;

class CustomerAssetValidator
{
    private const int MIN_RECOMMENDED_WIDTH = 1000;

    private const int MIN_RECOMMENDED_HEIGHT = 1200;

    private const int MAX_RECOMMENDED_IMAGE_BYTES = 512000; // 500 KB

    private const int MAX_RECOMMENDED_GLB_BYTES = 5242880; // 5 MB

    private const int MAX_ALLOWED_GLB_BYTES = 15728640; // 15 MB

    /**
     * Validate all customer 2D/3D assets required for SPTRDITZ.
     *
     * @param  Collection<int, Product>|null  $products
     * @return array{
     *     passed: bool,
     *     products: array{passed: bool, items: array<int, array{product: string, slug: string, passed: bool, errors: array<int, string>, warnings: array<int, string>}>},
     *     brand_logo: array{passed: bool, files: array<int, string>, errors: array<int, string>, warnings: array<int, string>},
     *     models_3d: array{passed: bool, files: array<int, array{file: string, size_kb: float, meshes: int, draco: bool}>, errors: array<int, string>, warnings: array<int, string>}
     * }
     */
    public function validateAll(
        ?Collection $products = null,
        ?string $brandDirectory = null,
        ?string $modelsDirectory = null,
        ?string $productsDirectory = null,
    ): array {
        $activeProducts = $products ?? Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $productResult = $this->validateProducts(
            $activeProducts,
            $productsDirectory ?? public_path('assets/products')
        );

        $brandResult = $this->validateBrandLogo(
            $brandDirectory ?? public_path('assets/brand')
        );

        $modelResult = $this->validate3dModels(
            $modelsDirectory ?? public_path('assets/models')
        );

        return [
            'passed' => $productResult['passed'] && $brandResult['passed'] && $modelResult['passed'],
            'products' => $productResult,
            'brand_logo' => $brandResult,
            'models_3d' => $modelResult,
        ];
    }

    /**
     * Validate front and back transparent images for all active products.
     *
     * @param  Collection<int, Product>  $products
     * @return array{passed: bool, items: array<int, array{product: string, slug: string, passed: bool, errors: array<int, string>, warnings: array<int, string>}>}
     */
    public function validateProducts(Collection $products, string $productsDirectory): array
    {
        if ($products->isEmpty()) {
            return [
                'passed' => false,
                'items' => [[
                    'product' => 'Produk Aktif',
                    'slug' => '-',
                    'passed' => false,
                    'errors' => ['Belum ada produk aktif di database untuk divalidasi.'],
                    'warnings' => [],
                ]],
            ];
        }

        $items = [];
        $allPassed = true;

        foreach ($products as $product) {
            $errors = [];
            $warnings = [];

            $frontPath = $this->resolveProductImagePath($product, $product->image, $productsDirectory);
            $backPath = $this->resolveProductImagePath($product, $product->image_back, $productsDirectory);

            $frontMeta = null;
            $backMeta = null;

            if ($frontPath === null) {
                $errors[] = 'Foto tampak depan belum tersedia.';
            } else {
                $frontCheck = $this->validateTransparentProductImage($frontPath, 'depan');
                $errors = array_merge($errors, $frontCheck['errors']);
                $warnings = array_merge($warnings, $frontCheck['warnings']);
                $frontMeta = $frontCheck['meta'];
            }

            if ($backPath === null) {
                $errors[] = 'Foto tampak belakang (image_back) belum tersedia.';
            } else {
                $backCheck = $this->validateTransparentProductImage($backPath, 'belakang');
                $errors = array_merge($errors, $backCheck['errors']);
                $warnings = array_merge($warnings, $backCheck['warnings']);
                $backMeta = $backCheck['meta'];
            }

            if ($frontMeta !== null && $backMeta !== null && $frontMeta['height'] > 0 && $backMeta['height'] > 0) {
                $frontRatio = $frontMeta['width'] / $frontMeta['height'];
                $backRatio = $backMeta['width'] / $backMeta['height'];

                if (abs($frontRatio - $backRatio) > 0.05) {
                    $warnings[] = sprintf(
                        'Rasio tampak depan (%dx%d) dan belakang (%dx%d) tidak konsisten; berisiko layout shift (CLS).',
                        $frontMeta['width'],
                        $frontMeta['height'],
                        $backMeta['width'],
                        $backMeta['height']
                    );
                }
            }

            $itemPassed = $errors === [];

            if (! $itemPassed) {
                $allPassed = false;
            }

            $items[] = [
                'product' => (string) $product->name,
                'slug' => (string) $product->slug,
                'passed' => $itemPassed,
                'errors' => $errors,
                'warnings' => $warnings,
            ];
        }

        return [
            'passed' => $allPassed,
            'items' => $items,
        ];
    }

    /**
     * Validate vector logo files (.svg / .ai) in the brand assets directory.
     *
     * @return array{passed: bool, files: array<int, string>, errors: array<int, string>, warnings: array<int, string>}
     */
    public function validateBrandLogo(string $brandDirectory): array
    {
        $errors = [];
        $warnings = [];
        $foundFiles = [];

        if (! is_dir($brandDirectory)) {
            return [
                'passed' => false,
                'files' => [],
                'errors' => ["Direktori logo vektor tidak ditemukan: {$brandDirectory}"],
                'warnings' => [],
            ];
        }

        $svgFiles = glob($brandDirectory.DIRECTORY_SEPARATOR.'*.svg') ?: [];
        $aiFiles = glob($brandDirectory.DIRECTORY_SEPARATOR.'*.ai') ?: [];
        $vectorFiles = array_merge($svgFiles, $aiFiles);

        if ($vectorFiles === []) {
            return [
                'passed' => false,
                'files' => [],
                'errors' => ['Belum ada file logo vektor SPTRDITZ (.svg atau .ai) di public/assets/brand/.'],
                'warnings' => [],
            ];
        }

        foreach ($vectorFiles as $filePath) {
            $fileName = basename($filePath);
            $foundFiles[] = $fileName;
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

            if ($extension === 'svg') {
                $svgCheck = $this->validateSvgFile($filePath);
                $errors = array_merge($errors, $svgCheck['errors']);
                $warnings = array_merge($warnings, $svgCheck['warnings']);
            } elseif ($extension === 'ai') {
                $aiCheck = $this->validateAiFile($filePath);
                $errors = array_merge($errors, $aiCheck['errors']);
                $warnings = array_merge($warnings, $aiCheck['warnings']);
            }
        }

        if ($svgFiles === [] && $aiFiles !== []) {
            $warnings[] = 'Hanya ditemukan file .ai. Disarankan juga mengekspor .svg (Create Outlines) untuk pipeline 3D Chrome Hero.';
        }

        return [
            'passed' => $errors === [],
            'files' => $foundFiles,
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * Validate glTF 2.0 binary (.glb) models in the models directory.
     *
     * @return array{passed: bool, files: array<int, array{file: string, size_kb: float, meshes: int, draco: bool}>, errors: array<int, string>, warnings: array<int, string>}
     */
    public function validate3dModels(string $modelsDirectory): array
    {
        $errors = [];
        $warnings = [];
        $validFiles = [];

        if (! is_dir($modelsDirectory)) {
            return [
                'passed' => false,
                'files' => [],
                'errors' => ["Direktori model 3D tidak ditemukan: {$modelsDirectory}"],
                'warnings' => [],
            ];
        }

        $glbFiles = glob($modelsDirectory.DIRECTORY_SEPARATOR.'*.glb') ?: [];

        if ($glbFiles === []) {
            return [
                'passed' => false,
                'files' => [],
                'errors' => ['Belum ada file model 3D flagship (.glb) di public/assets/models/ (minimal 1 file untuk Drop 01).'],
                'warnings' => [],
            ];
        }

        foreach ($glbFiles as $filePath) {
            $glbCheck = $this->validateGlbFile($filePath);
            $errors = array_merge($errors, $glbCheck['errors']);
            $warnings = array_merge($warnings, $glbCheck['warnings']);

            if ($glbCheck['meta'] !== null) {
                $validFiles[] = $glbCheck['meta'];
            }
        }

        return [
            'passed' => $errors === [] && $validFiles !== [],
            'files' => $validFiles,
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * Validate a single transparent PNG/WebP product image.
     *
     * @return array{errors: array<int, string>, warnings: array<int, string>, meta: array{width: int, height: int, size_bytes: int}|null}
     */
    public function validateTransparentProductImage(string $filePath, string $side): array
    {
        $errors = [];
        $warnings = [];
        $fileName = basename($filePath);
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if (! in_array($extension, ['png', 'webp'], true)) {
            $errors[] = "Foto tampak {$side} ({$fileName}) harus berformat .png atau .webp transparan.";

            return ['errors' => $errors, 'warnings' => $warnings, 'meta' => null];
        }

        $sizeBytes = filesize($filePath);
        if ($sizeBytes === false || $sizeBytes === 0) {
            $errors[] = "Foto tampak {$side} ({$fileName}) kosong atau tidak dapat dibaca.";

            return ['errors' => $errors, 'warnings' => $warnings, 'meta' => null];
        }

        $imageInfo = @getimagesize($filePath);
        if ($imageInfo === false) {
            $errors[] = "Foto tampak {$side} ({$fileName}) bukan file gambar yang valid.";

            return ['errors' => $errors, 'warnings' => $warnings, 'meta' => null];
        }

        $width = (int) $imageInfo[0];
        $height = (int) $imageInfo[1];
        $hasAlpha = $extension === 'png'
            ? $this->pngHasAlphaChannel($filePath)
            : $this->webpHasAlphaChannel($filePath);

        if (! $hasAlpha) {
            $errors[] = "Foto tampak {$side} ({$fileName}) tidak memiliki channel transparansi (alpha).";
        }

        if ($width < self::MIN_RECOMMENDED_WIDTH || $height < self::MIN_RECOMMENDED_HEIGHT) {
            $warnings[] = sprintf(
                'Resolusi foto tampak %s (%s: %dx%d px) di bawah rekomendasi minimal %dx%d px.',
                $side,
                $fileName,
                $width,
                $height,
                self::MIN_RECOMMENDED_WIDTH,
                self::MIN_RECOMMENDED_HEIGHT
            );
        }

        if ($sizeBytes > self::MAX_RECOMMENDED_IMAGE_BYTES) {
            $warnings[] = sprintf(
                'Ukuran foto tampak %s (%s: %.1f KB) melebihi rekomendasi 500 KB; optimasi ke WebP disarankan untuk LCP.',
                $side,
                $fileName,
                $sizeBytes / 1024
            );
        }

        return [
            'errors' => $errors,
            'warnings' => $warnings,
            'meta' => [
                'width' => $width,
                'height' => $height,
                'size_bytes' => $sizeBytes,
            ],
        ];
    }

    /**
     * Validate a single SVG file for 3D extrusion readiness.
     *
     * @return array{errors: array<int, string>, warnings: array<int, string>}
     */
    public function validateSvgFile(string $filePath): array
    {
        $errors = [];
        $warnings = [];
        $fileName = basename($filePath);
        $contents = @file_get_contents($filePath);

        if ($contents === false || trim($contents) === '') {
            return [
                'errors' => ["File SVG ({$fileName}) kosong atau tidak dapat dibaca."],
                'warnings' => [],
            ];
        }

        $dom = new DOMDocument;
        $previousErrors = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($contents, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        if (! $loaded || $dom->documentElement === null || strtolower($dom->documentElement->localName) !== 'svg') {
            return [
                'errors' => ["File SVG ({$fileName}) tidak valid atau bukan dokumen <svg>."],
                'warnings' => [],
            ];
        }

        if ($dom->getElementsByTagName('image')->length > 0) {
            $errors[] = "File SVG ({$fileName}) mengandung elemen raster <image>; harus murni vektor untuk 3D Chrome.";
        }

        if ($dom->getElementsByTagName('text')->length > 0) {
            $warnings[] = "File SVG ({$fileName}) masih mengandung elemen <text>; konversi ke Outlines/Paths agar aman di-extrude ke 3D.";
        }

        $geometryCount = 0;
        foreach (['path', 'polygon', 'rect', 'circle', 'ellipse', 'polyline'] as $tag) {
            $geometryCount += $dom->getElementsByTagName($tag)->length;
        }

        if ($geometryCount === 0) {
            $errors[] = "File SVG ({$fileName}) tidak memiliki path/geometri vektor.";
        }

        return ['errors' => $errors, 'warnings' => $warnings];
    }

    /**
     * Validate an Adobe Illustrator (.ai) file header.
     *
     * @return array{errors: array<int, string>, warnings: array<int, string>}
     */
    public function validateAiFile(string $filePath): array
    {
        $fileName = basename($filePath);
        $handle = @fopen($filePath, 'rb');

        if ($handle === false) {
            return [
                'errors' => ["File AI ({$fileName}) tidak dapat dibaca."],
                'warnings' => [],
            ];
        }

        $header = fread($handle, 16) ?: '';
        fclose($handle);

        if (! str_starts_with($header, '%PDF-') && ! str_starts_with($header, '%!PS-Adobe')) {
            return [
                'errors' => ["File AI ({$fileName}) tidak memiliki header Adobe Illustrator/PDF yang valid."],
                'warnings' => [],
            ];
        }

        return ['errors' => [], 'warnings' => []];
    }

    /**
     * Validate a binary glTF 2.0 (.glb) file.
     *
     * @return array{errors: array<int, string>, warnings: array<int, string>, meta: array{file: string, size_kb: float, meshes: int, draco: bool}|null}
     */
    public function validateGlbFile(string $filePath): array
    {
        $errors = [];
        $warnings = [];
        $fileName = basename($filePath);
        $fileSize = filesize($filePath);

        if ($fileSize === false || $fileSize < 20) {
            return [
                'errors' => ["File 3D ({$fileName}) terlalu kecil atau korup untuk format .glb."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        $handle = @fopen($filePath, 'rb');
        if ($handle === false) {
            return [
                'errors' => ["File 3D ({$fileName}) tidak dapat dibuka."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        $headerRaw = fread($handle, 20);
        if ($headerRaw === false || strlen($headerRaw) < 20) {
            fclose($handle);

            return [
                'errors' => ["Header glTF 2.0 pada {$fileName} tidak lengkap."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        $header = unpack('Vmagic/Vversion/Vlength/VchunkLength/VchunkType', $headerRaw);
        if ($header === false) {
            fclose($handle);

            return [
                'errors' => ["Gagal membaca header biner {$fileName}."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        // Magic "glTF" (0x46546C67) and version 2.
        if ((int) $header['magic'] !== 0x46546C67 || (int) $header['version'] !== 2) {
            fclose($handle);

            return [
                'errors' => ["File {$fileName} bukan file glTF 2.0 binary (.glb) yang valid."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        if ((int) $header['length'] !== $fileSize) {
            fclose($handle);

            return [
                'errors' => ["Ukuran file {$fileName} ({$fileSize} bytes) tidak cocok dengan header GLB ({$header['length']} bytes)."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        // First chunk must be JSON (0x4E4F534A).
        if ((int) $header['chunkType'] !== 0x4E4F534A) {
            fclose($handle);

            return [
                'errors' => ["Chunk pertama pada {$fileName} bukan glTF JSON."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        $chunkLength = (int) $header['chunkLength'];
        $jsonRaw = $chunkLength > 0 ? fread($handle, $chunkLength) : false;
        fclose($handle);

        $gltf = is_string($jsonRaw) ? json_decode($jsonRaw, true) : null;
        if (! is_array($gltf) || ! isset($gltf['asset']['version']) || ! str_starts_with((string) $gltf['asset']['version'], '2.')) {
            return [
                'errors' => ["Metadata glTF JSON pada {$fileName} tidak valid atau bukan versi 2.x."],
                'warnings' => [],
                'meta' => null,
            ];
        }

        $meshCount = is_array($gltf['meshes'] ?? null) ? count($gltf['meshes']) : 0;
        if ($meshCount === 0) {
            $errors[] = "Model 3D ({$fileName}) tidak memiliki mesh.";
        }

        $extensionsUsed = is_array($gltf['extensionsUsed'] ?? null) ? $gltf['extensionsUsed'] : [];
        $hasDraco = in_array('KHR_draco_mesh_compression', $extensionsUsed, true);

        if ($fileSize > self::MAX_ALLOWED_GLB_BYTES) {
            $errors[] = sprintf(
                'Ukuran model 3D (%s: %.2f MB) melebihi batas maksimal 15 MB untuk web.',
                $fileName,
                $fileSize / 1048576
            );
        } elseif ($fileSize > self::MAX_RECOMMENDED_GLB_BYTES) {
            $warnings[] = sprintf(
                'Ukuran model 3D (%s: %.2f MB) melebihi target optimal 5 MB; disarankan kompresi Draco + texture WebP.',
                $fileName,
                $fileSize / 1048576
            );
        }

        return [
            'errors' => $errors,
            'warnings' => $warnings,
            'meta' => [
                'file' => $fileName,
                'size_kb' => round($fileSize / 1024, 1),
                'meshes' => $meshCount,
                'draco' => $hasDraco,
            ],
        ];
    }

    private function resolveProductImagePath(Product $product, ?string $asset, string $productsDirectory): ?string
    {
        $value = trim((string) $asset);

        if ($value === '') {
            return null;
        }

        $customCandidate = rtrim($productsDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$value;
        if (is_file($customCandidate)) {
            return $customCandidate;
        }

        return $product->resolveAssetFilePath($value);
    }

    private function pngHasAlphaChannel(string $filePath): bool
    {
        $handle = @fopen($filePath, 'rb');
        if ($handle === false) {
            return false;
        }

        // PNG signature (8 bytes) + IHDR length (4) + "IHDR" (4) + width (4) + height (4) + bitDepth (1) + colorType (1)
        $header = fread($handle, 26);
        if ($header === false || strlen($header) < 26 || substr($header, 0, 8) !== "\x89PNG\r\n\x1A\n") {
            fclose($handle);

            return false;
        }

        $colorType = ord($header[25]);
        if ($colorType === 4 || $colorType === 6) {
            fclose($handle);

            return true;
        }

        // Check for tRNS chunk (indexed palette transparency) within first 64 KB.
        $rest = fread($handle, 65536) ?: '';
        fclose($handle);

        return str_contains($rest, 'tRNS');
    }

    private function webpHasAlphaChannel(string $filePath): bool
    {
        $handle = @fopen($filePath, 'rb');
        if ($handle === false) {
            return false;
        }

        $header = fread($handle, 30);
        fclose($handle);

        if ($header === false || strlen($header) < 21 || substr($header, 0, 4) !== 'RIFF' || substr($header, 8, 4) !== 'WEBP') {
            return false;
        }

        $chunk = substr($header, 12, 4);

        if ($chunk === 'VP8X') {
            // Bit 4 (0x10) of flags byte at offset 20 indicates alpha channel.
            return (ord($header[20]) & 0x10) !== 0;
        }

        if ($chunk === 'VP8L') {
            // Lossless WebP supports alpha natively.
            return true;
        }

        return false;
    }
}
