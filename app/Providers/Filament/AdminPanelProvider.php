<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Notifications;
use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\LatestOrders;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // Session cookie khusus admin agar session-nya terpisah
        config(['session.cookie' => env('ADMIN_SESSION_COOKIE', 'pakebareng_admin_session')]);

        // Pastikan guard "admin" ada (fallback runtime)
        $guards    = config('auth.guards') ?? [];
        $providers = config('auth.providers') ?? [];

        if (! is_array($guards) || ! array_key_exists('admin', $guards)) {
            Log::warning('Auth guard "admin" missing in config; adding runtime fallback guard and provider. Please add a persistent "admin" guard to config/auth.php and clear config cache.');

            if (! is_array($providers) || ! array_key_exists('users', $providers)) {
                config(['auth.providers.users' => [
                    'driver' => 'eloquent',
                    'model'  => \App\Models\User::class,
                ]]);
            }

            config(['auth.guards.admin' => [
                'driver'   => 'session',
                'provider' => 'users',
            ]]);
        }

        $adminGuard = 'admin';

        return $panel
            ->default()
            ->id('admin')

            // ⬇️ Panel hanya hidup di subdomain admin.pakebareng.id
            ->domain(env('FILAMENT_ADMIN_DOMAIN', 'admin.pakebareng.id'))

            // ⬇️ Pakai root path "/" di subdomain
            ->path(env('FILAMENT_ADMIN_PATH', '/'))

            ->login()
            ->authGuard($adminGuard)
            ->colors([
                'primary' => [
                    50  => '#D9F9D5',
                    100 => '#D9F9D5',
                    200 => '#AEF3AF',
                    300 => '#7EDC88',
                    400 => '#57BA6B',
                    500 => '#298c47',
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
                Notifications::class,
            ])
            ->widgets([
                DashboardStats::class,
                LatestOrders::class,
            ])
            // Middleware umum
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
                \App\Http\Middleware\EnsureAdminSecret::class, // ⬅️ kunci rahasia → 404 kalau salah
            ])
            // Middleware auth khusus panel
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\EnsureAdmin::class, // ⬅️ cek admin → 404 kalau bukan admin
            ]);
    }
}
