<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Order Checkout
Route::get('/orders/checkout', [OrderController::class, 'checkout'])
    ->name('orders.checkout');

// Subscription Checkout
Route::get('/subscriptions/checkout', [SubscriptionController::class, 'checkout'])
    ->name('subscriptions.checkout');
