<x-guest-layout>
    <div id="verification-status" data-seconds="5" class="text-center flex flex-col items-center">
        <meta http-equiv="refresh" content="5;url={{ route('front.index') }}">

        <img src="{{ asset('assets/images/logos/square-logo.webp') }}" alt="logo pakebareng.id" class="w-12">

        <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">Status Verifikasi</h2>

        @php
        $messages = [
        'success' => 'Email kamu berhasil diverifikasi.',
        'already' => 'Email kamu sudah diverifikasi.',
        'failed' => 'Tautan verifikasi tidak valid atau kedaluwarsa.',
        'unknown' => 'Status verifikasi tidak diketahui.',
        ];
        $msg = $messages[$status] ?? $messages['unknown'];
        @endphp

        <p class="text-patungan-black font-medium max-w-sm mt-2">{{ $msg }}</p>

        {{-- Countdown + loading --}}
        <div class="mt-3 w-full max-w-sm">
            <p class="text-patungan-grey">
                Mengarahkan ke halaman masuk dalam
                <span id="countdown" aria-live="polite">5</span> detik...
            </p>

            {{-- Progress bar --}}
            <div class="w-full h-2 bg-gray-200 rounded-full mt-2 overflow-hidden" aria-hidden="true">
                <div id="progressbar" class="h-2 bg-patungan-green transition-[width] duration-1000 ease-linear" style="width:0%"></div>
            </div>

            {{-- Spinner kecil di bawah progress --}}
            <div class="mt-3 inline-flex items-center gap-2 text-patungan-grey">
                <svg id="spinner" class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                </svg>
                <span id="loadingText" class="text-sm">Memproses...</span>
            </div>
        </div>

        <a id="loginLink" href="{{ route('front.index') }}"
            class="mt-5 text-sm font-medium text-white bg-patungan-green/80 px-4 py-2 rounded-lg pointer-events-none opacity-60"
            aria-disabled="true">
            Pergi ke Login sekarang
        </a>
    </div>
</x-guest-layout>