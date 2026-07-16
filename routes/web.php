<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'catalog'])->name('shop');
Route::get('/products/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/coupon', [CartController::class, 'coupon'])->middleware('throttle:10,1')->name('cart.coupon');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/orders/{order:public_token}/invoice', [CheckoutController::class, 'invoice'])->name('orders.invoice');
Route::get('/payments/stripe/success', [CheckoutController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('/payments/stripe/cancel/{order}', [CheckoutController::class, 'stripeCancel'])->name('stripe.cancel');
Route::post('/payments/stripe/webhook', [CheckoutController::class, 'stripeWebhook'])->name('stripe.webhook');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::patch('orders/{order:id}', [DashboardController::class, 'updateOrder'])->name('orders.update');
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:id}', [OrderController::class, 'show'])->name('orders.show');
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('coupons', CouponController::class)->except('show');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
