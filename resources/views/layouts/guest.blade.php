<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Pakebareng | Platform akun premium murah</title>
        <link rel="icon" href="{{ asset('assets/images/logos/square-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <!-- Updated body with brand colors -->
    <body class="font-sans text-patungan-black antialiased "  style="background: url('{{ asset('assets/images/backgrounds/background-image.jpg') }}') center / cover no-repeat fixed, #F6F7F9;">
        <div class="min-h-screen flex flex-col  justify-center items-center md:py-12">

            <!-- Enhanced card design with brand colors -->
            <div class="w-[90%] sm:max-w-md px-8 py-8 bg-white/70 shadow-xl border border-patungan-border overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
