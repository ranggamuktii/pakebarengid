<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use App\Filament\Pages\Notifications;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\OrdersPerMonthChart;
use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\CustomersPerMonthChart;
use App\Filament\Widgets\ProductSubscriptionStats;
use App\Models\Product;
use Filament\View\PanelsRenderHook;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Set session cookie khusus admin agar session admin dan client tidak tercampur
        config(['session.cookie' => env('ADMIN_SESSION_COOKIE', 'pakebareng_admin_session')]);

        return $panel
            ->default()
            ->id('admin')
            ->path(env('FILAMENT_ADMIN_PATH', 'admin-panel'))
            ->login()
            ->authGuard('admin')
            ->colors([
                'primary' => [
                    50 => '#D9F9D5',
                    100 => '#D9F9D5',
                    200 => '#AEF3AF',
                    300 => '#7EDC88',
                    400 => '#57BA6B',
                    500 => '#298c47', // Ini adalah warna utama
                    600 => '#1D7842',
                    700 => '#14643C',
                    800 => '#0D5135',
                    900 => '#074331',
                    950 => '#074331',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                Notifications::class
            ])
            ->widgets([
                DashboardStats::class,
                // CustomersPerMonthChart::class,
                // OrdersPerMonthChart::class,
                LatestOrders::class,
                // ProductSubscriptionStats::class,
                // AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\EnsureAdmin::class,
                // Temporarily disable 2FA redirect for debugging/dev convenience.
                // Re-enable by restoring this line:
                // \App\Http\Middleware\EnsureAdminTwoFactor::class,
                // Temporarily disable IP restriction and admin-token checks for local debugging.
                // Re-enable by restoring these lines:
                // \App\Http\Middleware\RestrictAdminByIp::class,
                // \App\Http\Middleware\EnsureAdminSecret::class,
            ]);
    }
}
