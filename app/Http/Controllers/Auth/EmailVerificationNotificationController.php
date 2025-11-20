<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return to_route('login');
        }

        if ($user->hasVerifiedEmail()) {
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }

        // Kirim KODE (reuse logic di controller OTP)
        return app(EmailVerificationCodeController::class)->send($request);
        // Catatan: method send() kamu sudah meng-handle flash & redirect (verification-code-sent / cooldown / failed)
    }
}
