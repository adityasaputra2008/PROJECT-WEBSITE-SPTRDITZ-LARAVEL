
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;

// ==========================================
// HALAMAN WEBSITE
// ==========================================

Route::get('/', function () {
    $products = \App\Models\Product::query()
        ->where('is_active', true)
        ->latest()
        ->take(8)
        ->get();

    return view('home', compact('products'));
})->name('home');

Route::get('/shop', [ProductController::class, 'index'])
    ->name('shop');

Route::get('/product-detail/{slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/collection', function () {
    $products = \App\Models\Product::where('is_active', true)
        ->latest()
        ->get();

    return view('collection', compact('products'));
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

        // Logout Admin
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });