<!DOCTYPE html>
<html class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" href="{{ asset('assets/images/logos/square-logo.webp') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <title>419 - Sesi Telah Berakhir | Pakebareng</title>
</head>

<body class="font-['Plus_Jakarta_Sans'] bg-gradient-to-br from-amber-50 via-white to-amber-50 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-2xl w-full text-center">
        <!-- Logo -->
        <div class="mb-6 flex justify-center">
            <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-10 w-auto">
        </div>

        <!-- Error Code -->
        <div class="mb-4">
            <h1 class="text-[100px] md:text-[140px] font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-orange-600 leading-none">
                419
            </h1>
        </div>

        <!-- Error Message -->
        <div class="mb-5">
            <h2 class="text-xl md:text-2xl font-bold text-slate-800 mb-2">
                Sesi Telah Berakhir
            </h2>
            <p class="text-slate-600 text-base">
                Maaf, sesi Anda telah berakhir karena tidak ada aktivitas dalam waktu yang lama. Silakan muat ulang halaman untuk melanjutkan.
            </p>
        </div>

        <!-- Illustration -->
        <div class="mb-5 flex justify-center">
            <svg class="w-40 h-40 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <!-- Information Box -->
        <div class="mb-5 bg-amber-50 border border-amber-200 rounded-2xl p-5 text-left">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="flex-1">
                    <h3 class="font-semibold text-amber-900 mb-1">Kenapa sesi saya berakhir?</h3>
                    <p class="text-amber-800 text-sm">
                        Sesi berakhir untuk melindungi keamanan akun Anda. Ini terjadi ketika Anda tidak melakukan aktivitas dalam waktu tertentu atau token CSRF telah kedaluwarsa.
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="location.reload()" class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-full hover:shadow-lg hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Ulang Halaman
            </button>
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-8 py-3 bg-white border-2 border-slate-200 text-slate-700 font-semibold rounded-full hover:border-slate-300 hover:shadow-md transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Additional Tips -->
        <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-5 text-left">
            <h3 class="font-semibold text-slate-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                Tips untuk mencegah sesi berakhir:
            </h3>
            <ul class="space-y-2 text-sm text-slate-600">
                <li class="flex items-start gap-2">
                    <span class="text-green-600 mt-0.5">•</span>
                    <span>Tetap aktif saat menggunakan aplikasi</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-green-600 mt-0.5">•</span>
                    <span>Jangan biarkan halaman terbuka terlalu lama tanpa aktivitas</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-green-600 mt-0.5">•</span>
                    <span>Simpan pekerjaan Anda secara berkala</span>
                </li>
            </ul>
        </div>
    </div>
</body>

</html>