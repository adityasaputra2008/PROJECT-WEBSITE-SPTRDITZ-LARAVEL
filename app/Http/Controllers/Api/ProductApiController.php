<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class ProductApiController extends Controller
{
    /**
     * Return active products with 2D/3D asset metadata for frontend and 3D scenes.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $category = trim((string) $request->query('category', ''));
        $onlyWith3d = $request->boolean('has_3d');

        $cacheKey = sprintf(
            'storefront.api.products.v%d.%s.%d',
            Product::cacheVersion(),
            sha1(strtolower($category)),
            $onlyWith3d ? 1 : 0
        );

        $products = Cache::remember(
            $cacheKey,
            Product::STOREFRONT_CACHE_TTL,
            static fn () => Product::query()
                ->where('is_active', true)
                ->when($category !== '', function ($query) use ($category): void {
                    $query->where('category', $category);
                })
                ->when($onlyWith3d, function ($query): void {
                    $query->whereNotNull('model_3d')
                        ->where('model_3d', '!=', '');
                })
                ->latest('id')
                ->limit(100)
                ->get()
        );

        return ProductResource::collection($products);
    }

    /**
     * Return a single active product by slug for detail view and 3D viewer.
     */
    public function show(string $slug): ProductResource
    {
        $product = Product::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductResource($product);
    }
}
