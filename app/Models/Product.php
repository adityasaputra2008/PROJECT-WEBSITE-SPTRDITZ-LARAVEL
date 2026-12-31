<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    public const int STOREFRONT_CACHE_TTL = 300;

    protected static function booted(): void
    {
        static::saved(static fn (): null => self::flushStorefrontCache());
        static::deleted(static fn (): null => self::flushStorefrontCache());
    }

    public static function cacheVersion(): int
    {
        return (int) Cache::get('storefront.products.version', 1);
    }

    public static function flushStorefrontCache(): null
    {
        $nextVersion = self::cacheVersion() + 1;
        Cache::forever('storefront.products.version', $nextVersion);
        Cache::forget('storefront.home.products');
        Cache::forget('storefront.home.flagship');
        Cache::forget('storefront.shop.products');
        Cache::forget('storefront.collection.products');
        Look::flushStorefrontCache();

        return null;
    }

    /**
     * Fetch cached active products for Home (stored as plain arrays for Laravel 13 safe deserialization).
     *
     * @return EloquentCollection<int, self>
     */
    public static function cachedHomeProducts(int $limit = 8): EloquentCollection
    {
        /** @var array<int, array<string, mixed>> $rows */
        $rows = Cache::remember(
            sprintf('storefront.home.products.arr.v%d.%d', self::cacheVersion(), $limit),
            self::STOREFRONT_CACHE_TTL,
            static fn (): array => self::query()
                ->where('is_active', true)
                ->latest()
                ->take($limit)
                ->get()
                ->map(static fn (self $product): array => $product->getAttributes())
                ->all()
        );

        return self::hydrate($rows);
    }

    /**
     * Fetch cached flagship Drop 01 product for Home 3D scrollytelling.
     */
    public static function cachedFlagshipProduct(): ?self
    {
        /** @var array<string, mixed>|null $attributes */
        $attributes = Cache::remember(
            'storefront.home.flagship.arr.v'.self::cacheVersion(),
            self::STOREFRONT_CACHE_TTL,
            static function (): ?array {
                $flagship = self::query()
                    ->where('is_active', true)
                    ->orderByRaw("CASE WHEN model_3d IS NOT NULL AND model_3d != '' THEN 0 WHEN slug = 'sptrditz-cyber-chrome-blue-boxy-tee' THEN 1 ELSE 2 END")
                    ->first();

                return $flagship?->getAttributes();
            }
        );

        if (! is_array($attributes)) {
            return null;
        }

        return self::hydrate([$attributes])->first();
    }

    /**
     * Fetch cached active catalog products with optional category and 3D filters.
     *
     * @return EloquentCollection<int, self>
     */
    public static function cachedActiveCatalog(
        string $category = '',
        bool $onlyWith3d = false,
        int $limit = 100,
        string $orderByColumn = 'created_at'
    ): EloquentCollection {
        $safeOrderColumn = in_array($orderByColumn, ['id', 'created_at'], true) ? $orderByColumn : 'created_at';
        $cacheKey = sprintf(
            'storefront.catalog.arr.v%d.%s.%d.%d.%s',
            self::cacheVersion(),
            sha1(strtolower($category)),
            $onlyWith3d ? 1 : 0,
            $limit,
            $safeOrderColumn
        );

        /** @var array<int, array<string, mixed>> $rows */
        $rows = Cache::remember(
            $cacheKey,
            self::STOREFRONT_CACHE_TTL,
            static fn (): array => self::query()
                ->where('is_active', true)
                ->when($category !== '', static function ($query) use ($category): void {
                    $query->where('category', $category);
                })
                ->when($onlyWith3d, static function ($query): void {
                    $query->whereNotNull('model_3d')
                        ->where('model_3d', '!=', '');
                })
                ->latest($safeOrderColumn)
                ->limit($limit)
                ->get()
                ->map(static fn (self $product): array => $product->getAttributes())
                ->all()
        );

        return self::hydrate($rows);
    }

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'compare_at_price',
        'tier_label',
        'is_new',
        'category',
        'color',
        'image',
        'image_back',
        'model_3d',
        'material_tags',
        'stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_new' => 'boolean',
            'material_tags' => 'array',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function looks(): BelongsToMany
    {
        return $this->belongsToMany(Look::class, 'look_product')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public const int LOW_STOCK_THRESHOLD = 5;

    /**
     * Supported non-standard product tier badges (null = standard, no badge).
     *
     * @var array<string, string>
     */
    public const array TIER_LABELS = [
        'premium' => 'PREMIUM',
        'limited' => 'LIMITED',
        'exclusive' => 'EXCLUSIVE',
    ];

    public function getStockStatusAttribute(): string
    {
        if ($this->stock <= 0) {
            return 'out_of_stock';
        }

        if ($this->stock <= self::LOW_STOCK_THRESHOLD) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    /**
     * Compute ordered display badges for stock status, NEW label, and tier (Premium/Limited/Exclusive).
     *
     * @return array<int, array{text: string, type: string}>
     */
    public function getDisplayBadgesAttribute(): array
    {
        $badges = [];

        if ($this->stock <= 0) {
            $badges[] = ['text' => 'HABIS', 'type' => 'sold-out'];
        } elseif ($this->stock <= self::LOW_STOCK_THRESHOLD) {
            $badges[] = ['text' => "STOK MENIPIS ({$this->stock})", 'type' => 'low-stock'];
        }

        if ($this->is_new) {
            $badges[] = ['text' => 'NEW', 'type' => 'new'];
        }

        $tier = strtolower(trim((string) $this->tier_label));
        if ($tier !== '' && isset(self::TIER_LABELS[$tier])) {
            $badges[] = ['text' => self::TIER_LABELS[$tier], 'type' => $tier];
        }

        return $badges;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->compare_at_price !== null
            && (float) $this->compare_at_price > (float) $this->price
            && (float) $this->price > 0;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->has_discount) {
            return null;
        }

        $compare = (float) $this->compare_at_price;
        $selling = (float) $this->price;

        return (int) max(1, min(99, round((1 - ($selling / $compare)) * 100)));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveProductImageUrl($this->image);
    }

    public function getImageBackUrlAttribute(): ?string
    {
        return $this->resolveProductImageUrl($this->image_back);
    }

    public function getModel3dUrlAttribute(): ?string
    {
        $model = trim((string) $this->model_3d);

        if ($model === '') {
            return null;
        }

        if (str_starts_with($model, 'models/')) {
            if (! Storage::disk('public')->exists($model)) {
                return null;
            }

            return asset('storage/'.$model);
        }

        $modelPath = public_path('assets/models/'.$model);

        if (! is_file($modelPath)) {
            return null;
        }

        return asset('assets/models/'.$model);
    }

    public function resolveAssetFilePath(?string $asset, string $defaultDirectory = 'assets/products'): ?string
    {
        $value = trim((string) $asset);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, 'products/') || str_starts_with($value, 'models/')) {
            $storagePath = Storage::disk('public')->path($value);

            return is_file($storagePath) ? $storagePath : null;
        }

        $candidates = [
            public_path(trim($defaultDirectory, '/').'/'.$value),
            public_path('assets/images/'.$value),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function resolveProductImageUrl(?string $image): ?string
    {
        $value = trim((string) $image);

        if ($value === '') {
            return null;
        }

        // Uploaded images in Laravel storage.
        if (str_starts_with($value, 'products/')) {
            if (! Storage::disk('public')->exists($value)) {
                return null;
            }

            return asset('storage/'.$value);
        }

        // Standardized product assets in public/assets/products.
        if (is_file(public_path('assets/products/'.$value))) {
            return asset('assets/products/'.$value);
        }

        // Legacy default images in public/assets/images.
        if (is_file(public_path('assets/images/'.$value))) {
            return asset('assets/images/'.$value);
        }

        return null;
    }
}
