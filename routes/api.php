<?php

declare(strict_types=1);

use App\Http\Controllers\Api\CheckoutApiController;
use App\Http\Controllers\Api\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function (): void {
    Route::get('/products', [ProductApiController::class, 'index'])
        ->name('api.products.index');

    Route::get('/products/{slug}', [ProductApiController::class, 'show'])
        ->name('api.products.show');
});

Route::post('/checkout/whatsapp', [CheckoutApiController::class, 'whatsapp'])
    ->middleware('throttle:30,1')
    ->name('api.checkout.whatsapp');
