<?php
// app/Http/Controllers/Auth/GoogleController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        // Jika perlu stateless (mis. masalah session di infra), aktifkan baris ini:
        // $googleUser = Socialite::driver('google')->stateless()->user();
        $googleUser = Socialite::driver('google')->user();

        // Data yang umum tersedia:
        // $googleUser->getId(), ->getEmail(), ->getName(), ->getAvatar()

        // Cari user berdasarkan email (bila ada)
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Buat user baru
            $user = User::create([
                'name'              => $googleUser->getName() ?: (explode('@', $googleUser->getEmail())[0] ?? 'Pengguna'),
                'email'             => $googleUser->getEmail(),
                'password'          => bcrypt(Str::random(32)), // random; user login via Google
                'google_id'         => $googleUser->getId(),
                'email_verified_at' => now(), // email dari Google bisa dianggap terverifikasi
            ]);
        } else {
            // Ikatkan google_id bila belum ada
            if (empty($user->google_id)) {
                $user->google_id = $googleUser->getId();
                // Pastikan email verified
                if (is_null($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }
                $user->save();
            }
        }

        Auth::login($user, remember: true);
        return redirect()->intended(route('dashboard')); // ganti ke route tujuanmu
    }
}
