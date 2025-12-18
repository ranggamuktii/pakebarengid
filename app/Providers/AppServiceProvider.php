<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Models\ProductSubscription;
use Illuminate\Support\ServiceProvider;
use App\Observers\ProductSubscriptionObserver;
use App\Observers\CouponObserver;
use Illuminate\Support\Facades\View;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Model;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // No container bindings required for payment services; use MidtransService directly.
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        // Override store_mode from DB if available, but ignore errors if settings table doesn't exist
        try {
            require_once app_path('Support/setting.php');
            $dbStoreMode = setting('store_mode');
            if ($dbStoreMode) {
                config(['app.store_mode' => $dbStoreMode]);
            }
        } catch (\Throwable $e) {
            // Ignore errors (e.g., during migration when table doesn't exist)
        }

        Model::preventLazyLoading(! $this->app->isProduction());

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

        // Register observers
        ProductSubscription::observe(ProductSubscriptionObserver::class);
        Coupon::observe(CouponObserver::class);

        if ($this->app->environment('production') && !$this->app->runningInConsole()) {
            URL::forceScheme('https');
        }
    }
}
