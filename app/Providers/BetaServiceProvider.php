<?php
// app/Providers/BetaServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class BetaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Log::info('Beta: register() চললো');

        $this->app->singleton('beta-service', function () {
            return 'Beta Service Instance';
        });
    }

    public function boot(): void
    {
        Log::info('Beta: boot() চললো');
    }
}
