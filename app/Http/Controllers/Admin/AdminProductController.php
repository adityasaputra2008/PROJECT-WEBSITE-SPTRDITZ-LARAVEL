<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = Product::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active, SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive, SUM(CASE WHEN stock <= 5 THEN 1 ELSE 0 END) as low_stock')
            ->first();

        $totalProducts = (int) ($stats->total ?? 0);
        $activeProducts = (int) ($stats->active ?? 0);
        $inactiveProducts = (int) ($stats->inactive ?? 0);
        $lowStockProducts = (int) ($stats->low_stock ?? 0);

        return view('admin.products.index', compact(
            'products',
            'search',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'lowStockProducts'
        ));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?? $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_new'] = $request->boolean('is_new');
        $validated['tier_label'] = trim((string) ($validated['tier_label'] ?? '')) !== '' ? trim((string) $validated['tier_label']) : null;
        $validated['material_tags'] = $this->parseMaterialTags($validated['material_tags'] ?? null);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('image_back')) {
            $validated['image_back'] = $request->file('image_back')->store('products', 'public');
        }

        if ($request->hasFile('model_3d')) {
            $validated['model_3d'] = $this->store3dModel($request->file('model_3d'));
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?? $validated['name'],
            $product->id
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_new'] = $request->boolean('is_new');
        $validated['tier_label'] = trim((string) ($validated['tier_label'] ?? '')) !== '' ? trim((string) $validated['tier_label']) : null;
        $validated['material_tags'] = $this->parseMaterialTags($validated['material_tags'] ?? null);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            $this->deleteStoredAsset($product->image, 'products/');
            $validated['image'] = $newImage;
        }

        if ($request->hasFile('image_back')) {
            $newImageBack = $request->file('image_back')->store('products', 'public');
            $this->deleteStoredAsset($product->image_back, 'products/');
            $validated['image_back'] = $newImageBack;
        }

        if ($request->hasFile('model_3d')) {
            $newModel3d = $this->store3dModel($request->file('model_3d'));
            $this->deleteStoredAsset($product->model_3d, 'models/');
            $validated['model_3d'] = $newModel3d;
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteStoredAsset($product->image, 'products/');
        $this->deleteStoredAsset($product->image_back, 'products/');
        $this->deleteStoredAsset($product->model_3d, 'models/');

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Validate product create/update request payload including 2D/3D media assets.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product?->id),
            ],
            'description' => ['nullable', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'tier_label' => ['nullable', 'string', Rule::in(array_keys(Product::TIER_LABELS))],
            'is_new' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_back' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'model_3d' => ['nullable', 'file', 'extensions:glb,gltf', 'max:20480', $this->model3dContentRule()],
            'material_tags' => ['nullable', 'string', 'max:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Verify uploaded .glb/.gltf file signature to prevent spoofed file uploads.
     */
    private function model3dContentRule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            if (! $value instanceof UploadedFile) {
                return;
            }

            $extension = strtolower($value->getClientOriginalExtension());
            $realPath = $value->getRealPath();

            if ($realPath === false || ! is_file($realPath)) {
                $fail('File model 3D tidak dapat dibaca.');

                return;
            }

            if ($extension === 'glb') {
                $handle = @fopen($realPath, 'rb');
                $headerRaw = $handle !== false ? fread($handle, 12) : false;
                if ($handle !== false) {
                    fclose($handle);
                }

                if ($headerRaw === false || strlen($headerRaw) < 12) {
                    $fail('File .glb tidak valid atau korup.');

                    return;
                }

                $header = unpack('Vmagic/Vversion/Vlength', $headerRaw);
                if ($header === false || (int) $header['magic'] !== 0x46546C67 || (int) $header['version'] !== 2) {
                    $fail('File .glb harus berformat glTF 2.0 binary yang valid.');
                }

                return;
            }

            if ($extension === 'gltf') {
                $contents = @file_get_contents($realPath);
                $decoded = is_string($contents) ? json_decode($contents, true) : null;

                if (! is_array($decoded) || ! isset($decoded['asset']['version'])) {
                    $fail('File .gltf harus berupa dokumen JSON glTF yang valid.');

                    return;
                }

                foreach (['buffers', 'images'] as $resourceKey) {
                    if (! isset($decoded[$resourceKey]) || ! is_array($decoded[$resourceKey])) {
                        continue;
                    }

                    foreach ($decoded[$resourceKey] as $entry) {
                        if (! is_array($entry) || ! isset($entry['uri']) || ! is_string($entry['uri'])) {
                            continue;
                        }

                        $uri = trim($entry['uri']);
                        if ($uri !== '' && ! str_starts_with(strtolower($uri), 'data:')) {
                            $fail('File .gltf harus self-contained (tanpa URI eksternal/relatif). Gunakan format .glb yang direkomendasikan.');

                            return;
                        }
                    }
                }
            }
        };
    }

    /**
     * Store uploaded 3D model preserving its validated .glb/.gltf extension.
     */
    private function store3dModel(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $safeExtension = in_array($extension, ['glb', 'gltf'], true) ? $extension : 'glb';
        $filename = Str::uuid()->toString().'.'.$safeExtension;

        return (string) $file->storeAs('models', $filename, 'public');
    }

    /**
     * Delete a stored file from public disk when it belongs to the expected managed prefix.
     */
    private function deleteStoredAsset(?string $path, string $managedPrefix): void
    {
        if (is_string($path) && str_starts_with($path, $managedPrefix)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Parse comma-separated material tags into a clean deduplicated array.
     *
     * @return array<int, string>
     */
    private function parseMaterialTags(mixed $raw): array
    {
        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        $tags = [];

        foreach (explode(',', $raw) as $part) {
            $tag = trim($part);

            if ($tag !== '' && mb_strlen($tag) <= 50) {
                $tags[] = $tag;
            }
        }

        return array_slice(array_values(array_unique($tags)), 0, 20);
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'produk';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
