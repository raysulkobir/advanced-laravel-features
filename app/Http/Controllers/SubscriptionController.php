<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGatewayInterface;

class SubscriptionController extends Controller
{
    protected $paymentGateway;

    public function __construct(PaymentGatewayInterface $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function checkout()
    {
        $result = $this->paymentGateway->charge(500);
        return response($result);
        // Output: "Stripe দিয়ে ৳500 চার্জ করা হয়েছে"
    }
}