<?php

namespace App\Providers;

use App\Contracts\PaymentGatewayInterface;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubscriptionController;
use App\Services\PaypalPaymentGateway;
use App\Services\StripePaymentGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Simple Binding
        // $this->app->bind(PaymentGatewayInterface::class, PaypalPaymentGateway::class);

        // Contextual Binding
        $this->app->when(OrderController::class)
            ->needs(PaymentGatewayInterface::class)
            ->give(StripePaymentGateway::class);


        $this->app->when(SubscriptionController::class)
            ->needs(PaymentGatewayInterface::class)
            ->give(PaypalPaymentGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
