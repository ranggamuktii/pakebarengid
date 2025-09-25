<?php

namespace App\Http\Controllers\Auth;

use App\Mail\VerifyEmailCode;
use App\Models\EmailVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class EmailVerificationCodeController extends Controller
{
    /**
     * Kirim / kirim ulang kode verifikasi (tetap di halaman verify-email)
     */
    public function send(Request $request)
    {
        Log::info('RESEND HIT', ['uid' => $request->user()?->id]);
        $user = $request->user();
        if (!$user) {
            Log::warning('RESEND UNAUTH');
            // Session habis → ke login untuk full-page; untuk AJAX balas 401
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        // Jika sudah verified, arahkan ke status (ini normal)
        if ($user->hasVerifiedEmail()) {
            Log::info('RESEND ALREADY VERIFIED', [
                'uid' => $user->id,
                'verified_at' => $user->email_verified_at?->toDateTimeString(),
            ]);
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Already verified'], 200);
            }
            session()->flash('verification_status', 'already');
            return to_route('verification.status');
        }

        // Ambil/siapkan record
        /** @var EmailVerificationCode $record */
        $record = EmailVerificationCode::firstOrNew(['user_id' => $user->id]);
        $COOLDOWN = 60;
        // Manual cooldown 60 detik selain throttle middleware
        if ($record->last_sent_at && $record->last_sent_at->gt(now()->subSeconds($COOLDOWN))) {
            // sisa detik server-side (pastikan non-negatif)
            $remain = max(0, $COOLDOWN - $record->last_sent_at->diffInRealSeconds(now()));

            Log::info('RESEND COOLDOWN', [
                'uid'         => $user->id,
                'last_sent_at' => $record->last_sent_at?->toDateTimeString(),
                'remain'      => $remain,
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Cooldown', 'remain' => $remain], 429);
            }

            return back()
                ->with('status', 'resend-cooldown')
                ->with('resend_message', "Tunggu {$remain} detik untuk kirim ulang.");
        }

        // Generate kode baru & reset attempts
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Log::debug('RESEND CODE GENERATED', ['uid' => $user->id, 'len' => strlen($code)]);

        $record->fill([
            'code_hash'     => Hash::make($code),
            'expires_at'    => now()->addMinutes(10),
            'attempts'      => 0,   // reset attempt
            'max_attempts'  => 5,
            'last_sent_at'  => now(),
        ]);
        $record->save();
        Log::debug('RESEND RECORD SAVED', [
            'uid' => $user->id,
            'expires_at' => $record->expires_at?->toDateTimeString(),
            'last_sent_at' => $record->last_sent_at?->toDateTimeString(),
        ]);

        // Kirim email
        try {
            Mail::to($user->email)->send(new VerifyEmailCode($code));
            Log::info('RESEND MAIL SENT', ['to' => $user->email]);
        } catch (\Throwable $e) {
            Log::error('MAIL SEND FAILED', [
                'err' => $e->getMessage(),
                'class' => get_class($e),
            ]);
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
            // Aman untuk AJAX maupun full-page
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        // Jika sudah verified, langsung ke status "already"
        if ($user->hasVerifiedEmail()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Already verified',
                    'redirect' => route('verification.status', ['result' => 'already']),
                ], 200);
            }
            return redirect()->route('verification.status', ['result' => 'already']);
        }

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.digits'   => 'Kode harus 6 digit.',
        ]);

        /** @var \App\Models\EmailVerificationCode|null $record */
        $record = \App\Models\EmailVerificationCode::where('user_id', $user->id)->first();

        if (!$record || $record->expires_at->isPast()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'code' => 'Kode kedaluwarsa. Silakan kirim ulang.',
            ]);
        }

        if ($record->attempts >= $record->max_attempts) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'code' => 'Terlalu banyak percobaan. Kirim ulang kode.',
            ]);
        }

        // Cek kode — attempts hanya naik kalau SALAH
        if (!\Illuminate\Support\Facades\Hash::check($validated['code'], $record->code_hash)) {
            $record->increment('attempts');
            throw \Illuminate\Validation\ValidationException::withMessages([
                'code' => 'Kode salah. Coba lagi.',
            ]);
        }

        // Sukses → verifikasi email & hapus record
        $user->markEmailAsVerified();
        $record->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message'  => 'Verified',
                'redirect' => route('verification.status', ['result' => 'success']),
            ], 200);
        }

        // Redirect ke halaman status dengan query result=success
        return redirect()->route('verification.status', ['result' => 'success']);
    }
}
