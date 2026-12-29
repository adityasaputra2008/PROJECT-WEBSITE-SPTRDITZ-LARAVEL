
<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLookController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\ProductController;
use App\Models\Look;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN WEBSITE
// ==========================================

Route::get('/', function () {
    $products = Product::query()
        ->where('is_active', true)
        ->latest()
        ->take(8)
        ->get();

    $flagshipProduct = Product::query()
        ->where('is_active', true)
        ->orderByRaw("CASE WHEN model_3d IS NOT NULL AND model_3d != '' THEN 0 WHEN slug = 'sptrditz-cyber-chrome-blue-boxy-tee' THEN 1 ELSE 2 END")
        ->first();

    $backgroundTheme = SiteSetting::backgroundTheme();

    return view('home', compact('products', 'flagshipProduct', 'backgroundTheme'));
})->name('home');

Route::get('/shop', [ProductController::class, 'index'])
    ->name('shop');

Route::get('/product-detail/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/collection', function () {
    $products = Product::where('is_active', true)
        ->latest()
        ->get();

    $looks = Look::query()
        ->where('is_active', true)
        ->with(['products' => function ($query): void {
            $query->where('is_active', true);
        }])
        ->latest('id')
        ->get();

    return view('collection', compact('products', 'looks'));
})->name('collection');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

// ==========================================
// SPTRDITZ COLLECTION — ADMIN PANEL
// ==========================================

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

// ==========================================
// ROUTE ADMIN (WAJIB LOGIN / OWNER)
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('owner')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // ==========================================
        // MANAJEMEN PRODUK — CRUD
        // ==========================================

        // Menampilkan daftar produk
        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

        // Menampilkan form tambah produk
        Route::get('/products/create', [AdminProductController::class, 'create'])
            ->name('products.create');

        // Menyimpan produk baru
        Route::post('/products', [AdminProductController::class, 'store'])
            ->name('products.store');

        // Menampilkan form edit produk
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])
            ->name('products.edit');

        // Memperbarui produk
        Route::put('/products/{product}', [AdminProductController::class, 'update'])
            ->name('products.update');

        // Menghapus produk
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
