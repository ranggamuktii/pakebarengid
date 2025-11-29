<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnsureAdminSecret
{
    public function handle(Request $request, Closure $next)
    {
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
            ]);

            return response()->json([
                'message' => 'Admin access requires a token.',
                'redirect' => route('admin.secret.show'),
            ], 403);
        }

        // Store intended URL and redirect to friendly token entry page
        $request->session()->put('admin_intended_url', $request->fullUrl());

        return redirect()->route('admin.secret.show');
    }
}
