<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminLookRequest;
use App\Models\Look;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminLookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $looks = Look::query()
            ->with('products')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = Look::query()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active, SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive')
            ->first();

        $totalLooks = (int) ($stats->total ?? 0);
        $activeLooks = (int) ($stats->active ?? 0);
        $inactiveLooks = (int) ($stats->inactive ?? 0);

        return view('admin.looks.index', compact(
            'looks',
            'search',
            'totalLooks',
            'activeLooks',
            'inactiveLooks'
        ));
    }

    public function create(): View
    {
        $products = Product::query()
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('admin.looks.create', [
            'look' => new Look,
            'products' => $products,
            'selectedProductIds' => [],
        ]);
    }

    public function store(AdminLookRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $productIds = $validated['product_ids'];
        unset($validated['product_ids']);

        $validated['slug'] = $this->makeUniqueSlug($validated['slug'] ?? $validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('model_image')) {
            $validated['model_image'] = $request->file('model_image')->store('looks', 'public');
        }

        $look = Look::create($validated);
        $look->products()->sync($this->buildSyncPayload($productIds));
        Look::flushStorefrontCache();

        return redirect()
            ->route('admin.looks.index')
            ->with('success', 'Look bundling outfit berhasil ditambahkan.');
    }

    public function edit(Look $look): View
    {
        $look->load('products');

        $products = Product::query()
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $selectedProductIds = $look->products->pluck('id')->all();

        return view('admin.looks.edit', compact('look', 'products', 'selectedProductIds'));
    }

    public function update(AdminLookRequest $request, Look $look): RedirectResponse
    {
        $validated = $request->validated();
        $productIds = $validated['product_ids'];
        unset($validated['product_ids']);

        $validated['slug'] = $this->makeUniqueSlug($validated['slug'] ?? $validated['name'], $look->id);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('model_image')) {
            $newImage = $request->file('model_image')->store('looks', 'public');
            $this->deleteStoredImage($look->model_image);
            $validated['model_image'] = $newImage;
        }

        $look->update($validated);
        $look->products()->sync($this->buildSyncPayload($productIds));
        Look::flushStorefrontCache();

        return redirect()
            ->route('admin.looks.index')
            ->with('success', 'Look bundling outfit berhasil diperbarui.');
    }

    public function destroy(Look $look): RedirectResponse
    {
        $this->deleteStoredImage($look->model_image);
        $look->delete();

        return redirect()
            ->route('admin.looks.index')
            ->with('success', 'Look berhasil dihapus.');
    }

    /**
     * @param  array<int, int|string>  $productIds
     * @return array<int, array{sort_order: int}>
     */
    private function buildSyncPayload(array $productIds): array
    {
        $sync = [];

        foreach (array_values($productIds) as $index => $productId) {
            $sync[(int) $productId] = ['sort_order' => $index];
        }

        return $sync;
    }

    private function deleteStoredImage(?string $path): void
    {
        if (is_string($path) && str_starts_with($path, 'looks/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'look';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Look::query()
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
