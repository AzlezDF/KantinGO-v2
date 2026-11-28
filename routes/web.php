<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Staff\MenuController as StaffMenuController;
use App\Http\Controllers\Staff\OrderController as StaffOrderController;
use App\Http\Controllers\Staff\StoreSettingsController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// Home / Storefront
Route::get('/', [StorefrontController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Student routes
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart-items/{cartItem}', [CartController::class, 'update'])->name('cart-items.update');
    Route::delete('/cart-items/{cartItem}', [CartController::class, 'destroy'])->name('cart-items.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [StorefrontController::class, 'orders'])->name('orders.index');
});

// Staff routes
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/orders', [StaffOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [StaffOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/payment', [StaffOrderController::class, 'updatePayment'])->name('orders.update-payment');
    Route::get('/menu', [StaffMenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [StaffMenuController::class, 'store'])->name('menu.store');
    Route::patch('/menu/{product}', [StaffMenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{product}', [StaffMenuController::class, 'destroy'])->name('menu.destroy');
    Route::get('/settings', [StoreSettingsController::class, 'edit'])->name('settings.edit');
    Route::patch('/settings', [StoreSettingsController::class, 'update'])->name('settings.update');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
});
