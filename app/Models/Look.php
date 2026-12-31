<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Look extends Model
{
    public const int STOREFRONT_CACHE_TTL = 300;

    protected static function booted(): void
    {
        static::saved(static fn (): null => self::flushStorefrontCache());
        static::deleted(static fn (): null => self::flushStorefrontCache());
    }

    public static function cacheVersion(): int
    {
        return (int) Cache::get('storefront.looks.version', 1);
    }

    public static function flushStorefrontCache(): null
    {
        $nextVersion = self::cacheVersion() + 1;
        Cache::forever('storefront.looks.version', $nextVersion);
        Cache::forget('storefront.collection.looks');
        Cache::forget('storefront.api.looks');

        return null;
    }

    /**
     * Fetch cached active looks with eager-loaded active products using plain arrays
     * so Laravel 13 cache (serializable_classes = false) safely deserializes without __PHP_Incomplete_Class.
     *
     * @return EloquentCollection<int, self>
     */
    public static function cachedActiveLooks(int $limit = 50): EloquentCollection
    {
        $cacheKey = sprintf('storefront.looks.arr.v%d.%d', self::cacheVersion(), $limit);

        /** @var array<int, array{look: array<string, mixed>, products: array<int, array<string, mixed>>}> $entries */
        $entries = Cache::remember(
            $cacheKey,
            self::STOREFRONT_CACHE_TTL,
            static fn (): array => self::query()
                ->where('is_active', true)
                ->with(['products' => static function ($query): void {
                    $query->where('is_active', true);
                }])
                ->latest('id')
                ->limit($limit)
                ->get()
                ->map(static fn (self $look): array => [
                    'look' => $look->getAttributes(),
                    'products' => $look->products
                        ->map(static fn (Product $product): array => $product->getAttributes())
                        ->all(),
                ])
                ->all()
        );

        $hydrated = new EloquentCollection;

        foreach ($entries as $entry) {
            /** @var self|null $look */
            $look = self::hydrate([$entry['look']])->first();
            if ($look !== null) {
                $look->setRelation('products', Product::hydrate($entry['products']));
                $hydrated->push($look);
            }
        }

        return $hydrated;
    }

    protected $fillable = [
        'name',
        'slug',
        'model_image',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'look_product')
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('look_product.sort_order');
    }

    public function getModelImageUrlAttribute(): ?string
    {
        $image = trim((string) $this->model_image);

        if ($image === '') {
            return null;
        }

        if (str_starts_with($image, 'looks/')) {
            if (! Storage::disk('public')->exists($image)) {
                return null;
            }

            return asset('storage/'.$image);
        }

        if (is_file(public_path('assets/looks/'.$image))) {
            return asset('assets/looks/'.$image);
        }

        if (is_file(public_path('assets/images/'.$image))) {
            return asset('assets/images/'.$image);
        }

        return null;
    }

    public function getBundleTotalAttribute(): float
    {
        $products = $this->relationLoaded('products')
            ? $this->products
            : $this->products()->get();

        return (float) $products->sum(static fn (Product $product): float => (float) $product->price);
    }
}
