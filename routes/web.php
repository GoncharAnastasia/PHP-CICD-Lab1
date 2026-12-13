<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\EntityManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\Web\HealthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\SentryTestController;
use App\Http\Middleware\AdminAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/health', HealthController::class)->name('health');

Route::get('/categories', [CatalogController::class, 'categories'])
    ->name('categories.index');

Route::get('/categories/{category}', [CatalogController::class, 'show'])
    ->whereNumber('category')
    ->name('categories.show');

Route::pattern('category', '[0-9]+');
Route::pattern('product', '[0-9]+');

Route::resource('products', ProductController::class)
    ->only(['index', 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::resource('products', ProductController::class)
        ->except(['index', 'show']);

    Route::post('/catalog/products', [ProductController::class, 'store'])
        ->name('products.form.store');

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

Route::middleware(['auth', AdminAccess::class])->group(function () {
    Route::get('/categories/create', [CatalogController::class, 'create'])
        ->name('categories.create');

    Route::post('/categories', [CatalogController::class, 'store'])
        ->name('categories.store');

    Route::get('/categories/{category}/edit', [CatalogController::class, 'edit'])
        ->whereNumber('category')
        ->name('categories.edit');

    Route::put('/categories/{category}', [CatalogController::class, 'update'])
        ->whereNumber('category')
        ->name('categories.update');

    Route::delete('/categories/{category}', [CatalogController::class, 'destroy'])
        ->whereNumber('category')
        ->name('categories.destroy');

    Route::get('/orders/create', [OrderManagementController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderManagementController::class, 'store'])
        ->name('orders.store');

    Route::delete('/orders/{id}', [OrderManagementController::class, 'destroy'])
        ->whereNumber('id')
        ->name('orders.destroy');
});

Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('orders.edit');

Route::middleware(['auth', AdminAccess::class])
    ->prefix('management')
    ->where(['entity' => 'users|carts|payments|deliveries'])
    ->group(function () {
        Route::get('/{entity}', [EntityManagementController::class, 'index'])
            ->name('entities.index');

        Route::get('/{entity}/create', [EntityManagementController::class, 'create'])
            ->name('entities.create');

        Route::post('/{entity}', [EntityManagementController::class, 'store'])
            ->name('entities.store');

        Route::get('/{entity}/{id}', [EntityManagementController::class, 'show'])
            ->whereNumber('id')
            ->name('entities.show');

        Route::get('/{entity}/{id}/edit', [EntityManagementController::class, 'edit'])
            ->whereNumber('id')
            ->name('entities.edit');

        Route::put('/{entity}/{id}', [EntityManagementController::class, 'update'])
            ->whereNumber('id')
            ->name('entities.update');

        Route::delete('/{entity}/{id}', [EntityManagementController::class, 'destroy'])
            ->whereNumber('id')
            ->name('entities.destroy');
    });

Route::get('/sentry-test', SentryTestController::class)
    ->middleware('auth')
    ->name('sentry.test');
