<?php

namespace App\Models;

use App\Mail\VerifyEmailCode;
use App\Models\EmailVerificationCode;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasFactory, Notifiable;

    /**
     * Override login untuk admin Filament:
     * hanya user dengan is_admin = true yang boleh login ke guard "admin".
     */
    public static function attemptLogin($request): bool
    {
        $credentials = $request->only('email', 'password');

        $user = static::where('email', $credentials['email'] ?? null)->first();

        // Kalau user tidak ditemukan atau bukan admin, samarkan dengan 404
        if (! $user || ! ($user->is_admin ?? false)) {
            abort(404);
        }

        if (Hash::check($credentials['password'] ?? '', $user->password)) {
            auth()->guard('admin')->login($user, $request->boolean('remember'));

            return true;
        }

        return false;
    }

    /**
     * Kolom yang boleh diisi mass-assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
        'google_id',
        'avatar',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_admin'          => 'boolean',
            'password'          => 'hashed',
        ];
    }

    /**
     * Helper cek admin.
     */
    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? false)
            || ($this->role ?? null) === 'admin';
    }

    /**
     * Filament: boleh akses panel apa?
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Untuk panel dengan id 'admin', hanya admin yang boleh
        if ($panel->getId() === 'admin') {
            return $this->isAdmin();
        }

        // Panel lain (kalau ada) bisa diatur sesuai kebutuhan
        return true;
    }

    /**
     * Kirim verifikasi email via kode 6 digit.
     */
    public function sendEmailVerificationNotification(): void
    {
        if ($this->hasVerifiedEmail()) {
            return;
        }

        $record = EmailVerificationCode::firstOrNew([
            'user_id' => $this->id,
        ]);

        // throttle 60 detik biar nggak spam
        if (
            $record->last_sent_at &&
            now()->diffInSeconds($record->last_sent_at) < 60
        ) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $record->fill([
            'code_hash'    => Hash::make($code),
            'expires_at'   => now()->addMinutes(10),
            'attempts'     => 0,
            'max_attempts' => 5,
            'last_sent_at' => now(),
        ])->save();

        Mail::to($this->email)->send(new VerifyEmailCode($code));
    }
}
