<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['home', 'shop', 'collection', 'about', 'contact', 'cart', 'product-detail'],
            static function (\Illuminate\View\View $view): void {
                if (! $view->offsetExists('backgroundTheme')) {
                    $view->with('backgroundTheme', SiteSetting::backgroundTheme());
                }
            }
        );
    }
}
