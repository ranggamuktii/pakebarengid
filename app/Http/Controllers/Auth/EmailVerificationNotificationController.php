<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }

        $request->user()->sendEmailVerificationNotification(); // <- sekarang kirim KODE
        return back()->with('status', 'verification-code-sent');
    }
}
