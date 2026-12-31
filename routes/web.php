<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLookController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN WEBSITE (100% Route-Cacheable)
// ==========================================

Route::get('/', [StorefrontController::class, 'home'])
    ->name('home');

Route::get('/shop', [ProductController::class, 'index'])
    ->name('shop');

Route::get('/product-detail/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/collection', [StorefrontController::class, 'collection'])
    ->name('collection');

Route::get('/about', [StorefrontController::class, 'about'])
    ->name('about');

Route::get('/contact', [StorefrontController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/cart', [StorefrontController::class, 'cart'])
    ->name('cart');

// ==========================================
// SPTRDITZ COLLECTION — ADMIN PANEL
// ==========================================

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.submit');

// ==========================================
// ROUTE ADMIN (WAJIB LOGIN / OWNER)
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('owner')
    ->group(function (): void {

        // Dashboard Admin
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // ==========================================
        // MANAJEMEN PRODUK — CRUD
        // ==========================================

        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [AdminProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [AdminProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [AdminProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
            ->name('products.destroy');

        // ==========================================
        // TRY THE LOOK (BUNDLING OUTFIT) — CRUD
        // ==========================================

        Route::get('/looks', [AdminLookController::class, 'index'])
            ->name('looks.index');

        Route::get('/looks/create', [AdminLookController::class, 'create'])
            ->name('looks.create');

        Route::post('/looks', [AdminLookController::class, 'store'])
            ->name('looks.store');

        Route::get('/looks/{look}/edit', [AdminLookController::class, 'edit'])
            ->name('looks.edit');

        Route::put('/looks/{look}', [AdminLookController::class, 'update'])
            ->name('looks.update');

        Route::delete('/looks/{look}', [AdminLookController::class, 'destroy'])
            ->name('looks.destroy');

        // ==========================================
        // PENGATURAN TEMA BACKGROUND
        // ==========================================

        Route::get('/settings', [AdminSettingController::class, 'edit'])
            ->name('settings.edit');

        Route::put('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');

        // Logout Admin
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });
