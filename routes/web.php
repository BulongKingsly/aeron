<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Public e-commerce storefront landing page
Route::get('/', [StorefrontController::class, 'index'])->name('home');
Route::redirect('/shop', '/products');

// Guest-only authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated Stock Manager routes (registered before public {id} show routes so /create resolves properly)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::post('/products/{product}/adjust', [ProductController::class, 'adjust'])
        ->name('products.adjust');

    Route::resource('orders', OrderController::class)->except(['index', 'show']);
    Route::post('/orders/{order}/items', [OrderController::class, 'attachItem'])
        ->name('orders.items.attach');
    Route::patch('/orders/{order}/items/{product}', [OrderController::class, 'updateItem'])
        ->name('orders.items.update');
    Route::delete('/orders/{order}/items/{product}', [OrderController::class, 'detachItem'])
        ->name('orders.items.detach');
    Route::put('/orders/{order}/items/sync', [OrderController::class, 'syncItems'])
        ->name('orders.items.sync');
});

// Admin-only lookup management (Categories and Suppliers)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['index', 'show']);
    Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);
});

// Public catalog, detail, and relationship viewing routes (read-only for guests)
Route::resource('products', ProductController::class)->only(['index', 'show'])->whereNumber('product');
Route::resource('orders', OrderController::class)->only(['index', 'show'])->whereNumber('order');
Route::resource('categories', CategoryController::class)->only(['index', 'show'])->whereNumber('category');
Route::resource('suppliers', SupplierController::class)->only(['index', 'show'])->whereNumber('supplier');
