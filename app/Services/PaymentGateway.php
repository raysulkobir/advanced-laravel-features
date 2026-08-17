<?php
// 1. Service class
namespace App\Services;

class PaymentGateway
{
    public function charge($amount)
    {
        return "Charged: $amount";
    }

    public function test(){
        return "this is a text function()";
    }
}
