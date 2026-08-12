<?php

// app/Services/StripePaymentGateway.php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function charge(float $amount): string
    {
        return "Stripe দিয়ে ৳{$amount} চার্জ করা হয়েছে";
    }
}