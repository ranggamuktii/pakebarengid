<?php

namespace App\Models;

use Filament\Panel;
use App\Mail\VerifyEmailCode;
use Illuminate\Support\Facades\Mail;
use App\Models\EmailVerificationCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Notifiable, HasFactory;

    /**
     * Override Filament login: hanya user admin yang bisa login di admin panel.
    <?php

    namespace App\Models;

    use Filament\Panel;
    use App\Mail\VerifyEmailCode;
    use Illuminate\Support\Facades\Mail;
    use App\Models\EmailVerificationCode;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Contracts\Auth\MustVerifyEmail;
    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Foundation\Auth\User as Authenticatable;
    use Illuminate\Notifications\Notifiable;

    class User extends Authenticatable implements MustVerifyEmail
    {
        /** @use HasFactory<\Database\Factories\UserFactory> */
    use Notifiable, HasFactory;

    /**
     * Override Filament login: hanya user admin yang bisa login di admin panel.
     */
    public static function attemptLogin($request)
    {
        $credentials = $request->only('email', 'password');
        $user = static::where('email', $credentials['email'])->first();
        if (! $user || ! ($user->is_admin ?? false)) {
            abort(404);
        }
        if (Hash::check($credentials['password'], $user->password)) {
            auth()->guard('admin')->login($user, $request->boolean('remember'));
            return true;
        }
        return false;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_admin',
    ];
    protected $casts = ['email_verified_at' => 'datetime', 'is_admin' => 'boolean'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? false) || ($this->role ?? null) === 'admin';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin(); // non-admin otomatis ditolak ke panel admin
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification(): void
    {
        if ($this->hasVerifiedEmail()) return;

        $record = EmailVerificationCode::firstOrNew(['user_id' => $this->id]);

        // throttle 60 detik biar nggak spam
        if ($record->last_sent_at && now()->diffInSeconds($record->last_sent_at) < 60) {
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
                // throttle 60 detik biar nggak spam
