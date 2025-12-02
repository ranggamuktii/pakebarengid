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
    <title>419 - Halaman Kedaluwarsa | Pakebareng</title>

    <head>
        ...
        <style>
            html,
            body {
                height: 100%;
            }
        </style>
    </head>

</head>

<body
    class="font-['Plus_Jakarta_Sans'] bg-gradient-to-br from-emerald-50 via-white to-emerald-100 min-h-[100dvh] flex items-center justify-center px-3 sm:px-4 py-8 sm:py-12 relative overflow-hidden">

    <!-- Soft background glow -->
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-80 w-full h-full">
        <div class="absolute -top-32 -left-20 w-72 h-72 rounded-full bg-amber-300/20 blur-3xl"></div>
        <div class="absolute bottom-[-120px] right-[-80px] w-80 h-80 rounded-full bg-yellow-400/15 blur-3xl"></div>
    </div>

    <div
        class="card-419 max-w-2xl w-full text-center space-y-6 sm:space-y-8 rounded-2xl sm:rounded-3xl backdrop-blur-xl px-4 sm:px-6 py-8 sm:py-10 md:px-10 md:py-12">

        <!-- Error Code -->
        <div class="mb-1 sm:mb-2">
            <h1
                class="error-code text-[70px] sm:text-[90px] md:text-[130px] font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-600 leading-none inline-block select-none">
                419
            </h1>
        </div>

        <!-- Error Message -->
        <div class="space-y-2 sm:space-y-3 interactive-section max-w-xl mx-auto px-2 sm:px-0">
            <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-slate-800">
                Sesi kamu sudah kedaluwarsa
            </h2>
            <p class="text-slate-600 text-sm sm:text-base md:text-[15px] leading-relaxed">
                Maaf, sesi kamu sudah habis karena terlalu lama tidak ada aktivitas.
                Silakan muat ulang halaman atau kembali ke beranda untuk melanjutkan.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center pt-2">
            <a href="{{ url('/') }}"
                class="btn-primary inline-flex items-center justify-center px-6 sm:px-8 py-2.5 sm:py-3 bg-gradient-to-r from-amber-500 to-yellow-600 text-white text-sm sm:text-base font-semibold rounded-full shadow-sm cursor-pointer">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 icon-motion" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Kembali ke Beranda
            </a>

            <button onclick="window.location.reload()"
                class="btn-secondary inline-flex items-center justify-center px-6 sm:px-8 py-2.5 sm:py-3 bg-white border-2 border-slate-200 text-slate-700 text-sm sm:text-base font-semibold rounded-full cursor-pointer">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 icon-motion" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Ulang
            </button>
        </div>

        <!-- Additional Help -->
        <div class="pt-3 sm:pt-4 text-xs sm:text-sm text-slate-500 interactive-section px-2 sm:px-0">
            <p>Butuh bantuan?
                <a href="{{ url('/') }}" class="interactive-link text-amber-600 font-medium">
                    Hubungi customer service kami
                </a>
            </p>
        </div>
    </div>

    <!-- Motion & Interactions (body-only, pakai design tokens) -->
    <style>
        .card-419 {
            transition:
                transform var(--duration-normal) var(--ease-spring-bouncy),
                box-shadow var(--duration-normal) var(--ease-out-quad),
                background-color var(--duration-fast) var(--ease-out-quad),
                border-color var(--duration-fast) var(--ease-out-quad);
        }

        .card-419:hover {
            transform: translateY(calc(var(--spacing-xs) * -0.8));
            box-shadow: var(--shadow-elevation-floating);
            border-color: rgba(245, 158, 11, 0.18);
        }

        /* Error code: animasi masuk + interaksi hover */
        .error-code {
            cursor: pointer;
            animation:
                error-code-pop var(--duration-slow) var(--ease-spring-bouncy),
                error-code-breathe 4s ease-in-out 0.7s infinite alternate;
            transform-origin: center;
            transition: transform 480ms ease-in, filter 360ms ease-in, letter-spacing 360ms ease-in;
        }

        .error-code:hover {
            transform: translateY(-4px) scale(1.085);
            filter: drop-shadow(0 22px 34px rgba(245, 158, 11, 0.38));
            letter-spacing: 0.09em;
        }

        @keyframes error-code-pop {
            0% {
                transform: translateY(var(--spacing-md)) scale(0.9);
                opacity: var(--opacity-transparent);
            }

            60% {
                transform: translateY(calc(var(--spacing-xs) * -0.8)) scale(1.08);
                opacity: var(--opacity-opaque);
            }

            100% {
                transform: translateY(0) scale(1);
                opacity: var(--opacity-opaque);
            }
        }

        /* subtle breathing / floating effect */
        @keyframes error-code-breathe {
            0% {
                transform: translateY(0) scale(1);
            }

            100% {
                transform: translateY(calc(var(--spacing-3xs) * -1)) scale(1.015);
            }
        }

        /* Section hover: sedikit mengangkat teks ketika di-hover */
        .interactive-section {
            transition:
                transform var(--duration-fast) var(--ease-out-quad),
                opacity var(--duration-fast) var(--ease-out-quad),
                filter var(--duration-fast) var(--ease-out-quad);
        }

        .interactive-section:hover {
            transform: translateY(calc(var(--spacing-3xs) * -1));
            opacity: 0.96;
            filter: drop-shadow(0 8px 18px rgba(217, 119, 6, 0.08));
        }

        /* Base transition */
        .btn-primary,
        .btn-secondary {
            transition:
                transform 220ms ease-in,
                box-shadow 230ms ease-out,
                border-color 200ms ease-out,
                background 200ms ease-out,
                color 200ms;
            transform-origin: center;
        }

        /* Hover scale + rotate subtle + motion icon */
        .btn-primary:hover {
            transform: scale(1.055) rotate(-0.7deg) translateY(-3px);
            transition: transform 350ms ease-in, box-shadow 350ms ease-in;
        }

        .btn-secondary:hover {
            transform: scale(1.055) rotate(0.7deg) translateY(-3px);
            transition: transform 350ms ease-in, box-shadow 350ms ease-in;
        }

        /* Active click responsif */
        .btn-primary:active,
        .btn-secondary:active {
            transform: scale(0.97) rotate(0) translateY(0);
            box-shadow: none;
        }

        /* Hover animasi icon ikut goyang dikit (micro-interaction) */
        .icon-motion {
            transition: transform 450ms cubic-bezier(0.32, 0.72, 0, 1);
        }

        .btn-primary:hover .icon-motion {
            transform: translateX(3px) scale(1.08);
        }

        .btn-secondary:hover .icon-motion {
            transform: translateX(-3px) scale(1.08);
        }

        .btn-primary:hover .icon-motion,
        .btn-secondary:hover .icon-motion {
            transform: translateX(2px) scale(1.07);
        }

        /* Optional (kalau mau tambah interaksi fokus keyboard) */
        .btn-primary:focus-visible,
        .btn-secondary:focus-visible {
            outline: 0;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.35);
        }

        /* Link interaktif dengan underline animasi */
        .interactive-link {
            position: relative;
            text-decoration: none;
            transition: color var(--duration-fast) var(--ease-out-quad);
        }

        .interactive-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -0.15em;
            width: 0;
            height: 1px;
            background: currentColor;
            transition: width var(--duration-fast) var(--ease-spring-stiff);
        }

        .interactive-link:hover {
            color: var(--link-text-hover);
        }

        .interactive-link:hover::after {
            width: 100%;
        }
    </style>
</body>

</html>