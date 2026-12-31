<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductApiController extends Controller
{
    /**
     * Return active products with 2D/3D asset metadata for frontend and 3D scenes.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $category = trim((string) $request->query('category', ''));
        $onlyWith3d = $request->boolean('has_3d');

        $products = Product::cachedActiveCatalog(
            category: $category,
            onlyWith3d: $onlyWith3d,
            limit: 100,
            orderByColumn: 'id'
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
