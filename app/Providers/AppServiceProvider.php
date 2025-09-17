<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use App\Models\ProductSubscription;
use Illuminate\Support\ServiceProvider;
use App\Observers\ProductSubscriptionObserver;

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
        ProductSubscription::observe(ProductSubscriptionObserver::class);

        if ($this->app->environment('production')) {
            Vite::useBuildDirectory('build');
        }

        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
