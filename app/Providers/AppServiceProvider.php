<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Models\ProductSubscription;
use Illuminate\Support\ServiceProvider;
use App\Observers\ProductSubscriptionObserver;
use Illuminate\Support\Facades\View;
use App\Models\Coupon;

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
        View::composer('navbar', function ($view) {
            $promoCoupon = Coupon::where('is_active', true)
                // Cek Tanggal Mulai (jika ada)
                ->where(function ($q) {
                    $q->whereNull('start_at')->orWhere('start_at', '<=', now());
                })
                // Cek Tanggal Berakhir (jika ada)
                ->where(function ($q) {
                    $q->whereNull('end_at')->orWhere('end_at', '>=', now());
                })
                // Cek Kuota (jika ada batas max_uses)
                ->where(function ($q) {
                    $q->whereNull('max_uses')->orWhereColumn('usage_count', '<', 'max_uses');
                })
                ->latest() // Ambil yang paling baru dibuat
                ->first();

            $view->with('promoCoupon', $promoCoupon);
        });
        ProductSubscription::observe(ProductSubscriptionObserver::class);

        if ($this->app->environment('production') && !$this->app->runningInConsole()) {
            URL::forceScheme('https');
        }
    }
}
