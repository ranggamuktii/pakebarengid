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
    <title>500 - Terjadi Kesalahan Server | Pakebareng</title>
</head>

<body class="font-['Plus_Jakarta_Sans'] bg-gradient-to-br from-red-50 via-white to-red-50 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-2xl w-full text-center">
        <!-- Logo -->
        <div class="mb-6 flex justify-center">
            <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-10 w-auto">
        </div>

        <!-- Error Code -->
        <div class="mb-4">
            <h1 class="text-[100px] md:text-[140px] font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-rose-600 leading-none">
                500
            </h1>
        </div>

        <!-- Error Message -->
        <div class="mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-slate-800 mb-2">
                Terjadi Kesalahan Server
            </h2>
            <p class="text-slate-600 text-base">
                Maaf, terjadi kesalahan pada server kami. Tim kami telah diberitahu dan sedang bekerja untuk memperbaikinya.
            </p>
        </div>

        <!-- Illustration -->
        <div class="mb-6 flex justify-center">
            <svg class="w-40 h-40 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-full hover:shadow-lg hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Kembali ke Beranda
            </a>
            <button onclick="location.reload()" class="inline-flex items-center justify-center px-8 py-3 bg-white border-2 border-slate-200 text-slate-700 font-semibold rounded-full hover:border-slate-300 hover:shadow-md transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Ulang Halaman
            </button>
        </div>

        <!-- Additional Help -->
        <div class="mt-8 text-sm text-slate-500">
            <p>Jika masalah terus berlanjut, silakan
                <a href="{{ url('/') }}" class="text-green-600 hover:text-green-700 font-medium underline">
                    hubungi customer service kami
                </a>
            </p>
        </div>

        <!-- Error ID (optional, for debugging) -->
        @if(config('app.debug'))
        <div class="mt-8 p-4 bg-slate-100 rounded-lg text-left">
            <p class="text-xs text-slate-500 font-mono">
                Error ID: {{ uniqid() }} | Time: {{ now()->format('Y-m-d H:i:s') }}
            </p>
        </div>
        @endif
    </div>
</body>

</html>