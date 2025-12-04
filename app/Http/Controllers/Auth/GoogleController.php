<?php
// app/Http/Controllers/Auth/GoogleController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Google OAuth Controller
 * 
 * PENTING: Semua user HARUS login via Google OAuth.
 * - Tidak ada registrasi manual
 * - Tidak ada login dengan email/password
 * - Semua user otomatis verified (email_verified_at terisi saat signup)
 */
class GoogleController extends Controller
{
    public function redirect()
    {
        // Request scope tambahan untuk mendapatkan foto profil dan info penting
        return Socialite::driver('google')
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            \Illuminate\Support\Facades\Log::info('Google OAuth - User data received', [
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
            ]);

            // Cari user berdasarkan email (bila ada)
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Buat user baru dengan data lengkap dari Google
                $user = User::create([
                    'name'              => $googleUser->getName() ?: (explode('@', $googleUser->getEmail())[0] ?? 'Pengguna'),
                    'email'             => $googleUser->getEmail(),
                    'password'          => bcrypt(Str::random(32)), // random password; user login via Google
                    'google_id'         => $googleUser->getId(),
                    'avatar'            => $googleUser->getAvatar(), // Simpan URL foto profil
                    'email_verified_at' => now(), // Email dari Google sudah terverifikasi
                ]);

                \Illuminate\Support\Facades\Log::info('Google OAuth - New user created', ['user_id' => $user->id]);
            } else {
                \Illuminate\Support\Facades\Log::info('Google OAuth - Existing user found', ['user_id' => $user->id]);
                // Update data yang ada jika user sudah terdaftar
                $updateData = [];

                // Ikatkan google_id bila belum ada
                if (empty($user->google_id)) {
                    $updateData['google_id'] = $googleUser->getId();
                }

                // Update avatar jika belum ada atau berbeda
                if (empty($user->avatar) || $user->avatar !== $googleUser->getAvatar()) {
                    $updateData['avatar'] = $googleUser->getAvatar();
                }

                // PENTING: Pastikan email verified - SELALU set jika belum ada
                if (is_null($user->email_verified_at)) {
                    $updateData['email_verified_at'] = now();
                }

                // Update nama jika belum ada
                if (empty($user->name) && $googleUser->getName()) {
                    $updateData['name'] = $googleUser->getName();
                }

                // Simpan perubahan jika ada
                if (!empty($updateData)) {
                    $user->update($updateData);
                    // Refresh model untuk memastikan data ter-update
                    $user->refresh();
                }
            }

            // DOUBLE CHECK: Pastikan email_verified_at terisi (safety net)
            if (is_null($user->email_verified_at)) {
                $user->email_verified_at = now();
                $user->save();
            }

            // Login user dengan remember token
            Auth::login($user, true);

            \Illuminate\Support\Facades\Log::info('Google OAuth - User logged in', [
                'user_id' => $user->id,
                'session_id' => request()->session()->getId(),
                'auth_check' => Auth::check(),
            ]);

            // Regenerate session untuk security
            request()->session()->regenerate();

            \Illuminate\Support\Facades\Log::info('Google OAuth - Session regenerated', [
                'new_session_id' => request()->session()->getId(),
                'auth_check_after' => Auth::check(),
            ]);

            // Redirect ke halaman utama dengan pesan sukses
            return redirect()->route('front.index')
                ->with('success', 'Berhasil login dengan Google! Selamat datang, ' . $user->name);
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Illuminate\Support\Facades\Log::error('Google OAuth Error: ' . $e->getMessage());

            return redirect()->route('front.index')
                ->with('error', 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi.');
        }
    }
}
