<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;


Route::get('/', function () {
    return view('welcome');
});

// Route to set timezone from frontend
Route::post('/set-timezone', function (\Illuminate\Http\Request $request) {
    $timezone = $request->input('timezone');
    if ($timezone) {
        session(['user_timezone' => $timezone]);
        return response()->json(['success' => true, 'timezone' => $timezone]);
    }
    return response()->json(['success' => false], 400);
})->name('set.timezone');


Route::get('payment', [PaymentController::class, 'createPaymentForm'])->name('payment.form');
Route::post('payment', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::get('payment/error', [PaymentController::class, 'paymentError'])->name('payment.error');
