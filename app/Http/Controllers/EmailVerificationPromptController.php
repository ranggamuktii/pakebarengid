<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }
        return view('auth.verify-email');
    }
}
