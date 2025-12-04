<x-guest-layout>
    <div class="min-h-[70vh] w-full flex items-center justify-center px-2">
        <div class="w-full max-w-md">

            {{-- Header --}}
            <div class="text-center mb-6">
                <img src="{{ asset('assets/images/logos/square-logo.webp') }}" alt="logo {{ config('app.name') }}" class="mx-auto mb-3 h-12 w-12">
                <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">Buat Akun</h2>
                <p class="mt-1 text-patungan-grey">Daftar sekarang untuk mulai menggunakan {{ config('app.name') }}.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="block text-sm font-medium text-patungan-black mb-2" />
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 14a4 4 0 10-8 0m8 0v1a3 3 0 01-3 3H11a3 3 0 01-3-3v-1m8-6a4 4 0 11-8 0 4 4 0 018 0" />
                            </svg>
                        </div>
                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap Anda"
                            class="block w-full pl-10 pr-12 py-2 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-patungan-red text-sm" />
                </div>

                {{-- Email --}}
                <div>
                    <x-input-label for="email" :value="__('Email')" class="block text-sm font-medium text-patungan-black mb-2" />
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <x-text-input
                            id="email"
                            name="email"
                            type="email"
                            :value="old('email')"
                            required
                            autocomplete="username"
                            placeholder="Masukkan email Anda"
                            class="block w-full pl-10 pr-12 py-2 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-patungan-red text-sm" />
                </div>

                {{-- Password --}}
                <div>
                    <x-input-label for="password" :value="__('Password')" class="block text-sm font-medium text-patungan-black mb-2" />
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <x-text-input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Buat password"
                            class="block w-full pl-10 pr-12 py-2 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" />
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-patungan-grey hover:text-patungan-black"
                            data-toggle="password" data-target="#password"
                            aria-label="Tampilkan password" aria-pressed="false">
                            {{-- eye --}}
                            <svg class="h-5 w-5 icon-eye hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <g stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6">
                                    <path d="M15 12a3 3 0 1 1-6 0a3 3 0 0 1 6 0" />
                                    <path d="M2 12c1.6-4.097 5.336-7 10-7s8.4 2.903 10 7c-1.6 4.097-5.336 7-10 7s-8.4-2.903-10-7" />
                                </g>
                            </svg>

                            {{-- eye-off --}}
                            <svg class="h-5 w-5 icon-eye-off " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                                    <path d="M5.45 16.92a10.8 10.8 0 0 1-2.55-3.71a1.85 1.85 0 0 1 0-1.46A10.6 10.6 0 0 1 6.62 7.1A9 9 0 0 1 12 5.48a8.8 8.8 0 0 1 4 .85m2.56 1.72a10.85 10.85 0 0 1 2.54 3.7a1.85 1.85 0 0 1 0 1.46a10.6 10.6 0 0 1-3.72 4.65A9 9 0 0 1 12 19.48a8.8 8.8 0 0 1-4-.85" />
                                    <path d="M8.71 13.65a3.3 3.3 0 0 1-.21-1.17a3.5 3.5 0 0 1 3.5-3.5c.4-.002.796.07 1.17.21m2.12 2.12c.14.374.212.77.21 1.17a3.5 3.5 0 0 1-3.5 3.5a3.3 3.3 0 0 1-1.17-.21M3 20L19 4" />
                                </g>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-patungan-red text-sm" />
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="block text-sm font-medium text-patungan-black mb-2" />
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 0 0-8 0v4h8z" />
                            </svg>
                        </div>
                        <x-text-input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="block w-full pl-10 pr-12 py-2 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" />
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-patungan-grey hover:text-patungan-black"
                            data-toggle="password" data-target="#password_confirmation"
                            aria-label="Tampilkan password konfirmasi" aria-pressed="false">
                            {{-- eye --}}
                            <svg class="h-5 w-5 icon-eye hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <g stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6">
                                    <path d="M15 12a3 3 0 1 1-6 0a3 3 0 0 1 6 0" />
                                    <path d="M2 12c1.6-4.097 5.336-7 10-7s8.4 2.903 10 7c-1.6 4.097-5.336 7-10 7s-8.4-2.903-10-7" />
                                </g>
                            </svg>

                            {{-- eye-off --}}
                            <svg class="h-5 w-5 icon-eye-off " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                                    <path d="M5.45 16.92a10.8 10.8 0 0 1-2.55-3.71a1.85 1.85 0 0 1 0-1.46A10.6 10.6 0 0 1 6.62 7.1A9 9 0 0 1 12 5.48a8.8 8.8 0 0 1 4 .85m2.56 1.72a10.85 10.85 0 0 1 2.54 3.7a1.85 1.85 0 0 1 0 1.46a10.6 10.6 0 0 1-3.72 4.65A9 9 0 0 1 12 19.48a8.8 8.8 0 0 1-4-.85" />
                                    <path d="M8.71 13.65a3.3 3.3 0 0 1-.21-1.17a3.5 3.5 0 0 1 3.5-3.5c.4-.002.796.07 1.17.21m2.12 2.12c.14.374.212.77.21 1.17a3.5 3.5 0 0 1-3.5 3.5a3.3 3.3 0 0 1-1.17-.21M3 20L19 4" />
                                </g>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-patungan-red text-sm" />
                </div>

                {{-- Tombol Daftar --}}
                <button
                    type="submit"
                    class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm sm:text-base font-medium text-white bg-patungan-green hover:bg-patungan-orange focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200">
                    {{ __('Daftar') }}
                </button>

                {{-- Google (tanpa divider) --}}
                <a href="{{ url('/auth/google/redirect') }}"
                    class="w-full inline-flex justify-center items-center py-3 px-4 rounded-xl border border-patungan-border bg-white hover:bg-gray-50 text-sm sm:text-base font-medium text-patungan-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200">
                    <img src="{{ asset('assets/images/icons/google.svg') }}" alt="" class="w-5 h-5 mr-2" aria-hidden="true">
                    Daftar dengan Google
                </a>

                {{-- Pindah ke Login di BAWAH --}}
                <p class="text-center text-sm text-patungan-grey">
                    Sudah memiliki akun?
                    <a href="{{ route('front.index') }}" class="text-patungan-green hover:text-patungan-orange font-semibold">Kembali ke Beranda</a>
                </p>
            </form>
        </div>
    </div>

    {{-- Toggle password --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-toggle="password"]').forEach((btn) => {
                const input = document.querySelector(btn.getAttribute('data-target'));
                const eye = btn.querySelector('.icon-eye-off');
                const eyeOff = btn.querySelector('.icon-eye');
                if (!input || !eye || !eyeOff) return;

                btn.addEventListener('click', () => {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', String(show));
                    eye.classList.toggle('hidden', show);
                    eyeOff.classList.toggle('hidden', !show);
                });
            });
        });
    </script>
</x-guest-layout>