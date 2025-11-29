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