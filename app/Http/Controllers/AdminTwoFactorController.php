<?php

namespace App\Http\Controllers;

use App\Models\EmailVerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Carbon\Carbon;

class AdminTwoFactorController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (! Auth::check() || ! (bool) (Auth::user()->is_admin ?? false)) {
            return redirect()->route('login');
        }

        return view('admin.verify-2fa');
    }

    public function send(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! (bool) ($user->is_admin ?? false)) {
            return redirect()->route('login');
        }

        $code = random_int(100000, 999999);

        $record = EmailVerificationCode::updateOrCreate(
            ['user_id' => $user->id],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => Carbon::now()->addMinutes(10),
                'attempts' => 0,
                'max_attempts' => 5,
                'last_sent_at' => Carbon::now(),
            ]
        );

        Mail::raw("Kode verifikasi admin kamu adalah: {$code}", function ($message) use ($user) {
            $message->to($user->email)->subject('Kode Verifikasi Admin Pakebareng');
        });

        return back()->with('status', 'Kode verifikasi telah dikirim ke email kamu.');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = Auth::user();

        if (! $user || ! (bool) ($user->is_admin ?? false)) {
            return redirect()->route('login');
        }

        $record = EmailVerificationCode::where('user_id', $user->id)->first();

        if (! $record || $record->expires_at->isPast()) {
            return back()->withErrors(['code' => 'Kode sudah kadaluarsa. Silakan minta kode baru.']);
        }

        if ($record->attempts >= $record->max_attempts) {
            return back()->withErrors(['code' => 'Terlalu banyak percobaan salah. Silakan minta kode baru.']);
        }

        $record->increment('attempts');

        if (! Hash::check($request->input('code'), $record->code_hash)) {
            return back()->withErrors(['code' => 'Kode tidak sesuai.'])->withInput();
        }

        $request->session()->put('admin_2fa_verified', true);

        return redirect()->intended(route('filament.admin.pages.dashboard'));
    }
}
