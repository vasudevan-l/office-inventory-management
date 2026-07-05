<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Models\Cabin;
use App\Observers\CabinObserver;
use Illuminate\Support\ServiceProvider;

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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        Cabin::observe(CabinObserver::class);
    }
    
}
