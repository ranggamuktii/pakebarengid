<?php

namespace App\Http\Controllers\Auth;

use App\Mail\VerifyEmailCode;
use App\Models\EmailVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class EmailVerificationCodeController extends Controller
{
    /**
     * Kirim / kirim ulang kode verifikasi (tetap di halaman verify-email)
     */
    public function send(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            // Session habis → ke login untuk full-page; untuk AJAX balas 401
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        // Jika sudah verified, arahkan ke status (ini normal)
        if ($user->hasVerifiedEmail()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Already verified'], 200);
            }
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }

        // Ambil/siapkan record
        /** @var EmailVerificationCode $record */
        $record = EmailVerificationCode::firstOrNew(['user_id' => $user->id]);

        // Manual cooldown 60 detik selain throttle middleware
        if ($record->last_sent_at && now()->diffInSeconds($record->last_sent_at) < 60) {
            $msg = 'Tunggu sebentar sebelum meminta kode lagi.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $msg], 429);
            }
            // flash status khusus agar gampang dibaca di Blade
            return back()->with('status', 'resend-cooldown')->with('resend_message', $msg);
        }

        // Generate kode baru & reset attempts
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $record->fill([
            'code_hash'     => Hash::make($code),
            'expires_at'    => now()->addMinutes(10),
            'attempts'      => 0,   // reset attempt
            'max_attempts'  => 5,
            'last_sent_at'  => now(),
        ]);
        $record->save();

        // Kirim email
        try {
            Mail::to($user->email)->send(new VerifyEmailCode($code));
        } catch (\Throwable $e) {
            $msg = 'Gagal mengirim email verifikasi. Coba lagi nanti.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $msg], 500);
            }
            return back()->with('status', 'verification-code-failed')->with('resend_message', $msg);
        }

        // Sukses → kembali ke halaman ini dengan flash
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => 'Verification code sent'], 200);
        }

        return back()->with('status', 'verification-code-sent');
    }

    /**
     * Verifikasi kode yang dimasukkan user
     */
    public function verify(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            // aman: balas error yang ramah
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        if ($user->hasVerifiedEmail()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Already verified'], 200);
            }
            return redirect()->route('verification.status');
        }

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.digits'   => 'Kode harus 6 digit.',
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

        // Cek kode — attempts hanya naik kalau SALAH
        if (!Hash::check($validated['code'], $record->code_hash)) {
            $record->increment('attempts');
            throw ValidationException::withMessages([
                'code' => 'Kode salah. Coba lagi.',
            ]);
        }

        // Sukses → verifikasi email & hapus record
        $user->markEmailAsVerified();
        $record->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => 'Verified'], 200);
        }

        session()->flash('verification_status', 'success');
        return to_route('verification.status');
    }
}
