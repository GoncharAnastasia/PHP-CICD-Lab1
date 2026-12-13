<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\EntityManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AdminAccess;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'productsCount' => Product::count(),
        'categoriesCount' => Category::count(),
        'ordersCount' => Order::count(),
    ]);
})->name('home');

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
})->name('health');

Route::get('/categories', [CatalogController::class, 'categories'])
    ->name('categories.index');

Route::get('/categories/{id}', [CatalogController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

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

    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::post('/catalog/products', [ProductController::class, 'store'])
        ->name('products.form.store');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
        ->whereNumber('id')
        ->name('products.edit');

    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->whereNumber('id')
        ->name('products.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->whereNumber('id')
        ->name('products.destroy');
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

    Route::get('/categories/{id}/edit', [CatalogController::class, 'edit'])
        ->whereNumber('id')
        ->name('categories.edit');

    Route::put('/categories/{id}', [CatalogController::class, 'update'])
        ->whereNumber('id')
        ->name('categories.update');

    Route::delete('/categories/{id}', [CatalogController::class, 'destroy'])
        ->whereNumber('id')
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
