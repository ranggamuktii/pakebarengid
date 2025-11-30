<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RestrictAdminByIp
{
    public function handle(Request $request, Closure $next)
    {
        // Allow all requests under the admin panel path to bypass IP restriction per owner's request.
        // This makes `/{$FILAMENT_ADMIN_PATH}` and its subpaths publicly reachable (login still enforced).
        $adminPath = trim((string) env('FILAMENT_ADMIN_PATH', 'admin-panel'), '/');

        if ($request->is($adminPath) || $request->is($adminPath . '/*') || $request->is($adminPath . '/')) {
            return $next($request);
        }

        $ips = trim(env('ADMIN_ALLOWED_IPS', ''));

        if ($ips === '') {
            return $next($request);
        }

        $allowedIps = array_map('trim', explode(',', $ips));

        // Determine client IP, prefer X-Forwarded-For when behind a proxy
        $xForwardedFor = $request->header('X-Forwarded-For');
        if ($xForwardedFor) {
            $forwardedIps = array_map('trim', explode(',', $xForwardedFor));
            // take the first IP in the list (original client IP)
            $clientIp = $forwardedIps[0] ?? $request->ip();
        } else {
            $clientIp = $request->ip();
        }

        // Allow localhost during local development to avoid blocking dev environment
        if (app()->environment('local') && in_array($clientIp, ['127.0.0.1', '::1'], true)) {
            return $next($request);
        }

        if (! in_array($clientIp, $allowedIps, true)) {
            Log::warning('Blocked admin access by IP restriction.', [
                'ip' => $clientIp,
                'x_forwarded_for' => $xForwardedFor,
                'allowed' => $allowedIps,
                'url' => $request->fullUrl(),
                'headers' => [
                    'accept' => $request->header('Accept'),
                    'x_requested_with' => $request->header('X-Requested-With'),
                    'authorization' => $request->header('Authorization'),
                    'cookie' => $request->header('Cookie'),
                    'referer' => $request->header('Referer'),
                    'user_agent' => $request->header('User-Agent'),
                ],
            ]);

            // If diagnostics are enabled (set ADMIN_DIAG=true in env), return a safe diagnostic header
            if (filter_var(env('ADMIN_DIAG', false), FILTER_VALIDATE_BOOLEAN)) {
                return response('Forbidden', 403)
                    ->header('X-Admin-Diagnostic', 'ip-restricted');
            }

            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
