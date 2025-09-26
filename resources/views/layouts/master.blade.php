<!DOCTYPE html>
<html class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  @stack('before-styles')

  {{-- muat CSS + JS via Vite (Tailwind v4) --}}
  {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

  @stack('after-styles')
  <!-- <link rel="stylesheet" href="{{asset('css/app.css') }}" /> -->
  @vite(['resources/css/app.css'])
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
   <link rel="icon" href="{{ asset('assets/images/logos/square-logo.webp') }}">
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet" />
  <title>Pakebareng | Platform akun premium murah</title>
  <style>
        /* Mengubah warna kursor animasi ketik */
        .typed-cursor {
            color: #22c55e; /* Kode warna hijau (sesuaikan jika perlu) */
            font-weight: 200;
        }
    </style>
</head>

<body class="bg-patungan-bg-grey">
  @yield('content')
  <x-toast />
  @stack('after-scripts')
</body>

</html>