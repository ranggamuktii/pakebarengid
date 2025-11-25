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
    <title>403 - Akses Ditolak | Pakebareng</title>
</head>

<body class="font-['Plus_Jakarta_Sans'] bg-gradient-to-br from-orange-50 via-white to-orange-50 min-h-screen flex items-center justify-center px-4 py-12">
    <div class="max-w-2xl w-full text-center">
        <!-- Logo -->
        <div class="mb-8 flex justify-center">
            <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-10 w-auto">
        </div>

        <!-- Error Code -->
        <div class="mb-6">
            <h1 class="text-[100px] md:text-[140px] font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-600 leading-none">
                403
            </h1>
        </div>

        <!-- Error Message -->
        <div class="mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-slate-800 mb-2">
                Akses Ditolak
            </h2>
            <p class="text-slate-600 text-base">
                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.
            </p>
        </div>

        <!-- Illustration -->
        <div class="mb-6 flex justify-center">
            <svg class="w-40 h-40 text-orange-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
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
            <button onclick="window.history.back()" class="inline-flex items-center justify-center px-8 py-3 bg-white border-2 border-slate-200 text-slate-700 font-semibold rounded-full hover:border-slate-300 hover:shadow-md transition-all duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </button>
        </div>

        <!-- Additional Help -->
        <div class="mt-8 text-sm text-slate-500">
            <p>Butuh bantuan?
                <a href="{{ url('/') }}" class="text-green-600 hover:text-green-700 font-medium underline">
                    Hubungi customer service kami
                </a>
            </p>
        </div>
    </div>
</body>

</html>