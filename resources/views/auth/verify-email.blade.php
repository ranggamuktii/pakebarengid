{{-- resources/views/auth/verify-email-code.blade.php --}}
<x-guest-layout>
    @php
    // Sisa detik cooldown dari server (flash), jika ada
    $resendRemain = (int) (session('resend_remain') ?? 0);
    $resendLocked = $resendRemain > 0;
    @endphp

    {{-- Auto-refresh saat cooldown agar tombol aktif kembali tanpa JS --}}
    @if ($resendLocked)
    <meta http-equiv="refresh" content="{{ max(1, $resendRemain) }}">
    @endif

    {{-- Header --}}
    <div class="text-center flex justify-center items-center flex-col">
        <img src="{{ Vite::asset('resources/images/logo/square-logo.webp') }}" alt="logo pakebareng.id" class="w-12">
        <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">Verifikasi Email</h2>
        <p class="text-patungan-black font-medium max-w-sm">Masukkan kode 6 digit yang kami kirim ke email kamu.</p>
    </div>

    {{-- Flash message --}}
    @if (session('status') === 'verification-code-sent')
    <div class="mt-4 text-center text-sm font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
        Kode verifikasi telah dikirim ke <strong>{{ auth()->user()->email }}</strong>.
    </div>
    @endif
    @if (session('status') === 'not-verified')
    <div class="mt-4 text-center text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
        Email kamu belum terverifikasi.
    </div>
    @endif
    @if (session('status') === 'resend-cooldown')
    <div class="mt-4 text-center text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
        {{ session('resend_message') ?? "Tunggu $resendRemain detik untuk kirim ulang." }}
    </div>
    @endif
    @if (session('status') === 'verification-code-failed')
    <div class="mt-4 text-center text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg px-4 py-3">
        {{ session('resend_message') ?? 'Gagal mengirim email verifikasi. Coba lagi nanti.' }}
    </div>
    @endif

    {{-- FORM OTP (tanpa JS) --}}
    <form method="POST" action="{{ route('verification.code.verify') }}" class="mt-6 max-w-sm mx-auto" novalidate>
        @csrf

        {{-- 6 kotak OTP: name="code[]" → server gabungkan sendiri --}}
        <div class="flex items-center justify-center gap-2 select-none" aria-label="Masukkan kode 6 digit">
            @for ($i = 0; $i < 6; $i++)
                <input
                name="code[]"
                value="{{ old('code.' . $i) }}"
                type="text"
                inputmode="numeric"
                pattern="\d"
                maxlength="1"
                class="w-12 h-14 text-center text-xl font-semibold rounded-xl border border-gray-200
                           focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-violet-400 bg-gray-50"
                aria-label="Digit {{ $i + 1 }}">
                @endfor
        </div>

        <x-input-error :messages="$errors->get('code')" class="mt-3 text-center" />

        <x-primary-button type="submit" class="w-full mt-4 flex items-center justify-center">
            Verifikasi
        </x-primary-button>
    </form>

    {{-- FORM Resend (tanpa JS; tombol dikunci oleh server) --}}
    <form method="POST" action="{{ route('verification.code.send') }}" class="mt-4 text-center">
        @csrf
        <p class="text-sm text-patungan-grey">
            Tidak menerima email?
            <button
                type="submit"
                class="font-medium text-violet-600 hover:underline ml-1 disabled:opacity-60 disabled:pointer-events-none"
                @if($resendLocked) disabled aria-disabled="true" @endif>
                Kirim Ulang
            </button>
            @if($resendLocked)
            <span class="ml-2 text-amber-700">Tunggu {{ $resendRemain }} detik…</span>
            @endif
        </p>
    </form>
</x-guest-layout>