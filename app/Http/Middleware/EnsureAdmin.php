<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) return $next($request); // biarkan halaman login admin
        $user = Auth::user();
        if ((bool)($user->is_admin ?? false)) {
            return $next($request);
        }
        return redirect()->route('front.index')->with('toast', [
            'type' => 'warning',
            'title' => 'Akses ditolak',
            'message' => 'Akunmu bukan admin.',
        ]);
    }
}
