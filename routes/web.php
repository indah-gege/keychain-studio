<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CustomOrderController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController    as AdminProductController;
use App\Http\Controllers\Admin\CategoryController   as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController      as AdminOrderController;
use App\Http\Controllers\Admin\CustomOrderController as AdminCustomOrderController;
use App\Http\Controllers\Admin\UserController       as AdminUserController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────
//  PUBLIC ROUTES
// ─────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/products/{product:slug}', [HomeController::class, 'show'])->name('products.show');

// ─────────────────────────────────────────────────
//  AUTH ROUTES (Breeze)
// ─────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─────────────────────────────────────────────────
//  USER ROUTES (harus login, bukan admin)
// ─────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Checkout
    Route::get('/checkout', [CartController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');

    // My Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Custom Orders
    Route::get('/custom-order/create', [CustomOrderController::class, 'create'])->name('custom-orders.create');
    Route::post('/custom-order', [CustomOrderController::class, 'store'])->name('custom-orders.store');
    Route::get('/custom-orders', [CustomOrderController::class, 'index'])->name('custom-orders.index');
});

// ─────────────────────────────────────────────────
//  ADMIN ROUTES (harus login + role admin)
// ─────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products CRUD
    Route::get('/products',              [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create',       [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products',             [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}',    [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    // Categories
    Route::get('/categories',              [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories',             [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}',   [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}',[AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // Orders
    Route::get('/orders',              [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}',      [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Custom Orders
    Route::get('/custom-orders',                   [AdminCustomOrderController::class, 'index'])->name('custom-orders.index');
    Route::get('/custom-orders/{customOrder}',     [AdminCustomOrderController::class, 'show'])->name('custom-orders.show');
    Route::patch('/custom-orders/{customOrder}',   [AdminCustomOrderController::class, 'update'])->name('custom-orders.update');

    // Users
    Route::get('/users',         [AdminUserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});