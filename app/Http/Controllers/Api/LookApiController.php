<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LookResource;
use App\Models\Look;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class LookApiController extends Controller
{
    /**
     * Return active "Try the Look" outfits with eager-loaded active products and bundle totals.
     */
    public function index(): AnonymousResourceCollection
    {
        $cacheKey = 'storefront.api.looks.v'.Look::cacheVersion();

        $looks = Cache::remember(
            $cacheKey,
            Look::STOREFRONT_CACHE_TTL,
            static fn () => Look::query()
                ->where('is_active', true)
                ->with(['products' => function ($query): void {
                    $query->where('is_active', true);
                }])
                ->latest('id')
                ->limit(50)
                ->get()
        );

        return LookResource::collection($looks);
    }

    /**
     * Return a single active look by slug with its bundled products.
     */
    public function show(string $slug): LookResource
    {
        $look = Look::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->with(['products' => function ($query): void {
                $query->where('is_active', true);
            }])
            ->firstOrFail();

        return new LookResource($look);
    }
}
