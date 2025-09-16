<x-guest-layout>
    <!-- Removed duplicate wrapper div since guest layout already handles centering -->
    <div class="w-full space-y-6">
        <!-- Header -->
        <div class="text-center">
            <h2 class="text-2xl sm:text-3xl font-bold text-patungan-black font-Grifter">
                Selamat Datang
            </h2>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="block text-sm font-medium text-patungan-black mb-2" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <x-text-input 
                        id="email" 
                        class="block w-full pl-10 pr-3 py-3 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="Masukkan email Anda" 
                    />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-patungan-red text-sm flex items-center">
                    <!-- Added error icon -->
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </x-input-error>
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="block text-sm font-medium text-patungan-black mb-2" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <x-text-input 
                        id="password" 
                        class="block w-full pl-10 pr-3 py-3 border border-patungan-border rounded-xl focus:ring-2 focus:ring-patungan-green focus:border-patungan-green transition-all duration-200 bg-white text-patungan-black placeholder-patungan-grey text-sm sm:text-base"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password"
                        placeholder="Masukkan password Anda" 
                    />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-patungan-red text-sm flex items-center">
                    <!-- Added error icon -->
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </x-input-error>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-2 sm:space-y-0">
                <label for="remember_me" class="flex items-center">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        class="h-4 w-4 text-patungan-green focus:ring-patungan-green border-patungan-border rounded transition-colors duration-200" 
                        name="remember"
                    >
                    <span class="ml-2 text-sm text-patungan-grey">{{ __('Ingat saya') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-patungan-green hover:text-patungan-orange transition-colors duration-200 font-medium underline decoration-2 underline-offset-2" href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>

            <!-- Submit Buttons -->
            <div class="space-y-3">
                <!-- Enhanced primary button with better mobile responsiveness -->
                <x-primary-button class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm sm:text-base font-medium text-white bg-patungan-green hover:bg-patungan-orange focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    {{ __('Masuk') }}
                </x-primary-button>

                <!-- Enhanced register button with better styling -->
                <a href="{{ route('register') }}" class="w-full flex justify-center items-center py-3 px-4 border-2 border-patungan-green rounded-xl shadow-sm text-sm sm:text-base font-medium text-patungan-green bg-white hover:bg-patungan-bg-grey focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-patungan-green transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    {{ __('Daftar Akun Baru') }}
                </a>
            </div>
        </form>

        <!-- Enhanced footer with better mobile spacing -->
        <div class="text-center pt-4">
            <p class="text-xs text-patungan-grey leading-relaxed">
                Dengan masuk, Anda menyetujui 
                <a href="#" class="text-patungan-green hover:text-patungan-orange transition-colors duration-200 underline decoration-1 underline-offset-2">Syarat & Ketentuan</a> 
                dan 
                <a href="#" class="text-patungan-green hover:text-patungan-orange transition-colors duration-200 underline decoration-1 underline-offset-2">Kebijakan Privasi</a>
            </p>
        </div>
    </div>
</x-guest-layout>
