{{-- resources/views/profile/partials/settings-content.blade.php --}}

<div class="space-y-8">
    {{-- Enhanced header with better styling --}}
    <div class="bg-gradient-to-r from-patungan-violet to-patungan-violet/80 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center">
                <svg class="w-8 h-8 text-white"  xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="m20.35 8.923l-.366-.204l-.113-.064a2 2 0 0 1-.67-.66c-.018-.027-.034-.056-.066-.112a2 2 0 0 1-.3-1.157l.006-.425c.012-.68.018-1.022-.078-1.328a2 2 0 0 0-.417-.736c-.214-.24-.511-.412-1.106-.754l-.494-.285c-.592-.341-.889-.512-1.204-.577a2 2 0 0 0-.843.007c-.313.07-.606.246-1.191.596l-.003.002l-.354.211c-.056.034-.085.05-.113.066c-.278.155-.588.24-.907.25c-.032.002-.065.002-.13.002l-.13-.001a2 2 0 0 1-.91-.252c-.028-.015-.055-.032-.111-.066l-.357-.214c-.589-.354-.884-.53-1.199-.601a2 2 0 0 0-.846-.006c-.316.066-.612.238-1.205.582l-.003.001l-.488.283l-.005.004c-.588.34-.883.512-1.095.751a2 2 0 0 0-.415.734c-.095.307-.09.649-.078 1.333l.007.424c0 .065.003.097.002.128a2 2 0 0 1-.301 1.027c-.033.056-.048.084-.065.11a2 2 0 0 1-.675.664l-.112.063l-.361.2c-.602.333-.903.5-1.121.738a2 2 0 0 0-.43.73c-.1.307-.1.65-.099 1.338l.002.563c.001.683.003 1.024.104 1.329a2 2 0 0 0 .427.726c.218.236.516.402 1.113.734l.358.199c.061.034.092.05.121.068a2 2 0 0 1 .74.781l.067.12a2 2 0 0 1 .23 1.038l-.007.407c-.012.686-.017 1.03.079 1.337c.085.272.227.523.417.736c.214.24.512.411 1.106.754l.494.285c.593.341.889.512 1.204.577a2 2 0 0 0 .843-.007c.314-.07.607-.246 1.194-.598l.354-.212l.113-.066c.278-.154.588-.24.907-.25l.13-.001h.13c.318.01.63.097.91.252l.092.055l.376.226c.59.354.884.53 1.199.6a2 2 0 0 0 .846.008c.315-.066.613-.239 1.206-.583l.495-.287c.588-.342.883-.513 1.095-.752c.19-.213.33-.463.415-.734c.095-.305.09-.644.078-1.318l-.008-.44v-.127a2 2 0 0 1 .3-1.028l.065-.11a2 2 0 0 1 .675-.664l.11-.061l.002-.001l.361-.2c.602-.334.903-.5 1.122-.738c.194-.21.34-.46.429-.73c.1-.305.1-.647.098-1.327l-.002-.574c-.001-.683-.002-1.025-.103-1.33a2 2 0 0 0-.428-.725c-.217-.236-.515-.402-1.111-.733z"/><path d="M8 12a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/></g></svg>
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
