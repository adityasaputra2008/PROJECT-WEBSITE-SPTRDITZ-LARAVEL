<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const string DEFAULT_BACKGROUND_THEME = 'abstract-shader';

    /**
     * Five supported background theme presets for Home & Shop.
     *
     * @var array<string, array{label: string, description: string, preview: string}>
     */
    public const array THEME_PRESETS = [
        'abstract-shader' => [
            'label' => 'Abstract Shader',
            'description' => 'Obsidian atmosferik dengan kabut chrome dan aksen electric cyber-blue dinamis.',
            'preview' => 'radial-gradient(circle at 70% 35%, #2358ad 0%, #101521 50%, #050608 100%)',
        ],
        'clouds-sky' => [
            'label' => 'Clouds / Sky',
            'description' => 'Langit senja dramatis bernuansa slate-indigo dengan efek awan lembut bergerak.',
            'preview' => 'linear-gradient(160deg, #22344f 0%, #3d5678 48%, #131c2b 100%)',
        ],
        'dark-studio' => [
            'label' => 'Dark Studio',
            'description' => 'Ruang studio brutalist charcoal dengan pencahayaan spotlight atas yang fokus.',
            'preview' => 'radial-gradient(circle at 50% 15%, #343840 0%, #14161a 52%, #07080a 100%)',
        ],
        'gradient' => [
            'label' => 'Dynamic Gradient',
            'description' => 'Gradasi mesh modern perpaduan midnight indigo, violet, dan cyan gelap.',
            'preview' => 'linear-gradient(135deg, #1b1038 0%, #112645 50%, #092c38 100%)',
        ],
        'solid-minimalist' => [
            'label' => 'Solid Minimalist',
            'description' => 'Latar hitam matte ultra-bersih tanpa distraksi untuk fokus penuh pada produk.',
            'preview' => 'linear-gradient(180deg, #0b0c0f 0%, #07080a 100%)',
        ],
    ];

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            if (! Schema::hasTable('site_settings')) {
                return $default;
            }

            return Cache::remember(
                self::cacheKey($key),
                3600,
                static fn (): ?string => self::query()->where('key', $key)->value('value') ?? $default
            );
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget(self::cacheKey($key));
    }

    public static function backgroundTheme(): string
    {
        $theme = (string) self::getValue('background_theme', self::DEFAULT_BACKGROUND_THEME);

        return array_key_exists($theme, self::THEME_PRESETS)
            ? $theme
            : self::DEFAULT_BACKGROUND_THEME;
    }

    private static function cacheKey(string $key): string
    {
        return 'site_setting.'.$key;
    }
}
