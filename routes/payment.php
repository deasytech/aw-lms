<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
|
| These routes handle payment processing using the Paystack service
|
*/

Route::middleware(['auth'])->group(function () {
  // Course payment routes
  Route::get('/courses/{course}/pay', [PaymentController::class, 'initializeCoursePayment'])
    ->name('course.payment.initialize');

  // Payment callback route (publicly accessible for Paystack callbacks)
  Route::get('/payment/callback', [PaymentController::class, 'handlePaymentCallback'])
    ->name('payment.callback');

  // User payment history
  Route::get('/payments/history', [PaymentController::class, 'paymentHistory'])
    ->name('payments.history');

  // Bank-related routes for transfers
  Route::get('/banks', [PaymentController::class, 'getBanks'])
    ->name('banks.list');

  Route::post('/banks/resolve-account', [PaymentController::class, 'resolveAccount'])
    ->name('banks.resolve-account');
});
