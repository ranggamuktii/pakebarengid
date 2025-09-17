<!doctype html>
<html class="scroll-smooth">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @stack('before-styles')

    {{-- muat CSS + JS via Vite (Tailwind v4) --}}
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    

    @stack('after-styles')
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
{{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  </head>
  <body class="bg-patungan-bg-grey">
    @yield('content')

    @stack('after-scripts')
  </body>
</html>
