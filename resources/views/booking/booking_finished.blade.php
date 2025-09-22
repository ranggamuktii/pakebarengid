<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pembayaran Berhasil — Pakebareng</title>

  {{-- Pakai Vite saat dev/prod (ubah sesuai setup kamu) --}}
  @vite(['resources/css/app.css','resources/js/app.js'])

  {{-- Fallback variabel brand hijau kalau belum ada di CSS global --}}
  <style>:root{--color-patungan-green:#298c47;}</style>
</head>
<body class="antialiased">

  <div class="relative min-h-screen w-full overflow-hidden bg-[linear-gradient(160deg,rgba(41,140,71,0.12)_0%,rgba(41,140,71,0.04)_100%)]">
    {{-- Decorative soft patterns --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
    
      <div class="absolute -top-40 -left-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
           style="background: radial-gradient(40% 40% at 50% 50%, rgba(41,140,71,.35) 0%, rgba(41,140,71,0) 70%);"></div>
      <div class="absolute -bottom-40 -right-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
           style="background: radial-gradient(40% 40% at 50% 50%, rgba(41,140,71,.25) 0%, rgba(41,140,71,0) 70%);"></div>
    </div>

    <main class="relative mx-auto flex min-h-screen max-w-[1280px] flex-col items-center px-4 py-6 sm:px-8 md:px-16">

      {{-- Header brand minimal --}}
      <header class="w-full flex items-center justify-between py-2">
        <a href="{{ route('front.index') }}" class="inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white/80">
          <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-8 sm:h-10 drop-shadow">
        </a>
      </header>

      {{-- Content --}}
      <section class="mt-6 mb-10 w-full max-w-lg sm:max-w-xl md:max-w-2xl">
        {{-- Green ring + glass card --}}
        <div class="rounded-[28px] p-[1px] shadow-[0_18px_50px_-15px_rgba(0,0,0,0.35)]"
             style="background: linear-gradient(135deg, rgba(255,255,255,.9), rgba(41,140,71,.35));">
          <div class="rounded-[28px] bg-white/90 backdrop-blur border border-white/70">
            <div class="px-5 py-7 sm:px-8 sm:py-9 md:px-12 md:py-12 text-center">
              {{-- Icon success (green) --}}
              <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl"
                   style="background: color-mix(in oklab, var(--color-patungan-green) 12%, white); box-shadow: 0 6px 20px -8px rgba(41,140,71,.45);">
                <svg viewBox="0 0 24 24" class="h-8 w-8" style="color: var(--color-patungan-green);">
                  <path d="M7 12.5l3 3 7-7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
              </div>

              <h1 class="font-Grifter text-2xl leading-tight sm:text-3xl md:text-[32px] md:leading-[40px] font-bold text-patungan-black">
                Pembayaran Berhasil 🎉
              </h1>
              <p class="mt-3 text-sm sm:text-base text-patungan-grey">
                Pesanan Anda berhasil dibuat. Kami sedang memverifikasi pembayaran Anda. Mohon menunggu beberapa menit.
              </p>

              {{-- Info ringkas --}}
              <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-patungan-border bg-patungan-bg-grey px-4 py-4 text-left">
                  <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wide text-patungan-grey">Status</p>
                  <div class="mt-1 inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-semibold"
                       style="background: color-mix(in oklab, var(--color-patungan-green) 12%, white); color: var(--color-patungan-green);">
                    <span class="h-2 w-2 rounded-full" style="background: var(--color-patungan-green);"></span> Terkonfirmasi
                  </div>
                </div>
                <div class="rounded-2xl border border-patungan-border bg-patungan-bg-grey px-4 py-4 text-left">
                  <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wide text-patungan-grey">Waktu</p>
                  <p class="mt-1 text-sm font-semibold text-patungan-black">
                    {{ now()->timezone(config('app.timezone'))->format('d M Y, H:i') }} WIB
                  </p>
                </div>
              </div>

              {{-- Kode booking --}}
              <div class="mt-5 rounded-2xl border border-patungan-border bg-white px-4 py-4 sm:px-6 sm:py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                  <div class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" alt="" class="w-5 sm:w-6">
                    <div>
                      <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-wide text-patungan-grey">Booking Code</p>
                      <p id="booking-code" class="mt-0.5 font-mono text-base sm:text-lg font-bold text-patungan-black break-all">
                        {{ $productSubscription->booking_trx_id }}
                      </p>
                    </div>
                  </div>
                  <button
                    type="button"
                    onclick="navigator.clipboard?.writeText('{{ $productSubscription->booking_trx_id }}')"
                    class="inline-flex items-center justify-center rounded-full border border-patungan-border px-4 py-2 text-sm font-semibold text-patungan-black hover:bg-patungan-bg-grey active:scale-[.99] transition focus:outline-none focus-visible:ring-2"
                    style="--tw-ring-color: var(--color-patungan-green);">
                    Salin Kode
                  </button>
                </div>
              </div>

              {{-- CTA --}}
              <div class="mt-6 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-center gap-3">
                <a href="{{ route('front.index') }}"
                   class="inline-flex h-11 items-center justify-center rounded-full border px-6 font-semibold text-patungan-black hover:bg-white focus:outline-none focus-visible:ring-2"
                   style="border-color: color-mix(in oklab, var(--color-patungan-green) 30%, white); background: white;">
                  Kembali ke Beranda
                </a>
                <a href="{{ route('front.check_booking') }}"
                   class="inline-flex h-11 items-center justify-center rounded-full px-7 font-bold text-white shadow-sm hover:brightness-105 active:brightness-95 focus:outline-none focus-visible:ring-2"
                   style="background: var(--color-patungan-green); box-shadow: 0 10px 22px -12px rgba(41,140,71,.6); --tw-ring-color: var(--color-patungan-green);">
                  Lihat Pesananku
                </a>
              </div>

              {{-- Hint verifikasi --}}
              <div class="mt-5 flex items-center justify-center gap-2 text-xs"
                   style="color: color-mix(in oklab, var(--color-patungan-green) 85%, white);">
                <span class="h-1.5 w-1.5 rounded-full animate-pulse"
                      style="background: var(--color-patungan-green);"></span>
                <span>Verifikasi otomatis ± beberapa menit</span>
              </div>
            </div>
          </div>
        </div>

        {{-- Step hint bawah --}}
        <ul class="mx-auto mt-6 grid gap-3 text-sm text-patungan-black sm:grid-cols-3">
          <li class="flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-white font-bold"
                  style="background: var(--color-patungan-green);">1</span>
            <span>Bayar</span>
          </li>
          <li class="flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-white font-bold"
                  style="background: var(--color-patungan-green);">2</span>
            <span>Verifikasi</span>
          </li>
          <li class="flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-white font-bold"
                  style="background: var(--color-patungan-green);">3</span>
            <span>Akses Akun</span>
          </li>
        </ul>
      </section>

      <footer class="mb-6 mt-auto text-center text-xs text-black/60">
        &copy; {{ date('Y') }} Pakebareng. All rights reserved.
      </footer>
    </main>
  </div>

</body>
</html>
