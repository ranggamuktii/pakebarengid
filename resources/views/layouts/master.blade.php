<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  {{-- SEO Meta Tags --}}
  <title>{{ $pageTitle ?? 'Pakebareng - Platform Akun Premium Murah | Netflix, Spotify, YouTube Premium' }}</title>
  <meta name="description" content="{{ $pageDescription ?? 'Pakebareng adalah platform langganan akun premium murah seperti Netflix, Spotify, YouTube Premium, Disney+, dan banyak lagi. Hemat hingga 70% dengan sistem patungan aman dan terpercaya.' }}" />
  <meta name="keywords" content="{{ implode(', ', config('search-keywords.seo_keywords', ['akun premium murah', 'netflix murah', 'spotify premium murah', 'youtube premium murah', 'disney plus murah', 'patungan netflix', 'patungan spotify', 'jual akun netflix', 'beli spotify murah', 'akun sharing legal'])) }}" />
  <meta name="author" content="Pakebareng" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  <link rel="canonical" href="{{ url()->current() }}" />

  {{-- Google Search Console Verification (Replace with your verification code) --}}
  {{-- <meta name="google-site-verification" content="YOUR_VERIFICATION_CODE_HERE" /> --}}

  {{-- Google Analytics 4 (Replace with your measurement ID) --}}
  {{-- Uncomment and add your GA4 ID: G-XXXXXXXXXX --}}
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-1TQ9GQEEYZ"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-1TQ9GQEEYZ');
  </script>

  {{-- Open Graph Meta Tags --}}
  <meta property="og:locale" content="id_ID" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="{{ $pageTitle ?? 'Pakebareng - Platform Akun Premium Murah' }}" />
  <meta property="og:description" content="{{ $pageDescription ?? 'Platform langganan akun premium murah seperti Netflix, Spotify, YouTube Premium. Hemat hingga 70% dengan sistem patungan aman.' }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:site_name" content="Pakebareng" />
  <meta property="og:image" content="{{ asset('assets/images/logos/square-logo.webp') }}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Pakebareng - Platform Akun Premium Murah" />

  {{-- Twitter Card Meta Tags --}}
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $pageTitle ?? 'Pakebareng - Platform Akun Premium Murah' }}" />
  <meta name="twitter:description" content="{{ $pageDescription ?? 'Platform langganan akun premium murah seperti Netflix, Spotify, YouTube Premium. Hemat hingga 70%.' }}" />
  <meta name="twitter:image" content="{{ asset('assets/images/logos/square-logo.webp') }}" />
  <meta name="twitter:site" content="@pakebareng" />

  {{-- Favicon - Multiple formats for better compatibility --}}
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}" />
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}" />
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}" />
  <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}" />
  <link rel="manifest" href="{{ asset('site.webmanifest') }}" />
  <meta name="theme-color" content="#22c55e" />

  {{-- Mobile Optimization --}}
  <meta name="mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="apple-mobile-web-app-title" content="Pakebareng" />

  {{-- Performance Optimization --}}
  <link rel="dns-prefetch" href="https://fonts.googleapis.com" />
  <link rel="dns-prefetch" href="https://fonts.gstatic.com" />
  <link rel="dns-prefetch" href="https://www.googletagmanager.com" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  @stack('before-styles')

  {{-- Vite Assets --}}
  @vite(['resources/css/app.css'])

  {{-- Google Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

  {{-- Structured Data (JSON-LD) --}}
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Pakebareng",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('assets/images/logos/square-logo.webp') }}",
      "description": "Platform langganan akun premium murah seperti Netflix, Spotify, YouTube Premium dengan sistem patungan aman dan terpercaya.",
      "address": {
        "@type": "PostalAddress",
        "addressCountry": "ID"
      },
      "sameAs": [
        "https://www.instagram.com/pakebareng",
        "https://www.facebook.com/pakebareng",
        "https://twitter.com/pakebareng"
      ]
    }
  </script>

  {{-- WebSite Schema for Enhanced Search --}}
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Pakebareng",
      "url": "{{ url('/') }}",
      "potentialAction": {
        "@type": "SearchAction",
        "target": {
          "@type": "EntryPoint",
          "urlTemplate": "{{ url('/products') }}?search={search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
    }
  </script>

  @stack('after-styles')
  <style>
    /* Mengubah warna kursor animasi ketik */
    .typed-cursor {
      color: #22c55e;
      /* Kode warna hijau (sesuaikan jika perlu) */
      font-weight: 200;
    }
  </style>

  @if (Request::is('/'))
  <style>
    /* Keep styles compatible with both old `.fake-order` and new `.activity-feed` names */
    .fake-order,
    .activity-feed {
      position: relative;
      background: #ffffff;
      padding: 12px 20px;
      border-radius: 18px;
      width: 340px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: 0 6px 18px rgba(41, 140, 71, 0.18);
      font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
      opacity: 0;
      transform: translateY(15px) scale(0.97);
      transition: all 0.35s cubic-bezier(.21, 1, .33, 1);
    }

    .fake-order.show,
    .activity-feed.show {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    .fake-order.hide,
    .activity-feed.hide {
      opacity: 0;
      transform: translateY(15px) scale(0.97);
    }

    .fake-order-avatar,
    .activity-feed-avatar {
      width: 42px;
      height: 42px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 16px;
      color: #ffffff;
      background: #298c47;
      flex-shrink: 0;
      overflow: hidden;
    }

    .fake-order-content,
    .activity-feed-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1px;
    }

    .fake-order-label,
    .activity-feed-label {
      font-size: 12px;
      color: #374151;
      font-weight: 600;
      display: flex;
      align-items: center;
      text-transform: capitalize;
    }

    .fake-order-title,
    .activity-feed-title {
      font-size: 16px;
      font-weight: 700;
      color: #298c47;
    }

    .fake-order-meta,
    .activity-feed-meta {
      font-size: 13px;
      color: #4b5563;
    }

    /* nama user lebih tebal & lebih gelap dikit */
    .fake-order-meta .fake-order-user,
    .activity-feed-meta .activity-user {
      font-weight: 600;
      color: #111827;
    }

    .fake-order-close,
    .activity-feed-close {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      width: 28px;
      height: 28px;
      border-radius: 999px;
      border: none;
      background: transparent;
      font-size: 17px;
      color: #94a3b8;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s ease, color 0.15s ease;
    }

    .fake-order-close:hover,
    .activity-feed-close:hover {
      background: rgba(41, 140, 71, 0.12);
      color: #298c47;
    }
  </style>
  @endif



</head>

<body class="bg-patungan-bg-grey">
  @yield('content')
  <x-toast />

  @if (Request::is('/'))
  <div id="activity-feed-container"
    class="fixed bottom-6 right-6 z-[9999] flex flex-col gap-3"></div>
  @endif

  @stack('after-scripts')
</body>

</html>