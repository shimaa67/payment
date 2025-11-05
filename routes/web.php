<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [PaymentController::class, 'showPaymentForm']);
Route::post('/pay', [PaymentController::class, 'processPayment'])->name('pay');
Route::post('/paypal/js-handler', [PaymentController::class, 'handlePayPalJS'])->name('paypal.js-handler');
Route::get('/payments', [PaymentController::class, 'showPayments'])->name('payments.list');
