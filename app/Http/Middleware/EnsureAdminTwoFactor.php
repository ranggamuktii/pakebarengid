<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdminTwoFactor
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        if (! (bool) ($user->is_admin ?? false)) {
            return $next($request);
        }

        if ($request->session()->get('admin_2fa_verified') === true) {
            return $next($request);
        }

        return redirect()->route('admin.2fa.show');
    }
}
