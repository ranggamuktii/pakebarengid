<?php

namespace App\Http\Controllers\Auth;

use App\Mail\VerifyEmailCode;
use App\Models\EmailVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmailVerificationCodeController extends Controller
{
    // Kirim / kirim ulang kode
    public function send(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }

        // Rate limit manual (60 detik) selain throttle middleware
        $record = EmailVerificationCode::firstOrNew(['user_id' => $user->id]);
        if ($record->last_sent_at && now()->diffInSeconds($record->last_sent_at) < 60) {
            throw ValidationException::withMessages([
                'email' => 'Tunggu sebentar sebelum meminta kode lagi.',
            ]);
        }

        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $record->fill([
            'code_hash'   => Hash::make($code),
            'expires_at'  => now()->addMinutes(10),
            'attempts'    => 0,
            'max_attempts' => 5,
            'last_sent_at' => now(),
        ])->save();

        Mail::to($user->email)->send(new VerifyEmailCode($code));

        return back()->with('status', 'verification-code-sent');
    }

    // Verifikasi kode
    public function verify(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        /** @var EmailVerificationCode|null $record */
        $record = EmailVerificationCode::where('user_id', $user->id)->first();

        if (!$record || $record->expires_at->isPast()) {
            throw ValidationException::withMessages([
                'code' => 'Kode kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        if ($record->attempts >= $record->max_attempts) {
            throw ValidationException::withMessages([
                'code' => 'Terlalu banyak percobaan. Kirim ulang kode.',
            ]);
        }

        $record->increment('attempts');

        if (!Hash::check($validated['code'], $record->code_hash)) {
            throw ValidationException::withMessages([
                'code' => 'Kode salah. Coba lagi.',
            ]);
        }

        // Sukses
        $user->markEmailAsVerified(); // MustVerifyEmail
        $record->delete();

        session()->flash('verification_status', 'success');
        return to_route('verification.status');
    }
}
