<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    // Display the payment form
    public function createPaymentForm()
    {
        return view('payment.form');
    }

    // Handle payment process
    public function processPayment(Request $request)
    {
        $amount = $request->input('amount');
        $currency = $request->input('currency');
        $token = $request->input('stripeToken');  // Stripe token from front end

        $paymentResponse = $this->paymentService->createPayment($amount, $currency, $token);

        if (is_array($paymentResponse)) {
            return redirect()->route('payment.form')->with('paymentData', $paymentResponse);
        } else {
            return redirect()->route('payment.error')->with('error', $paymentResponse);
        }
    }

    // Payment success
    public function paymentSuccess()
    {
        return view('payment.success');
    }

    // Payment error
    public function paymentError()
    {
        return view('payment.error');
    }
}
