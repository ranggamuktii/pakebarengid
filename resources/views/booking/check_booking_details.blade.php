@extends('layouts.master')

@section('content')
@php
$prod = $bookingDetails->product ?? null;
$perPerson = (int) ($prod->price_per_person ?? $bookingDetails->price ?? 0);
$cap = (int) ($productCapacity ?? ($prod->capacity ?? 1));
$durValue = (int) ($bookingDetails->duration ?? ($prod->duration_value ?? $prod->duration ?? 0));
$durUnit = $prod->duration_unit ?? 'Bulan';
$createdAtStr = $bookingDetails->created_at ? $bookingDetails->created_at->format('D, d M Y') : '-';
$isSharing = ($cap > 1) && empty($prod?->is_private);
$originalPrice= $isSharing ? ($perPerson * max($cap,1)) : $perPerson;
$isFull = isset($remainingSlots) ? ($remainingSlots === 0) : false;
$participants = ($subscriptionGroup && $subscriptionGroup->groupParticipants) ? $subscriptionGroup->groupParticipants : collect();
$remaining = max(0, (int)($cap - $participants->count()));
@endphp

@if($bookingDetails->is_paid)
<x-navbar />

{{-- Animasi halus --}}
<style>
    @keyframes floaty { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-3px)} }
    @keyframes flap { 0%,100%{transform:rotate(0)} 50%{transform:rotate(-6deg)} }
    @keyframes pulseSoft { 0%,100%{opacity:.85} 50%{opacity:1} }
</style>

