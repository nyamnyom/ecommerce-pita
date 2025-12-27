<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;

Route::group([], function () {

    // Homepage
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Shop & category
    Route::get('/shop', [ProductController::class, 'index'])->name('shop');
    Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category');
    Route::get('/search', [ProductController::class, 'search'])->name('search');

    // Product detail
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

});
