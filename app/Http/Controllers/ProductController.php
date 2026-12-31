<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Cache::remember(
            'storefront.shop.products.v'.Product::cacheVersion(),
            Product::STOREFRONT_CACHE_TTL,
            static fn () => Product::query()
                ->where('is_active', true)
                ->latest()
                ->limit(100)
                ->get()
        );

        $backgroundTheme = SiteSetting::backgroundTheme();

        return view('shop', compact('products', 'backgroundTheme'));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('product-detail', compact('product'));
    }
}
