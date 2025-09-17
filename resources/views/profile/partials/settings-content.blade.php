{{-- resources/views/profile/partials/settings-content.blade.php --}}

<div class="space-y-8">
    {{-- Enhanced header with better styling --}}
    <div class="bg-gradient-to-r from-patungan-violet to-patungan-violet/80 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center">
                <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="12" cy="12" r="3" stroke-width="2"/>
                    <path stroke-width="2" d="m12 1 0 6m0 6 0 6m11-7-6 0m-6 0-6 0m15.5-3.5-4.5 4.5m-6-6-4.5 4.5m15.5 3.5-4.5-4.5m-6 6-4.5-4.5"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold font-Grifter mb-2">Pengaturan Akun</h1>
                <p class="text-white/80 text-lg">Kelola informasi pribadi dan keamanan akun Anda</p>
            </div>
        </div>
    </div>

    <div class="space-y-8">
        {{-- Enhanced profile information section --}}
        <section aria-labelledby="profile-info" class="bg-white rounded-3xl border border-patungan-border shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-patungan-green/5 to-patungan-green/10 px-8 py-6 border-b border-patungan-border">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-patungan-green/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="profile-info" class="text-xl font-bold text-patungan-black font-Grifter">Informasi Profil</h2>
                        <p class="text-patungan-grey text-sm">Perbarui informasi profil dan alamat email Anda</p>
                    </div>
                </div>
            </div>
            <div class="p-8">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        {{-- Enhanced password section --}}
        <section aria-labelledby="password" class="bg-white rounded-3xl border border-patungan-border shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-patungan-yellow/5 to-patungan-yellow/10 px-8 py-6 border-b border-patungan-border">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-patungan-yellow/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-patungan-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="2"/>
                            <circle cx="12" cy="16" r="1" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="password" class="text-xl font-bold text-patungan-black font-Grifter">Ubah Kata Sandi</h2>
                        <p class="text-patungan-grey text-sm">Pastikan akun Anda menggunakan kata sandi yang kuat</p>
                    </div>
                </div>
            </div>
            <div class="p-8">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        {{-- Enhanced danger zone section --}}
        <section aria-labelledby="danger" class="bg-white rounded-3xl border border-patungan-red/20 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-patungan-red/5 to-patungan-red/10 px-8 py-6 border-b border-patungan-red/20">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-patungan-red/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-patungan-red" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 id="danger" class="text-xl font-bold text-patungan-red font-Grifter">Zona Berbahaya</h2>
                        <p class="text-patungan-grey text-sm">Tindakan ini tidak dapat dibatalkan, harap berhati-hati</p>
                    </div>
                </div>
            </div>
            <div class="p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </section>
    </div>
</div>