<main class="flex flex-col w-full max-w-[1280px] mx-auto px-6 md:px-16 gap-9 mt-16">
    <div class="flex flex-col gap-3 md:gap-6">
        <div class="flex items-center gap-2 text-sm md:text-base">
            <p class="font-semibold text-patungan-grey">Home</p>
            <p class="font-semibold text-patungan-grey">></p>
            <p class="font-semibold text-emerald-700">Pesanan Saya</p>
        </div>
        <h1 class="font-Grifter font-bold text-2xl md:text-[32px] leading-tight md:leading-[33px] text-emerald-900">Detail Pesanan Kamu</h1>
    </div>

    @if($isSharing)
    {{-- =================== SHARING LAYOUT =================== --}}
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-9 mb-20">
        {{-- LEFT --}}
        <div id="Details-tab" class="flex flex-col w-full lg:w-[670px] shrink-0 gap-6 lg:gap-9">
            {{-- Tabs --}}
            <div id="Tab-Links" class="grid grid-cols-2 w-full max-w-full md:max-w-[520px] gap-3 md:gap-6">
                <label class="tab-link group flex justify-between items-center w-full rounded-[16px] md:rounded-[18px] py-3.5 md:py-4 px-4 md:px-6 gap-2 bg-white border border-emerald-200 transition-all duration-300 has-[:checked]:bg-emerald-600 has-[:checked]:border-emerald-600" data-target-tab="#Broadcast-Message-Tab">
                    <span class="font-bold leading-5 text-nowrap text-emerald-800 group-has-[:checked]:text-white text-[12px] md:text-[16px]">Broadcast Message</span>
                    <div class="w-6 h-6 relative flex shrink-0">
                        <img src="{{asset('assets/images/icons/messages-black.svg')}}" class="absolute w-6 top-0 opacity-100 group-has-[:checked]:opacity-0 transition-all duration-300" alt="icon">
                        <img src="{{asset('assets/images/icons/messages-white.svg')}}" class="absolute w-6 top-0 opacity-0 group-has-[:checked]:opacity-100 transition-all duration-300" alt="icon">
                    </div>
                    <input type="radio" name="tab" class="hidden" checked>
                </label>
                <label class="tab-link group flex justify-between items-center w-full rounded-[16px] md:rounded-[18px] py-3.5 md:py-4 px-4 md:px-6 gap-2 bg-white border border-emerald-200 transition-all duration-300 has-[:checked]:bg-emerald-600 has-[:checked]:border-emerald-600" data-target-tab="#Order-Details-Tab">
                    <span class="font-bold leading-5 text-nowrap text-emerald-800 group-has-[:checked]:text-white text-[12px] md:text-[16px]">Order Details</span>
                    <div class="w-6 h-6 relative flex shrink-0">
                        <img src="{{asset('assets/images/icons/receipt-text-black.svg')}}" class="absolute w-6 top-0 opacity-100 group-has-[:checked]:opacity-0 transition-all duration-300" alt="icon">
                        <img src="{{asset('assets/images/icons/receipt-text-white.svg')}}" class="absolute w-6 top-0 opacity-0 group-has-[:checked]:opacity-100 transition-all duration-300" alt="icon">
                    </div>
                    <input type="radio" name="tab" class="hidden">
                </label>
            </div>

            <div id="Tab-Contents" class="flex">
                {{-- Tab: Broadcast --}}
                <div id="Broadcast-Message-Tab" class="tab-content flex flex-col w-full gap-6 lg:gap-9">
                    <div id="Delivery" class="flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-6 md:gap-8 bg-white overflow-hidden border border-emerald-100">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between rounded-2xl border border-emerald-100 p-4 md:p-6 gap-4 md:gap-6 bg-emerald-50/30">
                            <div class="flex items-center gap-4">
                                <div class="flex w-[56px] h-[56px] md:w-[62px] md:h-[62px] shrink-0 rounded-xl overflow-hidden bg-emerald-50 ring-1 ring-emerald-100">
                                    @if($prod && $prod->photo)
                                    <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                    @else
                                    <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-lg md:text-xl leading-[25px] text-emerald-900">{{ $prod->name ?? 'Produk' }}</p>
                                    <p class="text-patungan-grey">
                                        <span class="font-semibold text-lg md:text-xl leading-[25px] text-emerald-700">Rp{{ number_format($perPerson, 0, ',', '.') }}</span>
                                        <span class="font-bold leading-5 text-emerald-700">/person</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center rounded-lg p-2 gap-2 bg-emerald-100 text-emerald-800">
                                <img src="{{asset('assets/images/icons/clock-red.svg')}}" class="w-5 md:w-6 flex shrink-0 invert hue-rotate-[120deg]" alt="icon">
                                <p class="font-bold leading-5">{{ $durValue }} {{ $durUnit }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Broadcast Message</h2>
                                @if($isFull)
                                    <p id="Badge" class="w-fit px-5 py-2.5 rounded-full bg-emerald-700 font-bold text-sm md:text-lg leading-[22px] text-white">Delivery</p>
                                @else
                                    <p id="Badge" class="w-fit px-5 py-2.5 rounded-full bg-emerald-600 font-bold text-sm md:text-lg leading-[22px] text-white">Success</p>
                                @endif
                            </div>

                            @if($subscriptionGroup && $subscriptionGroup->groupMessages && $subscriptionGroup->groupMessages->count())
                                @foreach ($subscriptionGroup->groupMessages as $message)
                                <div class="message-card flex gap-4">
                                    <div class="flex w-12 h-12 md:w-16 md:h-16 rounded-full shrink-0 overflow-hidden ring-2 ring-emerald-100">
                                        <img src="{{asset('assets/images/icons/Profile-logo.svg')}}" class="w-full h-full object-cover" alt="profile">
                                    </div>
                                    <div class="flex flex-col flex-1 rounded-2xl md:rounded-3xl rounded-tl-[6px] p-4 md:p-6 gap-4 md:gap-6 bg-emerald-50 border border-emerald-100">
                                        <div class="message-text">
                                            <p class="font-medium md:font-semibold text-base md:text-lg leading-7 md:leading-8 text-emerald-900">{{ $message->message }}</p>
                                            <br>
                                        </div>
                                        <span class="time font-semibold text-xs md:text-sm leading-5 text-emerald-700/80">
                                            {{ $message->created_at?->format('M d, Y H:i') }}
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            @else
                            {{-- Empty state pesan --}}
                            <div class="flex flex-col items-center justify-center rounded-3xl border border-emerald-100 p-8 bg-emerald-50 text-center">
                                <svg class="w-16 h-16 md:w-20 md:h-20 mb-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="3" stroke-width="1.5" />
                                    <path d="M3 8l8.4 5.6a3 3 0 0 0 3.2 0L21 8" stroke-width="1.5" style="animation: floaty 2.2s ease-in-out infinite;" />
                                    <path d="M7 6.8 h10" stroke-width="1.5" style="transform-origin: 8px 6.8px; animation: flap 2.4s ease-in-out infinite;" />
                                </svg>
                                <p class="font-bold text-lg md:text-xl text-emerald-900">Belum ada broadcast</p>
                                <p class="text-emerald-700/80">Info penting grup akan tampil di sini.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tab: Order Details --}}
                <div id="Order-Details-Tab" class="tab-content flex flex-col w-full hidden">
                    <div class="flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-6 md:gap-8 bg-white overflow-hidden border border-emerald-100">
                        <div id="Order-Summary" class="flex flex-col gap-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Order Summary</h2>
                                @if($isFull)
                                    <p id="Badge" class="w-fit px-5 py-2.5 rounded-full bg-emerald-700 font-bold text-sm md:text-lg leading-[22px] text-white">Delivery</p>
                                @else
                                    <p id="Badge" class="w-fit px-5 py-2.5 rounded-full bg-emerald-600 font-bold text-sm md:text-lg leading-[22px] text-white">Success</p>
                                @endif
                            </div>

                            <div class="flex flex-col justify-between rounded-3xl border border-emerald-100 p-6 gap-6 bg-emerald-50/30">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex w-[56px] h-[56px] md:w-[62px] md:h-[62px] shrink-0 rounded-xl overflow-hidden bg-emerald-50 ring-1 ring-emerald-100">
                                            @if($prod && $prod->photo)
                                            <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                            @else
                                            <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-lg md:text-xl leading-[25px] text-emerald-900">{{ $prod->name ?? 'Produk' }}</p>
                                            <p class="text-patungan-grey">
                                                <span class="font-semibold text-lg md:text-xl leading-[25px] text-emerald-700">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                                <span class="font-bold leading-5 text-emerald-700">/person</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center rounded-lg p-2 gap-2 bg-emerald-100 text-emerald-800">
                                        <img src="{{asset('assets/images/icons/clock-red.svg')}}" class="w-5 md:w-6 flex shrink-0 invert hue-rotate-[120deg]" alt="icon">
                                        <p class="font-bold leading-5">{{ $durValue }} {{ $durUnit }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-4">
                                    <hr class="border-emerald-100">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Date</p>
                                        <p class="font-bold text-xl text-emerald-900">{{ $createdAtStr }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Original Price</p>
                                        <p class="font-bold text-xl text-emerald-900">Rp {{ number_format($originalPrice, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Harga Patungan</p>
                                        <p class="font-bold text-xl text-emerald-900">Rp {{ number_format($perPerson, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Durasi</p>
                                        <p class="font-bold text-xl text-emerald-900">{{ $durValue }} {{ $durUnit }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Group Capacity</p>
                                        <p class="font-bold text-xl text-emerald-900">{{ $cap }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-emerald-700/80">Total Price</p>
                                        <p class="font-bold text-xl leading-[25px] text-emerald-700">Rp {{ number_format((int)$bookingDetails->total_amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Payment --}}
                        <div class="flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-5 md:gap-6 bg-white border border-emerald-100">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Payment</h2>
                            </div>
                            <hr class="border-emerald-100">

                            <form class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-5">
                                {{-- Method --}}
                                <div class="lg:col-span-2">
                                    <label class="block text-emerald-700/80 font-semibold text-base md:text-lg leading-[22px] mb-2">Method</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->payment_method ?? $bookingDetails->customer_bank_name ?? '-' }}"
                                        class="w-full rounded-xl border border-emerald-100 px-4 py-3 bg-white font-bold text-base md:text-xl text-emerald-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-emerald-300" />
                                </div>

                                {{-- Bank --}}
                                <div>
                                    <label class="block text-emerald-700/80 font-semibold text-base md:text-lg leading-[22px] mb-2">Bank</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_name ?? '-' }}"
                                        class="w-full rounded-xl border border-emerald-100 px-4 py-3 bg-white font-bold text-base md:text-xl text-emerald-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-emerald-300" />
                                </div>

                                {{-- Account Name --}}
                                <div>
                                    <label class="block text-emerald-700/80 font-semibold text-base md:text-lg leading-[22px] mb-2">Account Name</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_account ?? '-' }}"
                                        class="w-full rounded-xl border border-emerald-100 px-4 py-3 bg-white font-bold text-base md:text-xl text-emerald-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-emerald-300" />
                                </div>

                                {{-- Account Number --}}
                                <div class="lg:col-span-2">
                                    <label class="block text-emerald-700/80 font-semibold text-base md:text-lg leading-[22px] mb-2">Account Number</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_number ?? '-' }}"
                                        class="w-full rounded-xl border border-emerald-100 px-4 py-3 bg-white font-bold text-base md:text-xl font-mono tracking-wide text-emerald-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-emerald-300" />
                                </div>
                            </form>

                            <p class="text-sm text-emerald-700/80">
                                Pastikan nama &amp; nomor rekening tujuan sesuai sebelum melakukan pembayaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Members --}}
        <div id="Member-Status" class="flex flex-col w-full max-w-full lg:max-w-[446px] rounded-[24px] md:rounded-[32px] overflow-hidden border border-emerald-100">
            <div class="relative flex items-center text-center px-6 pt-8 pb-16 -mb-8 bg-[linear-gradient(135deg,#10B981_0%,#34D399_100%)] overflow-hidden">
                <img src="{{asset('assets/images/backgrounds/header-lines-bg-small.svg')}}" class="absolute top-0 w-full h-full object-cover object-top opacity-20" alt="background">
                <div class="relative w-full">
                    <p class="font-semibold text-base md:text-xl leading-[25px] text-emerald-100/80">Your Booking Code:</p>
                    <p class="font-bold text-2xl md:text-[32px] leading-9 md:leading-10 text-white">{{ $bookingDetails->booking_trx_id }}</p>
                </div>
            </div>

            <div class="relative flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-6 bg-white">
                <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Group Member {{ $participants->count() }}/{{ $cap }}</h2>
                <hr class="border-emerald-100">

                <div class="flex flex-col gap-5 md:gap-6">
                    @foreach ($participants as $p)
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 md:w-16 md:h-16 flex shrink-0 rounded-full overflow-hidden ring-2 ring-emerald-100">
                            <img src="{{asset('assets/images/icons/member.svg')}}" class="w-full h-full object-cover" alt="icon">
                        </div>
                        <div class="flex flex-col gap-[6px]">
                            <p class="font-bold text-lg md:text-xl leading-[25px] text-emerald-900">{{ $p->name ?? 'Member' }}</p>
                            <p class="font-semibold text-sm md:text-lg leading-[22px] text-emerald-700/80">
                                Joined {{ optional($p->created_at)->format('D, d M Y') }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                    {{-- Waiting placeholders --}}
                    @for ($i = 0; $i < $remaining; $i++)
                        <div class="flex items-center gap-4" style="animation: pulseSoft 2.4s ease-in-out infinite;">
                            <div class="w-12 h-12 md:w-16 md:h-16 flex shrink-0 rounded-full overflow-hidden ring-2 ring-emerald-100">
                                <img src="{{asset('assets/images/icons/waiting-member.svg')}}" class="w-full h-full object-cover" alt="icon">
                            </div>
                            <p class="font-semibold text-lg italic leading-[25px] text-emerald-700/80">Waiting someone...</p>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    @else
    {{-- =================== PRIVATE / NON-SHARING LAYOUT (UPGRADED) =================== --}}
    <div class="flex flex-col mb-20 gap-6 lg:gap-9">

        {{-- Accent Header: gradient + booking code + durasi/status --}}
        <div class="relative rounded-[24px] md:rounded-[32px] overflow-hidden border border-emerald-100">
            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 p-6 md:p-8 text-white bg-[linear-gradient(135deg,#10B981_0%,#34D399_100%)]">
                <img src="{{asset('assets/images/backgrounds/header-lines-bg.svg')}}"
                    class="absolute inset-0 w-full h-full object-cover object-top opacity-20" alt="background">

                <div class="relative flex items-center gap-4">
                    <div class="w-[64px] h-[64px] md:w-[72px] md:h-[72px] rounded-2xl overflow-hidden bg-white/10 ring-1 ring-white/20 shrink-0">
                        @if($prod && $prod->photo)
                        <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                        @else
                        <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain invert-[.9]" alt="logo">
                        @endif
                    </div>
                    <div>
                        <p class="font-bold text-xl md:text-2xl leading-[28px]">{{ $prod->name ?? 'Produk' }}</p>
                        <p class="font-semibold text-white/90">
                            <span class="text-lg md:text-xl">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                            <span class="font-bold">/bulan</span>
                        </p>
                    </div>
                </div>

                <div class="flex">
                    {{-- Booking Code --}}
                    <div class="inline-flex items-center gap-3 rounded-2xl pl-4 pr-2 py-2 bg-white/90 text-slate-900 ring-1 ring-white/30 backdrop-blur shadow-sm">
                        <div class="leading-tight">
                            <p class="text-slate-600/80 text-[10px] md:text-[11px] uppercase tracking-wide">Your Booking Code</p>
                            <p id="booking-code" class="font-bold text-sm md:text-base font-mono tracking-[0.14em]">{{ $bookingDetails->booking_trx_id }}</p>
                        </div>
                        <button type="button"
                            class="copy-btn grid place-items-center w-8 h-8 rounded-xl border border-slate-200 hover:bg-slate-50 active:scale-[0.98] transition"
                            aria-label="Copy booking code"
                            data-copy-target="#booking-code">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="9" y="9" width="11" height="11" rx="2" stroke-width="1.6" />
                                <rect x="4" y="4" width="11" height="11" rx="2" stroke-width="1.6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-3 flex-wrap">
                    {{-- Durasi --}}
                    <div class="flex items-center rounded-xl px-3 py-2 gap-2 bg-white/10 ring-1 ring-white/25 backdrop-blur">
                        <img src="{{asset('assets/images/icons/clock-white.svg')}}" class="w-5 flex shrink-0" alt="icon">
                        <p class="font-bold">{{ $durValue }} {{ $durUnit }}</p>
                    </div>
                    {{-- Status --}}
                    <span class="px-4 py-2 rounded-full bg-emerald-700 text-white font-bold leading-5 shadow-sm">Success</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-9">
            {{-- Order Summary --}}
            <div class="flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-6 bg-white border border-emerald-100">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Order Summary</h2>
                </div>
                <hr class="border-emerald-100">

                <dl class="divide-y divide-emerald-100">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="18" rx="3" stroke-width="1.6" />
                                <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.6" />
                            </svg>
                            Date
                        </dt>
                        <dd class="font-bold text-xl text-emerald-900">{{ $createdAtStr }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 7h18M3 12h18M3 17h18" stroke-width="1.6" />
                            </svg>
                            Price
                        </dt>
                        <dd class="font-bold text-xl text-emerald-900">Rp {{ number_format($perPerson, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="9" stroke-width="1.6" />
                                <path d="M12 7v5l3 3" stroke-width="1.6" />
                            </svg>
                            Duration
                        </dt>
                        <dd class="font-bold text-xl text-emerald-900">{{ $durValue }} {{ $durUnit }}</dd>
                    </div>
                </dl>

                <div class="mt-4 rounded-2xl border border-emerald-100 overflow-hidden">
                    <dl class="divide-y divide-emerald-100">
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-emerald-700/80 font-semibold">Subtotal</dt>
                            <dd class="font-bold text-lg text-emerald-900">Rp {{ number_format((int)$bookingDetails->total_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-5 bg-emerald-50">
                            <dt class="font-bold text-lg text-emerald-900">Total</dt>
                            <dd class="font-bold text-2xl text-emerald-700">Rp {{ number_format((int)$bookingDetails->total_amount, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Payment --}}
            <div class="flex flex-col rounded-[24px] md:rounded-[32px] p-6 md:p-8 gap-6 bg-white border border-emerald-100">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-xl leading-[25px] text-emerald-900">Payment</h2>
                </div>
                <hr class="border-emerald-100">

                <div class="rounded-2xl border border-emerald-100 overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-emerald-50">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-700/80 font-semibold">Method</span>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-white border border-emerald-100 text-emerald-900">
                                {{ $bookingDetails->payment_method ?? $bookingDetails->customer_bank_name }}
                            </span>
                        </div>
                    </div>

                    <dl class="divide-y divide-emerald-100">
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 10l9-6 9 6v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="1.6" />
                                </svg>
                                Bank
                            </dt>
                            <dd class="font-bold text-lg text-emerald-900">{{ $bookingDetails->customer_bank_name }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 7h16M4 12h16M4 17h10" stroke-width="1.6" />
                                </svg>
                                Account Name
                            </dt>
                            <dd class="font-bold text-lg text-emerald-900">{{ $bookingDetails->customer_bank_account }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-emerald-700/80 font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="5" width="18" height="14" rx="2" stroke-width="1.6" />
                                    <path d="M7 12h10" stroke-width="1.6" />
                                </svg>
                                Account Number
                            </dt>
                            <dd class="font-bold text-lg font-mono tracking-wide text-emerald-900">{{ $bookingDetails->customer_bank_number }}</dd>
                        </div>
                    </dl>

                    <div class="p-4 bg-white">
                        <p class="text-sm text-emerald-700/80">
                            Pastikan nama & nomor rekening tujuan sesuai sebelum melakukan pembayaran.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- =================== END PRIVATE / NON-SHARING LAYOUT (UPGRADED) =================== --}}
    @endif
</main>

@else
{{-- PENDING (fallback) --}}
<x-navbar />
<main class="flex flex-col h-full items-center justify-center px-6 md:px-16 py-16">
    <div class="flex flex-col gap-3 md:gap-6 text-center">
        <div class="flex items-center justify-center gap-2 text-sm md:text-base">
            <p class="font-semibold text-patungan-grey">Home</p>
            <p class="font-semibold text-patungan-grey">></p>
            <p class="font-semibold text-emerald-700">Pesanan Saya</p>
        </div>
        <h1 class="font-Grifter font-bold text-2xl md:text-[32px] leading-tight md:leading-[33px] text-emerald-900">Detail Pesanan Kamu</h1>
    </div>
    <div class="flex flex-col w-full max-w-[762px] mt-6 rounded-[24px] md:rounded-[32px] overflow-hidden border border-emerald-100">
        <div class="relative flex flex-col justify-center px-6 pt-8 pb-16 gap-1 -mb-8 text-center bg-[linear-gradient(135deg,#10B981_0%,#34D399_100%)]">
            <img src="{{asset('assets/images/backgrounds/header-lines-bg.svg')}}" class="absolute w-full h-full object-cover object-top opacity-20" alt="background">
            <p class="relative font-semibold text-lg leading-[25px] text-emerald-50">Your Booking Code:</p>
            <p class="relative font-bold text-[28px] md:text-[32px] leading-9 md:leading-10 text-white">{{ $bookingDetails->booking_trx_id }}</p>
        </div>
        <div class="relative flex flex-col items-center rounded-[24px] md:rounded-[32px] p-8 md:p-[52px] gap-6 md:gap-8 bg-white overflow-hidden">
            <div class="flex items-center w-fit rounded-full px-5 py-2.5 gap-2 bg-amber-500 text-white">
                <img src="{{asset('assets/images/icons/clock-white.svg')}}" class="w-5 md:w-6 flex shrink-0" alt="icon">
                <p class="font-bold text-sm md:text-lg leading-[22px]">Status Booking Pending</p>
            </div>
            <div class="flex flex-col text-center gap-2 md:gap-4">
                <p class="font-Grifter font-bold text-2xl md:text-[32px] leading-tight md:leading-[50px] text-emerald-900">Akses patungan tertunda</p>
                <p class="font-['Poppins'] font-medium leading-[25px] text-emerald-700/80">Pesanan kamu sedang diproses.</p>
            </div>
        </div>
    </div>
</main>
@endif
@endsection

@push('after-scripts')
<script src="{{asset('js/nav-tab.js')}}"></script>
<script src="{{asset('js/copy.js')}}"></script>
<script src="{{asset('js/file-upload.js')}}"></script>
<script src="{{ asset('js/inline-preview.js') }}" defer></script>
@endpush
