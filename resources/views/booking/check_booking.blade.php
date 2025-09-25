@extends('layouts.master')

@section('content')
{{-- Fallback var brand kalau belum ada --}}
<style>:root{--color-patungan-green:#298c47;}</style>

<div class="relative min-h-screen w-full overflow-hidden">
    {{-- Background overlay hijau (nutup bg dari master) --}}
    <div aria-hidden="true" class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-[linear-gradient(160deg,rgba(41,140,71,0.12)_0%,rgba(41,140,71,0.04)_100%)]"></div>
        <img src="{{ asset('assets/images/backgrounds/Full-bg.svg') }}"
             class="absolute inset-0 h-full w-full object-cover opacity-15" alt="">
        <div class="absolute -top-40 -left-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
             style="background: radial-gradient(40% 40% at 50% 50%, rgba(41,140,71,.35) 0%, rgba(41,140,71,0) 70%);"></div>
        <div class="absolute -bottom-40 -right-40 h-[520px] w-[520px] rounded-full blur-3xl opacity-20"
             style="background: radial-gradient(40% 40% at 50% 50%, rgba(41,140,71,.25) 0%, rgba(41,140,71,0) 70%);"></div>
    </div>

    <main class="relative mx-auto flex min-h-screen max-w-[1280px] flex-col items-center px-4 py-6 sm:px-8 md:px-16">
        {{-- Header brand --}}
        <header class="w-full flex items-center justify-between py-2">
            <a href="{{ route('front.index') }}"
               class="inline-flex items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-white/80">
                <img src="{{ asset('assets/images/logos/logo.svg') }}" alt="Pakebareng" class="h-8 sm:h-10 drop-shadow">
            </a>
        </header>

        {{-- Kartu form (glass card + green ring) --}}
        <section class="mt-6 mb-10 w-full max-w-lg sm:max-w-xl md:max-w-2xl">
            <div class="rounded-[28px] p-[1px] shadow-[0_18px_50px_-15px_rgba(0,0,0,0.35)]"
                 style="background: linear-gradient(135deg, rgba(255,255,255,.9), rgba(41,140,71,.35));">
                <div class="rounded-[28px] bg-white/90 backdrop-blur border border-white/70">
                    <div class="px-5 py-7 sm:px-8 sm:py-9 md:px-12 md:py-12">
                        <div class="text-center">
                            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl"
                                 style="background: color-mix(in oklab, var(--color-patungan-green) 12%, white); box-shadow: 0 6px 20px -8px rgba(41,140,71,.45);">
                                <svg style="color: var(--color-patungan-green);" class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g fill="none"><path d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z"/><path fill="currentColor" d="M16 3a3 3 0 0 1 2.995 2.824L19 6v10h.75c.647 0 1.18.492 1.244 1.122l.006.128V19a3 3 0 0 1-2.824 2.995L18 22H8a3 3 0 0 1-2.995-2.824L5 19V9H3.25a1.25 1.25 0 0 1-1.244-1.122L2 7.75V6a3 3 0 0 1 2.824-2.995L5 3zm0 2H7v14a1 1 0 1 0 2 0v-1.75c0-.69.56-1.25 1.25-1.25H17V6a1 1 0 0 0-1-1m3 13h-8v1c0 .35-.06.687-.17 1H18a1 1 0 0 0 1-1zm-7-6a1 1 0 1 1 0 2h-2a1 1 0 1 1 0-2zm2-4a1 1 0 1 1 0 2h-4a1 1 0 0 1 0-2zM5 5a1 1 0 0 0-.993.883L4 6v1h1z"/></g></svg>
                            </div>
                            <h1 class="font-Grifter text-2xl leading-tight sm:text-3xl md:text-[32px] md:leading-[40px] font-bold text-patungan-black">
                                Lihat Pesanan Kamu
                            </h1>
                            <p class="mt-3 text-sm sm:text-base text-patungan-grey">
                                Masukkan kode booking dan nomor WhatsApp untuk melihat status pesanan.
                            </p>
                        </div>

                        {{-- Alert error (jika ada) --}}
                        @if($errors->any())
                        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                            <ul class="list-disc pl-5 text-sm text-left">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Form --}}
                        <form method="POST" action="{{ route('front.check_booking_details') }}" class="mt-6">
                            @csrf
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                {{-- Booking Code --}}
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-semibold text-patungan-grey">Booking Code</span>
                                    <div class="flex items-center gap-3 rounded-2xl border  border-patungan-border bg-patungan-bg-grey px-4 py-3 focus-within:ring-2 transition"
                                         style="--tw-ring-color: var(--color-patungan-green);">
                                        <img src="{{ asset('assets/images/icons/receipt-black.svg') }}" class="w-5 h-5 shrink-0" alt="icon">
                                        <span class="h-6 w-px bg-patungan-border"></span>
                                        <input type="text" name="booking_trx_id"
                                               class="w-full appearance-none bg-patungan-bg-grey border-none outline-none font-bold text-base sm:text-lg text-patungan-black placeholder:text-patungan-grey"
                                               placeholder="Masukkan kode" value="{{ old('booking_trx_id') }}">
                                    </div>
                                </label>

                                {{-- WhatsApp Number --}}
                                <label class="flex flex-col gap-2">
                                    <span class="text-sm font-semibold text-patungan-grey">WhatsApp Number</span>
                                    <div class="flex items-center gap-3 rounded-2xl border border-patungan-border bg-patungan-bg-grey px-4 py-3 focus-within:ring-2 transition"
                                         style="--tw-ring-color: var(--color-patungan-green);">
                                        <img src="{{ asset('assets/images/icons/whatsapp-black.svg') }}" class="w-5 h-5 shrink-0" alt="icon">
                                        <span class="h-6 w-px bg-patungan-border"></span>
                                        <input type="tel" name="phone" id="phone-number"
                                               class="w-full appearance-none bg-patungan-bg-grey outline-none font-bold border-none text-base sm:text-lg text-patungan-black placeholder:text-patungan-grey"
                                               placeholder="+62xxxxxxxxxxx" value="{{ old('phone') }}">
                                    </div>
                                </label>
                            </div>

                            <p class="mt-4 text-xs sm:text-sm text-center text-patungan-grey">
                                Kode booking juga dikirim ke email kamu setelah pembayaran.
                            </p>

                            {{-- CTA --}}
                            <button type="submit"
                                    class="mt-6 inline-flex h-12 w-full items-center justify-center rounded-full px-7 font-bold text-white shadow-sm hover:brightness-105 active:brightness-95 focus:outline-none focus-visible:ring-2"
                                    style="background: var(--color-patungan-green); --tw-ring-color: var(--color-patungan-green);">
                                Lihat Pesananku
                            </button>
                        </form>

                        {{-- Link kembali --}}
                        <div class="mt-6 text-center">
                            <a href="{{ route('front.index') }}"
                               class="text-sm font-semibold text-patungan-black underline-offset-4 hover:underline">
                                ← Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer minimalist --}}
        <footer class="mb-6 mt-auto text-center text-xs text-black/60">
            &copy; {{ date('Y') }} Pakebareng. All rights reserved.
        </footer>
    </main>
</div>
@endsection

@push('after-scripts')
<script src="{{ asset('js/whatsapp-number.js') }}"></script>
@endpush
