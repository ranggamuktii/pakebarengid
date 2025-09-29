<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Model & Policy
use App\Models\ProductSubscription;
use App\Policies\ProductSubscriptionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        ProductSubscription::class => ProductSubscriptionPolicy::class,
        // Tambahkan mapping policy lain di sini...
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Daftarkan semua policy di atas
        $this->registerPolicies();

        /**
         * (Opsional) Superuser override:
         * Izinkan admin melewati semua gate/policy.
         * Kembalikan true untuk allow, null agar lanjut ke policy normal.
         */
        Gate::before(function ($user, string $ability) {
            return (method_exists($user, 'isAdmin') && $user->isAdmin()) ? true : null;
        });
    }
}
