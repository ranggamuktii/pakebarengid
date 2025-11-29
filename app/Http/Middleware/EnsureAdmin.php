<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login, biarkan akses untuk halaman login admin
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Jika user sudah login tetapi bukan admin, langsung block dengan 404
        if (! (bool) ($user->is_admin ?? false)) {
            Log::warning('Non-admin user tried to access Filament admin.', [
                'user_id' => $user->id ?? null,
                'email' => $user->email ?? null,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            // Untuk keamanan, langsung abort 404 tanpa pesan/redirect
            abort(404);
        }

        // Jika admin dan belum lolos 2FA, biarkan middleware 2FA yang handle (jangan blokir di sini)
        if (! $request->session()->get('admin_2fa_verified')) {
            return $next($request);
        }

        return $next($request);
    }
}
