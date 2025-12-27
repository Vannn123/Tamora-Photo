<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\UserCartController;
use App\Http\Controllers\User\UserOrderController;
use App\Http\Controllers\User\UserProductController;
use Illuminate\Support\Facades\Route;

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::get('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes (tanpa middleware, cek session di controller)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('products', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('finance/report', [OrderController::class, 'financeReport'])->name('finance.report');
});

// User Routes
Route::prefix('/')->name('user.')->group(function () {
    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Authentication
    Route::get('login', [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [UserAuthController::class, 'login']);
    Route::get('register', [UserAuthController::class, 'showRegister'])->name('register');
    Route::post('register', [UserAuthController::class, 'register']);
    Route::post('logout', [UserAuthController::class, 'logout'])->name('logout');

    // Products & Services
    Route::get('services', [UserProductController::class, 'services'])->name('services');
    Route::get('products', [UserProductController::class, 'products'])->name('products');
    Route::get('products/{product}', [UserProductController::class, 'show'])->name('products.show');

    // Protected User Routes
    Route::middleware(['auth'])->group(function () {
        // Cart
        Route::get('cart', [UserCartController::class, 'index'])->name('cart.index');
        Route::post('cart', [UserCartController::class, 'store'])->name('cart.store');
        Route::put('cart/{cart}', [UserCartController::class, 'update'])->name('cart.update');
        Route::delete('cart/{cart}', [UserCartController::class, 'destroy'])->name('cart.destroy');

        // Orders
        Route::get('orders', [UserOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [UserOrderController::class, 'show'])->name('orders.show');
        Route::get('checkout', [UserOrderController::class, 'checkout'])->name('orders.checkout');
        Route::post('orders', [UserOrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{order}/invoice', [UserOrderController::class, 'invoice'])->name('orders.invoice');
    });
});
