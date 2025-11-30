<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Biarkan semua route auth Filament (login, logout, dll) jalan,
        // karena sudah difilter duluan oleh EnsureAdminSecret.
        if ($request->routeIs('filament.admin.auth.*')) {
            return $next($request);
        }

        // Pakai guard yang dipakai Filament (admin)
        $user = Filament::auth()->user();
        // atau: $user = auth()->guard('admin')->user();

        // Kalau belum login, biarkan middleware Authenticate yang redirect ke login
        if (! $user) {
            return $next($request);
        }

        // Kalau sudah login tapi bukan admin → blok + log + 404
        if (! (bool) ($user->is_admin ?? false)) {
            Log::warning('Non-admin user tried to access Filament admin.', [
                'user_id' => $user->id ?? null,
                'email'   => $user->email ?? null,
                'ip'      => $request->ip(),
                'url'     => $request->fullUrl(),
            ]);

            abort(404);
        }

        // Tambahan security lain (2FA, IP whitelist) bisa ditaruh di sini nanti

        return $next($request);
    }
}
