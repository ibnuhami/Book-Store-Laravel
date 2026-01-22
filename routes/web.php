<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderProductController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/',[WelcomeController::class,'index'])->name('homepage');
Route::get('/cart', [CartController::class, 'page_add_to_cart'])->name('page.add_to_cart');
Route::post('/add-to-cart', [CartController::class, 'add_to_cart'])->name('add_to_cart');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/cart/delete/{id}', [CartController::class, 'delete_cart'])->name('cart.remove');
Route::get('/order/invoice/{order}', [OrderProductController::class, 'invoice'])->name('order.invoice');
