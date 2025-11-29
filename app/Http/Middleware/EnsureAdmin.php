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
        if (!Auth::check()) return $next($request); // biarkan halaman login admin

        // Jika belum lolos 2FA, biarkan middleware 2FA yang handle (jangan blokir di sini)
        if (!$request->session()->get('admin_2fa_verified')) {
            return $next($request);
        }

        $user = Auth::user();

        if ((bool)($user->is_admin ?? false)) {
            return $next($request);
        }

        Log::warning('Non-admin user tried to access Filament admin.', [
            'user_id' => $user->id ?? null,
            'email' => $user->email ?? null,
            'ip' => $request->ip(),
            'url' => $request->fullUrl(),
        ]);

        return redirect()->route('front.index')->with('toast', [
            'type' => 'warning',
            'title' => 'Akses ditolak',
            'message' => 'Akunmu bukan admin.',
        ]);
    }
}
