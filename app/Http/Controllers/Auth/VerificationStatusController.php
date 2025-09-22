<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class VerificationStatusController extends Controller
{
    public function show(Request $request)
    {
        $status = $request->session()->pull('verification_status', null);

        if ($status === null) {
            if (Auth::check()) {
                if ($request->user()->hasVerifiedEmail()) {
                    $status = 'already';
                } else {
                    return to_route('verification.notice')->with('status', 'not-verified');
                }
            } else {
                return to_route('login');
            }
        }

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return view('auth.verification-status', compact('status'));
    }
}
