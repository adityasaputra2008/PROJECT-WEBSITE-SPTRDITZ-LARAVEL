<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProductionDeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_web_and_api_routes_are_controller_based_for_route_caching(): void
    {
        $closureRoutes = [];

        /** @var RoutingRoute $route */
        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();

            // Skip framework internal diagnostic routes like /up or boost/storage
            if (in_array($uri, ['up', 'storage/{path}'], true) || str_starts_with($uri, '_boost')) {
                continue;
            }

            if ($route->getAction('uses') instanceof \Closure) {
                $closureRoutes[] = $uri;
            }
        }

        $this->assertSame([], $closureRoutes, 'Found uncacheable Closure routes: '.implode(', ', $closureRoutes));
    }

    public function test_server_configuration_files_support_3d_glb_mime_wasm_and_25mb_uploads(): void
    {
        $htaccess = (string) file_get_contents(public_path('.htaccess'));
        $userIni = (string) file_get_contents(public_path('.user.ini'));

        $this->assertStringContainsString('AddType model/gltf-binary .glb', $htaccess);
        $this->assertStringContainsString('AddType model/gltf+json .gltf', $htaccess);
        $this->assertStringContainsString('AddType application/wasm .wasm', $htaccess);
        $this->assertStringContainsString('RewriteRule ^(storage|assets)/.*\.(php|phtml|phar)$ - [F,L,NC]', $htaccess);
        $this->assertStringContainsString('RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]', $htaccess);

        $this->assertMatchesRegularExpression('/^upload_max_filesize\s*=\s*25M/m', $userIni);
        $this->assertMatchesRegularExpression('/^post_max_size\s*=\s*30M/m', $userIni);
    }

    public function test_production_env_template_has_safe_defaults_and_no_leaked_secrets(): void
    {
        $template = (string) file_get_contents(base_path('.env.production.example'));

        $this->assertStringContainsString('APP_ENV=production', $template);
        $this->assertStringContainsString('APP_DEBUG=false', $template);
        $this->assertStringContainsString('SESSION_SECURE_COOKIE=true', $template);
        $this->assertStringContainsString('SESSION_ENCRYPT=true', $template);
        $this->assertMatchesRegularExpression('/^APP_KEY=\s*$/m', $template);
        $this->assertMatchesRegularExpression('/^DB_PASSWORD=\s*$/m', $template);
    }

    public function test_healthcheck_and_public_pages_have_no_hardcoded_localhost_asset_urls(): void
    {
        $this->get('/up')->assertOk();

        URL::forceRootUrl('https://sptrditz.com');
        URL::forceScheme('https');

        try {
            foreach (['/', '/shop', '/collection', '/about', '/contact', '/cart'] as $path) {
                $response = $this->get('https://sptrditz.com'.$path)->assertOk();
                $html = (string) $response->getContent();

                $this->assertStringNotContainsString('http://localhost', $html);
                $this->assertStringNotContainsString('http://127.0.0.1', $html);
                $this->assertStringNotContainsString('localhost:5173', $html);
                $this->assertStringContainsString('https://sptrditz.com/build/assets/', $html);
            }
        } finally {
            URL::forceRootUrl(null);
            URL::forceScheme(null);
        }
    }
}
