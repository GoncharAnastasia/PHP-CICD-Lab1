<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'application' => 'NovaShop',
        'timestamp' => now(),
    ]);
})->name('health');

Route::get('/categories', [CatalogController::class, 'categories'])
    ->name('categories.index');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])
        ->name('index');

    Route::post('/', [ProductController::class, 'store'])
        ->middleware('product.access')
        ->name('store');

    Route::get('/{id}', [ProductController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::prefix('orders')
    ->name('orders.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [OrderController::class, 'index'])
            ->name('index');

        Route::get('/{id}', [OrderController::class, 'show'])
            ->whereNumber('id')
            ->name('show');

        Route::put('/{id}/products', [OrderController::class, 'syncProducts'])
            ->whereNumber('id')
            ->name('products.sync');
    });
