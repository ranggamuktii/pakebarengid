<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        // Session flag: sudah lewat kunci rahasia atau belum
        $sessionKey = 'admin_secret_ok';

        // Kalau sudah pernah lolos di session ini, lanjut saja
        if ($request->session()->get($sessionKey)) {
            return $next($request);
        }

        $paramName = 'k'; // nama query param, misal ?k=xxxx
        $expected  = env('ADMIN_ACCESS_KEY');
        $provided  = $request->query($paramName);

        // Kalau kunci cocok → set flag → redirect ke URL tanpa ?k
        if ($expected && hash_equals((string) $expected, (string) $provided)) {
            $request->session()->put($sessionKey, true);

            // Bersihkan query param supaya URL jadi bersih
            return redirect()->to($request->url());
        }

        // Kalau tidak ada / salah → pura-pura halaman nggak ada
        abort(404);
    }
}
