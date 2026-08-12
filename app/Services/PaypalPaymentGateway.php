<?php

// app/Services/PaypalPaymentGateway.php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;

class PaypalPaymentGateway implements PaymentGatewayInterface
{
    public function charge(float $amount): string
    {
        return "PayPal দিয়ে ৳{$amount} চার্জ করা হয়েছে";
    }

}