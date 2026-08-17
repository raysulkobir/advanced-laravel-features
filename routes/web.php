<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});


Route::post('/payment/charge', [PaymentController::class, 'charge']);
Route::get('/payment/test', [PaymentController::class, 'testCharge']);