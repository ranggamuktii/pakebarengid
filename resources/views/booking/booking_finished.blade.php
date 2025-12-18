{{-- resources/views/booking/booking_finished.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pembayaran Berhasil — Pakebareng</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    :root {
      --color-patungan-green: #298c47
    }
  </style>
</head>

<body class="antialiased">

  <div class="relative min-h-screen w-full overflow-hidden bg-[linear-gradient(160deg,rgba(41,140,71,0.12)_0%,rgba(41,140,71,0.04)_100%)]">
    <main class="relative mx-auto flex min-h-screen max-w-[1280px] flex-col px-4 py-6 sm:px-8 md:px-16">
      <header class="w-full flex items-center justify-between py-2">
        <a href="{{ route('front.booking', $productSubscription->product->slug ?? '') }}" class="inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white/80">
          <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-6 sm:h-8">
        </a>
      </header>

      <div class="flex flex-grow items-center justify-center">
        <section class="w-full max-w-lg sm:max-w-xl md:max-w-2xl">
          <div class="rounded-[28px] p-[1px] shadow-sm" style="background:linear-gradient(135deg,rgba(255,255,255,.9),rgba(41,140,71,.35));">
            <div class="rounded-[28px] bg-white/90 backdrop-blur border border-white/70">
              <div class="px-5 py-7 sm:px-8 sm:py-9 md:px-12 md:py-12 text-center">

                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl"
                  style="background:color-mix(in oklab, var(--color-patungan-green) 12%, white); box-shadow:0 6px 20px -8px rgba(41,140,71,.25);">
                  <svg viewBox="0 0 24 24" class="h-8 w-8" style="color:var(--color-patungan-green);">
                    <path d="M7 12.5l3 3 7-7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                  </svg>
                </div>

                @php
                $isPaid = isset($productSubscription) && $productSubscription->is_paid;
                $title = $isPaid ? 'Pembayaran Berhasil 🎉' : 'Detail Pesanan';
                $description = $isPaid
                ? 'Pesanan Anda sedang diproses. Anda akan dialihkan otomatis ke halaman detail pesanan.'
                : 'Informasi lengkap pesanan Anda. Silakan cek status pembayaran di bawah.';
                @endphp

                <h1 class="font-Grifter text-2xl sm:text-3xl md:text-[32px] font-bold text-patungan-black">{{ $title }}</h1>
                <p class="mt-3 text-sm sm:text-base text-patungan-grey">
                  {{ $description }}
                </p>

                {{-- Garansi Info - Muncul di semua kondisi --}}
                <div class="mt-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
                  <div class="flex gap-3">
                    <div class="flex-shrink-0">
                      <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                      </svg>
                    </div>
                    <div class="text-amber-800 text-left">
                      <p class="font-medium text-sm mb-1">
                        Garansi pengembalian biaya atau penggantian jika peralatan tidak berfungsi sebagaimana mestinya di awal masa sewa.
                      </p>
                      <p class="text-xs">
                        <strong>Cara klaim:</strong> Dokumentasikan kondisi peralatan (foto atau video) lalu kirim ke admin Pakebareng untuk pengecekan.
                      </p>
                    </div>
                  </div>
                </div>

                @if($isPaid)
                <div class="mt-8">
                  <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                    <div id="progress-bar" class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full"
                      style="width:0%;transition:width 5s linear;"></div>
                  </div>
                  <p id="timer-text" class="text-xs text-gray-500 mt-2">Mengarahkan dalam 5 detik...</p>
                  <p id="error-text" class="hidden text-xs mt-2"></p>
                </div>
                @else
                <div class="mt-8">
                  <p class="text-sm text-patungan-grey">Status pembayaran akan otomatis diperbarui saat Anda membayar.</p>
                </div>
                @endif

                @if(!empty($bookingTrxId))
                <p class="mt-4 text-xs text-slate-500">
                  Tidak dialihkan?
                  @if(!empty($autoUrl))
                  <a href="{{ $autoUrl }}" class="underline">Klik di sini</a>.
                  @else
                  <span>Anda bisa cek manual dari menu “Cek Pesanan”.</span>
                  @endif
                </p>
                @endif

                {{-- Context untuk JS: hindari @json, pakai data-attribute --}}
                <div id="redirect-context"
                  data-auto-url="{{ $autoUrl ?? '' }}"
                  data-has-trx="{{ $bookingTrxId ? '1' : '0' }}"
                  data-is-paid="{{ $isPaid ? '1' : '0' }}"></div>

              </div>
            </div>
          </div>
        </section>
      </div>

      <footer class="mb-6 mt-auto text-center text-xs text-black/60">
        &copy; {{ date('Y') }} Pakebareng. All rights reserved.
      </footer>
    </main>
  </div>

  {{-- Fallback FORM POST → /check-booking/details --}}
  @if(!empty($bookingTrxId))
  <form id="auto-redirect-form" method="POST" action="{{ route('front.check_booking_details') }}" class="hidden" data-turbo="false">
    @csrf
    <input type="hidden" name="booking_trx_id" value="{{ $bookingTrxId }}">
    <input type="hidden" name="phone" value="{{ $phone ?? '' }}">
  </form>
  @endif

  <script>
    (function() {
      if (window.__bookingFinishedInit) return;
      window.__bookingFinishedInit = true;

      function start() {
        const progressBar = document.getElementById('progress-bar');
        const timerText = document.getElementById('timer-text');
        const errText = document.getElementById('error-text');
        const ctx = document.getElementById('redirect-context');

        const isPaid = ctx?.dataset.isPaid === '1';
        const autoUrl = ctx?.dataset.autoUrl || '';
        const hasTrx = ctx?.dataset.hasTrx === '1';
        const form = document.getElementById('auto-redirect-form');

        // Hanya auto-redirect jika pembayaran sudah lunas
        if (!isPaid) {
          console.log('Payment not confirmed, skipping auto-redirect');
          return;
        }

        if (progressBar) setTimeout(() => {
          progressBar.style.width = '100%';
        }, 100);

        let s = 5;
        const iv = setInterval(() => {
          s--;
          if (timerText) timerText.textContent = `Mengarahkan dalam ${s} detik...`;
          if (s <= 0) clearInterval(iv);
        }, 1000);

        setTimeout(() => {
          if (autoUrl) {
            // Signed GET → /check-booking/auto?booking_trx_id=...
            window.location.assign(autoUrl);
            return;
          }
          if (hasTrx && form) {
            // Fallback POST
            try {
              form.submit();
            } catch (e) {
              console.error('Gagal submit form fallback', e);
              if (errText) {
                errText.textContent = 'Gagal mengarahkan otomatis. Silakan buka detail pesanan secara manual.';
                errText.classList.remove('hidden');
                errText.classList.add('text-red-600', 'font-semibold');
              }
            }
          } else {
            if (errText) {
              errText.textContent = 'Informasi pesanan tidak tersedia untuk pengalihan otomatis.';
              errText.classList.remove('hidden');
              errText.classList.add('text-amber-600', 'font-semibold');
            }
          }
        }, 5000);
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, {
          once: true
        });
      } else {
        start();
      }
    })();
  </script>
</body>

</html>