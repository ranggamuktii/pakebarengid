<x-guest-layout>
    <!-- Header -->
    <div class="text-center flex justify-center items-center flex-col">
        <img src="{{ Vite::asset('resources/images/logo/square-logo.webp') }}" alt="logo pakebareng.id" class="w-12">
        <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">
            Verifikasi Email
        </h2>
        <p class="text-patungan-black font-medium max-w-sm">
            Terima kasih sudah mendaftar. Silakan cek email kamu dan klik tautan verifikasi.
            Belum menerima email? Kirim ulang di bawah.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
    <div class="mt-4 text-center text-sm font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
        Tautan verifikasi baru telah dikirim ke email yang kamu gunakan saat pendaftaran.
    </div>
    @endif

    <!-- Actions -->
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Kirim Ulang Email Verifikasi') }}
            </x-primary-button>
        </form>

        <!-- <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf
            <button
                type="submit"
                class="w-full sm:w-auto text-sm font-medium text-patungan-green hover:underline px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green"
            >
                {{ __('Keluar') }}
            </button>
        </form> -->

        <!-- <a href="{{ route('verification.status', ['status' => 'already']) }}"
            class="mt-4 text-sm font-medium text-patungan-green hover:underline">
            Sudah verifikasi? Klik di sini
        </a> -->
    </div>
</x-guest-layout>