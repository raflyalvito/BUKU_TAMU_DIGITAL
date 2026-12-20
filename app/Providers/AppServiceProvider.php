<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Railway terminates TLS at its proxy, while PHP receives the internal
        // request over HTTP. Force generated asset and application URLs to keep
        // using HTTPS for public production requests.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
