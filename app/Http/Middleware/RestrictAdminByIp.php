<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RestrictAdminByIp
{
    public function handle(Request $request, Closure $next)
    {
        $ips = trim(env('ADMIN_ALLOWED_IPS', ''));

        if ($ips === '') {
            return $next($request);
        }

        $allowedIps = array_map('trim', explode(',', $ips));

        if (! in_array($request->ip(), $allowedIps, true)) {
            Log::warning('Blocked admin access by IP restriction.', [
                'ip' => $request->ip(),
                'allowed' => $allowedIps,
                'url' => $request->fullUrl(),
            ]);

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
