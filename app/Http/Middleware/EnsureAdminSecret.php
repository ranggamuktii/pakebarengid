<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionKey = 'admin_secret_ok';

        // Kalau sudah pernah lolos di session ini, lanjut saja.
        if ($request->session()->get($sessionKey)) {
            return $next($request);
        }

        $paramName = 'k'; // nama query param, misal ?k=xxxx
        $expected  = (string) config('app.admin_access_key'); // ambil dari config
        $provided  = (string) $request->query($paramName);

        // Kalau belum diset ADMIN_ACCESS_KEY di .env, JANGAN kunci apa pun.
        // (biar nggak ke-lock karena salah edit .env)
        if ($expected === '') {
            Log::warning('ADMIN_ACCESS_KEY is empty; admin secret protection is DISABLED.');
            return $next($request);
        }

        // Kalau cocok → simpan di session dan bersihkan query param
        if (hash_equals($expected, $provided)) {
            $request->session()->put($sessionKey, true);

            return redirect()->to($request->url());
        }

        // Kalau salah → log + pura-pura 404
        Log::warning('Admin secret mismatch.', [
            'ip'      => $request->ip(),
            'url'     => $request->fullUrl(),
            'has_key' => $provided !== '',
        ]);

        abort(404);
    }
}
