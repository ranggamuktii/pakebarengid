{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <div class="min-h-[70vh] w-full flex items-center justify-center px-2">
        <div class="w-full max-w-md">


            @php
            $alertMsg = session('alert') ?? request('alert');
            @endphp
            @if($alertMsg)
            <div class="mb-4 p-3 rounded-xl bg-yellow-100 border border-yellow-300 text-yellow-800 text-sm text-center">
                {{ $alertMsg }}
            </div>
            @endif

            {{-- Header (brand tetap) --}}
            <div class="text-center mb-6">
                <img
                    src="{{ asset('assets/images/logos/square-logo.webp') }}"
                    alt="Logo {{ config('app.name') }}"
                    class="mx-auto mb-3 h-12 w-12">
                <h1 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">Masuk ke {{ config('app.name') }}</h1>
                <p class="mt-1 text-patungan-grey">Login untuk melanjutkan aktivitasmu di {{ config('app.name') }}.</p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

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
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="emailkamu@domain.com"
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
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="block w-full pl-10 pr-12 py-2 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" />
                        {{-- Toggle password (ikon kanan) --}}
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

                {{-- Remember + Forgot --}}
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox"
                            class="h-4 w-4 text-patungan-green focus:ring-patungan-green border-patungan-border rounded transition-colors duration-200">
                        <span class="ml-2 text-sm text-patungan-grey">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-patungan-green hover:text-patungan-orange font-medium">
                        Lupa Password?
                    </a>
                    @endif
                </div>

                {{-- Tombol Masuk --}}
                <x-primary-button
                    class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm sm:text-base font-medium text-white bg-patungan-green hover:bg-patungan-orange focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200">
                    {{ __('Masuk') }}
                </x-primary-button>

                <!-- {{-- Pembatas "atau" --}}
                <div class="flex items-center">
                    <div class="flex-1 h-px bg-patungan-border"></div>
                    <span class="px-3 text-xs text-patungan-grey uppercase tracking-wider">atau</span>
                    <div class="flex-1 h-px bg-patungan-border"></div>
                </div> -->

                {{-- Google --}}
                <a href="{{ url('/auth/google/redirect') }}"
                    class="w-full inline-flex justify-center items-center py-3 px-4 rounded-xl border border-patungan-border bg-white hover:bg-gray-50 text-sm sm:text-base font-medium text-patungan-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200">
                    <img src="{{ asset('assets/images/icons/google.svg') }}" alt="" class="w-5 h-5 mr-2" aria-hidden="true">
                    Masuk dengan Google
                </a>

                {{-- Register --}}
                <p class="text-center text-sm text-patungan-grey">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-patungan-green hover:text-patungan-orange font-semibold">
                        Daftar Sekarang
                    </a>
                </p>
            </form>
        </div>
    </div>

    {{-- Toggle password (tanpa ubah warna) --}}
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