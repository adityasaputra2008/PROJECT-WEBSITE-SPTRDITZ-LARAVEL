<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Model::preventLazyLoading(! app()->isProduction());

        if (app()->isProduction() && str_starts_with((string) config('app.url', ''), 'https://')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('admin-login', static function (Request $request): Limit {
            $emailKey = Str::transliterate(Str::lower(trim((string) $request->input('email', ''))));

            return Limit::perMinute(5)->by($emailKey.'|'.$request->ip());
        });

        RateLimiter::for('contact', static function (Request $request): Limit {
            return Limit::perMinute(5)->by((string) $request->ip());
        });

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
