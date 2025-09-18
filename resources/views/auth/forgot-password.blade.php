<x-guest-layout>
    <!-- Header -->
    <div class="text-center flex justify-center items-center flex-col">
        <img src="{{ Vite::asset('resources/images/logo/square-logo.webp') }}" alt="logo pakebareng.id" class="w-12">
        <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">
            Lupa Kata Sandi
        </h2>
        <p class="text-patungan-grey font-medium max-w-sm">
            Masukkan alamat email kamu, lalu kami akan kirim tautan untuk mengatur ulang kata sandi.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ route('login') }}"
               class="text-sm font-medium text-patungan-green hover:underline">
               Kembali ke Masuk
            </a>

            <x-primary-button>
                {{ __('Kirim Link Reset') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Footnote (opsional, agar konsisten dengan login) -->
    <div class="text-center mt-6">
        <p class="text-patungan-grey text-sm">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-patungan-green font-medium hover:underline">
                Daftar
            </a>
        </p>
    </div>
</x-guest-layout>
