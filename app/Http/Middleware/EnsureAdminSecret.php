<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdminSecret
{
    public function handle(Request $request, Closure $next)
    {
        $requiredToken = env('ADMIN_ACCESS_TOKEN');

        if (! $requiredToken) {
            return $next($request);
        }

        if ($request->session()->get('admin_secret_ok')) {
            return $next($request);
        }

        if ($request->query('admin_token') === $requiredToken) {
            $request->session()->put('admin_secret_ok', true);

            return redirect()->to($request->url());
        }

        abort(403);
    }
}
