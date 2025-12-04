<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class VerificationStatusController extends Controller
{
    public function show(Request $request)
    {
        // 1) Utamakan query ?result=..., 2) fallback ke flash session lama 'verification_status'
        $status = $request->query('result');
        if (!$status) {
            $status = $request->session()->pull('verification_status', null);
        }

        // Jika tidak ada penanda status eksplisit:
        if (!$status) {
            if (\Illuminate\Support\Facades\Auth::check()) {
                if ($request->user()->hasVerifiedEmail()) {
                    $status = 'already';
                } else {
                    // Belum verifikasi & tidak ada status → arahkan kembali ke halaman input kode
                    return to_route('verification.notice')->with('status', 'not-verified');
                }
            } else {
                // Tidak login & tidak ada status → ke login
                return to_route('front.index');
            }
        }

        // Keluar dari sesi agar halaman status netral lalu lanjut ke login (sesuai view yang auto-redirect)
        if (\Illuminate\Support\Facades\Auth::check()) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.verification-status', ['status' => $status]);
    }
}
