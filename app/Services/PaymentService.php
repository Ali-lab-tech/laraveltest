<?php

namespace App\Services;

use Omnipay\Omnipay;

class PaymentService
{
    protected $gateway;

    public function __construct()
    {
        // Create Omnipay Stripe gateway instance
        $this->gateway = Omnipay::create('Stripe');
        $this->gateway->initialize([
            'apiKey' => env('OMNIPAY_STRIPE_API_KEY'),
        ]);
    }

    // Create a payment
    public function createPayment($amount, $currency, $token)
    {
        $response = $this->gateway->purchase([
            'amount'        => $amount,   // Amount to be paid (in the smallest unit e.g. cents)
            'currency'      => $currency,
            'token'         => $token,    // The Stripe token (from the front-end)
        ])->send();

        if ($response->isSuccessful()) {
            // Handle successful payment
            return $response->getData();  // Payment data
        } else {
            // Handle failed payment
            return $response->getMessage();  // Error message
        }
    }
}
