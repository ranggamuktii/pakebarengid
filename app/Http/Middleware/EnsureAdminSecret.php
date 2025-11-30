<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnsureAdminSecret
{
    public function handle(Request $request, Closure $next)
    {
        // Allow the admin panel root to be publicly viewable (non-login) per recent flow change.
        // This lets everyone access `/{FILAMENT_ADMIN_PATH}` (e.g. `/admin-panel`) without token requirement.
        $adminPath = trim((string) env('FILAMENT_ADMIN_PATH', 'admin-panel'), '/');

        if ($request->method() === 'GET' && ($request->is($adminPath) || $request->is($adminPath . '/'))) {
            return $next($request);
        }

        $requiredToken = env('ADMIN_ACCESS_TOKEN');

        if (! $requiredToken) {
            return $next($request);
        }

        // Allow requests that have already been verified or are token routes
        if ($request->session()->get('admin_secret_ok') || $request->routeIs('admin.secret.*')) {
            return $next($request);
        }

        // Support token via query param (legacy behavior)
        if ($request->query('admin_token') === $requiredToken) {
            $request->session()->put('admin_secret_ok', true);

            return redirect()->to($request->url());
        }

        // For AJAX/JSON requests return a JSON payload with a friendly redirect
        if ($request->wantsJson()) {
            Log::warning('Blocked admin access by missing admin token (JSON request).', [
                'url' => $request->fullUrl(),
                'query' => $request->query(),
                'headers' => [
                    'accept' => $request->header('Accept'),
                    'x_requested_with' => $request->header('X-Requested-With'),
                    'authorization' => $request->header('Authorization'),
                    'cookie' => $request->header('Cookie'),
                    'referer' => $request->header('Referer'),
                    'user_agent' => $request->header('User-Agent'),
                ],
            ]);

            $response = response()->json([
                'message' => 'Admin access requires a token.',
                'redirect' => route('admin.secret.show'),
            ], 403);

            if (filter_var(env('ADMIN_DIAG', false), FILTER_VALIDATE_BOOLEAN)) {
                $response->header('X-Admin-Diagnostic', 'missing-admin-token');
            }

            return $response;
        }

        // Store intended URL and redirect to friendly token entry page
        $request->session()->put('admin_intended_url', $request->fullUrl());

        return redirect()->route('admin.secret.show');
    }
}
