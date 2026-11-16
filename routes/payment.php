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

// Payment callback route (publicly accessible: guests paying for live training
// are redirected here by Paystack without a website account).
Route::get('/payment/callback', [PaymentController::class, 'handlePaymentCallback'])
  ->name('payment.callback');

Route::middleware(['auth'])->group(function () {
  // Course payment routes
  Route::get('/courses/{course}/pay', [PaymentController::class, 'initializeCoursePayment'])
    ->name('course.payment.initialize');

  // User payment history
  Route::get('/payments/history', [PaymentController::class, 'paymentHistory'])
    ->name('payments.history');

  // Bank-related routes for transfers
  Route::get('/banks', [PaymentController::class, 'getBanks'])
    ->name('banks.list');

  Route::post('/banks/resolve-account', [PaymentController::class, 'resolveAccount'])
    ->name('banks.resolve-account');
});
