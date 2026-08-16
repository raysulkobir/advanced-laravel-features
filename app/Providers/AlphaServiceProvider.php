<?php
// app/Providers/AlphaServiceProvider.php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;


class AlphaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Log::info('Alpha: register() চললো');

        $this->app->singleton('alpha-service', function () {
            return 'Alpha Service Instance';
        });
    }

    public function boot(): void
    {
        Log::info('Alpha: boot() চললো');

        // এখানে Beta service ব্যবহার করা নিরাপদ, কারণ সব register() ততক্ষণে শেষ
        $beta = $this->app->make('beta-service');
        Log::info('Alpha boot() থেকে Beta পেলাম: ' . $beta);
    }
}
