<?php

namespace Vendor\SlugToolkit;

use Illuminate\Support\ServiceProvider;

class SlugToolkitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // config merge — user নিজে publish না করলেও ডিফল্ট ভ্যালু পাবে
        $this->mergeConfigFrom(__DIR__.'/../config/slug-toolkit.php', 'slug-toolkit');

        // container-এ bind করা
        $this->app->singleton(SlugGenerator::class, function ($app) {
            $separator = $app['config']['slug-toolkit']['separator'];
            return new SlugGenerator($separator);
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/slug-toolkit.php' => config_path('slug-toolkit.php'),
            ], 'slug-toolkit-config');
        }
    }
}
