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
    @keyframes floaty {

        0%,
        100% {
            transform: translateY(0)
        }

        50% {
            transform: translateY(-3px)
        }
    }

    @keyframes flap {

        0%,
        100% {
            transform: rotate(0deg)
        }

        50% {
            transform: rotate(-6deg)
        }
    }

    @keyframes pulseSoft {

        0%,
        100% {
            opacity: .85
        }

        50% {
            opacity: 1
        }
    }
</style>

<main class="flex flex-col w-full max-w-[1280px] mx-auto px-16 gap-9 mt-16">
    <div class="flex flex-col gap-6">
        <div class="flex items-center gap-2">
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Home</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Pesanan Saya</p>
        </div>
        <h1 class="font-Grifter font-bold text-[32px] leading-[33px]">Detail Pesanan Kamu</h1>
    </div>

    @if($isSharing)
    {{-- =================== SHARING LAYOUT =================== --}}
    <div class="flex gap-9 mb-20">
        {{-- LEFT --}}
        <div id="Details-tab" class="flex flex-col w-[670px] shrink-0 gap-9">
            {{-- Tabs --}}
            <div id="Tab-Links" class="grid grid-cols-2 w-full max-w-[520px] gap-6">
                <label class="tab-link group flex justify-between items-center w-full rounded-[18px] py-4 px-6 gap-2 bg-white transition-all duration-300 has-[:checked]:bg-patungan-black" data-target-tab="#Broadcast-Message-Tab">
                    <span class="font-bold leading-5 text-nowrap group-has-[:checked]:text-white">Broadcast Message</span>
                    <div class="w-6 h-6 relative flex shrink-0">
                        <img src="{{asset('assets/images/icons/messages-black.svg')}}" class="absolute w-6 top-0 opacity-100 group-has-[:checked]:opacity-0 transition-all duration-300" alt="icon">
                        <img src="{{asset('assets/images/icons/messages-white.svg')}}" class="absolute w-6 top-0 opacity-0 group-has-[:checked]:opacity-100 transition-all duration-300" alt="icon">
                    </div>
                    <input type="radio" name="tab" class="hidden" checked>
                </label>
                <label class="tab-link group flex justify-between items-center w-full rounded-[18px] py-4 px-6 gap-2 bg-white transition-all duration-300 has-[:checked]:bg-patungan-black" data-target-tab="#Order-Details-Tab">
                    <span class="font-bold leading-5 text-nowrap group-has-[:checked]:text-white">Order Details</span>
                    <div class="w-6 h-6 relative flex shrink-0">
                        <img src="{{asset('assets/images/icons/receipt-text-black.svg')}}" class="absolute w-6 top-0 opacity-100 group-has-[:checked]:opacity-0 transition-all duration-300" alt="icon">
                        <img src="{{asset('assets/images/icons/receipt-text-white.svg')}}" class="absolute w-6 top-0 opacity-0 group-has-[:checked]:opacity-100 transition-all duration-300" alt="icon">
                    </div>
                    <input type="radio" name="tab" class="hidden">
                </label>
            </div>

            <div id="Tab-Contents" class="flex">
                {{-- Tab: Broadcast --}}
                <div id="Broadcast-Message-Tab" class="tab-content flex flex-col w-full gap-9">
                    <div id="Delivery" class="flex flex-col rounded-[32px] p-8 gap-8 bg-white overflow-hidden">
                        <div class="flex items-center justify-between rounded-3xl border border-patungan-border p-6 gap-6">
                            <div class="flex items-center gap-4">
                                <div class="flex w-[62px] h-[62px] shrink-0 rounded-xl overflow-hidden bg-[#F6F7F9]">
                                    @if($prod && $prod->photo)
                                    <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                    @else
                                    <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-xl leading-[25px]">{{ $prod->name ?? 'Produk' }}</p>
                                    <p class="text-patungan-grey">
                                        <span class="font-semibold text-xl leading-[25px]">Rp{{ number_format($perPerson, 0, ',', '.') }}</span>
                                        <span class="font-bold leading-5">/person</span>
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center rounded-lg p-2 gap-1 bg-patungan-red/10">
                                <img src="{{asset('assets/images/icons/clock-red.svg')}}" class="w-6 flex shrink-0" alt="icon">
                                <p class="font-bold leading-5 text-patungan-red">{{ $durValue }} {{ $durUnit }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px]">Broadcast Message</h2>
                                @if($isFull)
                                <p id="Badge" class="w-fit p-[12px_24px] rounded-full bg-[#3D7452] font-bold text-lg leading-[22px] text-white">Delivery</p>
                                @else
                                <p id="Badge" class="w-fit p-[12px_24px] rounded-full bg-[#007B9D] font-bold text-lg leading-[22px] text-white">Success</p>
                                @endif
                            </div>

                            @if($subscriptionGroup && $subscriptionGroup->groupMessages && $subscriptionGroup->groupMessages->count())
                            @foreach ($subscriptionGroup->groupMessages as $message)
                            <div class="message-card flex gap-4">
                                <div class="flex w-16 h-16 rounded-full shrink-0 overflow-hidden">
                                    <img src="{{asset('assets/images/icons/Profile-logo.svg')}}" class="w-full h-full object-cover" alt="profile">
                                </div>
                                <div class="flex flex-col flex-1 rounded-3xl rounded-tl-[4px] p-6 gap-6 bg-patungan-bg-grey">
                                    <div class="message-text">
                                        <p class="font-semibold text-lg leading-8">{{ $message->message }}</p>
                                        <br>
                                    </div>
                                    <span class="time font-bold leading-5 text-patungan-grey">
                                        {{ $message->created_at?->format('M d, Y H:i') }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                            @else
                            {{-- Empty state pesan (ikon email dengan animasi halus) --}}
                            <div class="flex flex-col items-center justify-center rounded-3xl border border-patungan-border p-8 bg-patungan-bg-grey text-center">
                                <svg class="w-20 h-20 mb-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="3" stroke-width="1.5" />
                                    <path d="M3 8l8.4 5.6a3 3 0 0 0 3.2 0L21 8" stroke-width="1.5" style="animation: floaty 2.2s ease-in-out infinite;" />
                                    <path d="M7 6.8 h10" stroke-width="1.5" style="transform-origin: 12px 6.8px; animation: flap 2.4s ease-in-out infinite;" />
                                </svg>
                                <p class="font-bold text-xl text-slate-700">Belum ada broadcast</p>
                                <p class="text-slate-500">Info penting grup akan tampil di sini.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tab: Order Details --}}
                <div id="Order-Details-Tab" class="tab-content flex flex-col w-full hidden">
                    <div class="flex flex-col rounded-[32px] p-8 gap-8 bg-white overflow-hidden">
                        <div id="Order-Summary" class="flex flex-col gap-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px]">Order Summary</h2>
                                @if($isFull)
                                <p id="Badge" class="w-fit p-[12px_24px] rounded-full bg-[#3D7452] font-bold text-lg leading-[22px] text-white">Delivery</p>
                                @else
                                <p id="Badge" class="w-fit p-[12px_24px] rounded-full bg-[#007B9D] font-bold text-lg leading-[22px] text-white">Success</p>
                                @endif
                            </div>

                            <div class="flex flex-col justify-between rounded-3xl border border-patungan-border p-6 gap-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex w-[62px] h-[62px] shrink-0 rounded-xl overflow-hidden bg-[#F6F7F9]">
                                            @if($prod && $prod->photo)
                                            <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                                            @else
                                            <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain" alt="logo">
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-xl leading-[25px]">{{ $prod->name ?? 'Produk' }}</p>
                                            <p class="text-patungan-grey">
                                                <span class="font-semibold text-xl leading-[25px]">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                                                <span class="font-bold leading-5">/person</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center rounded-lg p-2 gap-1 bg-patungan-red/10">
                                        <img src="{{asset('assets/images/icons/clock-red.svg')}}" class="w-6 flex shrink-0" alt="icon">
                                        <p class="font-bold leading-5 text-patungan-red">{{ $durValue }} {{ $durUnit }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-4">
                                    <hr class="border-patungan-border">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Date</p>
                                        <p class="font-bold text-xl leading-[25px]">{{ $createdAtStr }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Original Price</p>
                                        <p class="font-bold text-xl leading-[25px]">Rp {{ number_format($originalPrice, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Harga Patungan</p>
                                        <p class="font-bold text-xl leading-[25px]">Rp {{ number_format($perPerson, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Durasi</p>
                                        <p class="font-bold text-xl leading-[25px]">{{ $durValue }} {{ $durUnit }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Group Capacity</p>
                                        <p class="font-bold text-xl leading-[25px]">{{ $cap }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Total Price</p>
                                        <p class="font-bold text-xl leading-[25px] text-patungan-red">Rp {{ number_format((int)$bookingDetails->total_amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Payment (refactor: form with prefilled readonly inputs, typography unified) --}}
                        <div class="flex flex-col rounded-[32px] p-8 gap-6 bg-white border border-patungan-border">
                            <div class="flex items-center justify-between">
                                <h2 class="font-bold text-xl leading-[25px]">Payment</h2>
                            </div>
                            <hr class="border-patungan-border">

                            <form class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                                {{-- Method --}}
                                <div class="lg:col-span-2">
                                    <label class="block text-patungan-grey font-semibold text-lg leading-[22px] mb-2">Method</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->payment_method ?? $bookingDetails->customer_bank_name ?? '-' }}"
                                        class="w-full rounded-xl border border-patungan-border px-4 py-3 bg-white font-bold text-xl text-slate-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-patungan-black/20" />
                                </div>

                                {{-- Bank --}}
                                <div>
                                    <label class="block text-patungan-grey font-semibold text-lg leading-[22px] mb-2">Bank</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_name ?? '-' }}"
                                        class="w-full rounded-xl border border-patungan-border px-4 py-3 bg-white font-bold text-xl text-slate-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-patungan-black/20" />
                                </div>

                                {{-- Account Name --}}
                                <div>
                                    <label class="block text-patungan-grey font-semibold text-lg leading-[22px] mb-2">Account Name</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_account ?? '-' }}"
                                        class="w-full rounded-xl border border-patungan-border px-4 py-3 bg-white font-bold text-xl text-slate-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-patungan-black/20" />
                                </div>

                                {{-- Account Number --}}
                                <div class="lg:col-span-2">
                                    <label class="block text-patungan-grey font-semibold text-lg leading-[22px] mb-2">Account Number</label>
                                    <input type="text" readonly
                                        value="{{ $bookingDetails->customer_bank_number ?? '-' }}"
                                        class="w-full rounded-xl border border-patungan-border px-4 py-3 bg-white font-bold text-xl font-mono tracking-wide text-slate-900 leading-[25px] focus:outline-none focus:ring-2 focus:ring-patungan-black/20" />
                                </div>
                            </form>

                            <p class="text-sm text-slate-500">
                                Pastikan nama &amp; nomor rekening tujuan sesuai sebelum melakukan pembayaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Members --}}
        <div id="Member-Status" class="flex flex-col w-full max-w-[446px] rounded-[32px] overflow-hidden">
            <div class="relative flex items-center text-center px-6 pt-8 pb-16 -mb-8 bg-[linear-gradient(113.19deg,#E25520_0%,#A83279_100.41%)] overflow-hidden">
                <img src="{{asset('assets/images/backgrounds/header-lines-bg-small.svg')}}" class="absolute top-0 w-full h-full object-cover object-top" alt="background">
                <div class="relative w-full">
                    <p class="font-semibold text-xl leading-[25px] text-[#E2B9BB]">Your Booking Code:</p>
                    <p class="font-bold text-[32px] leading-10 text-white">{{ $bookingDetails->booking_trx_id }}</p>
                </div>
            </div>

            <div class="relative flex flex-col rounded-[32px] p-8 gap-6 bg-white">
                <h2 class="font-bold text-xl leading-[25px]">Group Member {{ $participants->count() }}/{{ $cap }}</h2>
                <hr class="border-patungan-border">

                <div class="flex flex-col gap-6">
                    @foreach ($participants as $p)
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 flex shrink-0 rounded-full overflow-hidden">
                            <img src="{{asset('assets/images/icons/member.svg')}}" class="w-full h-full object-cover" alt="icon">
                        </div>
                        <div class="flex flex-col gap-[6px]">
                            <p class="font-bold text-xl leading-[25px]">{{ $p->name ?? 'Member' }}</p>
                            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">
                                Joined {{ optional($p->created_at)->format('D, d M Y') }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                    {{-- Waiting placeholders (animasi halus) --}}
                    @for ($i = 0; $i < $remaining; $i++)
                        <div class="flex items-center gap-4" style="animation: pulseSoft 2.4s ease-in-out infinite;">
                        <div class="w-16 h-16 flex shrink-0 rounded-full overflow-hidden">
                            <img src="{{asset('assets/images/icons/waiting-member.svg')}}" class="w-full h-full object-cover" alt="icon">
                        </div>
                        <p class="font-semibold text-xl italic leading-[25px] text-patungan-grey">Waiting someone...</p>
                </div>
                @endfor
            </div>
        </div>
    </div>
    </div>

    @else
    {{-- =================== PRIVATE / NON-SHARING LAYOUT (UPGRADED) =================== --}}
    <div class="flex flex-col mb-20 gap-9">

        {{-- Accent Header: gradient + booking code + durasi/status --}}
        <div class="relative rounded-[32px] overflow-hidden border border-patungan-border">
            <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 p-8 text-white bg-[linear-gradient(113.19deg,#E25520_0%,#A83279_100.41%)]">
                <img src="{{asset('assets/images/backgrounds/header-lines-bg.svg')}}"
                    class="absolute inset-0 w-full h-full object-cover object-top opacity-40" alt="background">

                <div class="relative flex items-center gap-4">
                    <div class="w-[72px] h-[72px] rounded-2xl overflow-hidden bg-white/10 ring-1 ring-white/20 shrink-0">
                        @if($prod && $prod->photo)
                        <img src="{{ Storage::url($prod->photo) }}" class="w-full h-full object-contain" alt="logo">
                        @else
                        <img src="{{ asset('assets/images/icons/receipt-grey.svg') }}" class="w-full h-full object-contain invert-[.9]" alt="logo">
                        @endif
                    </div>
                    <div>
                        <p class="font-bold text-2xl leading-[28px]">{{ $prod->name ?? 'Produk' }}</p>
                        <p class="font-semibold text-white/90">
                            <span class="text-xl">Rp {{ number_format($perPerson, 0, ',', '.') }}</span>
                            <span class="font-bold">/bulan</span>
                        </p>
                    </div>
                </div>

                <div class="flex">

                    {{-- Booking Code (inline, no-float) --}}
                    <div class="inline-flex items-center gap-3 rounded-2xl pl-4 pr-2 py-2 bg-white/90 text-slate-900
                ring-1 ring-white/30 backdrop-blur shadow-sm">
                        <div class="leading-tight">
                            <p class="text-slate-600/80 text-[11px] uppercase tracking-wide">Your Booking Code</p>
                            <p id="booking-code"
                                class="font-bold text-base font-mono tracking-[0.14em]">{{ $bookingDetails->booking_trx_id }}</p>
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
                    <div class="flex items-center rounded-xl px-3 py-2 gap-2 bg-white/12 ring-1 ring-white/25 backdrop-blur">
                        <img src="{{asset('assets/images/icons/clock-white.svg')}}" class="w-5 flex shrink-0" alt="icon">
                        <p class="font-bold">{{ $durValue }} {{ $durUnit }}</p>
                    </div>


                    {{-- Status --}}
                    <span class="px-4 py-2 rounded-full bg-[#007B9D] text-white font-bold leading-5 shadow-sm">Success</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-9">

            {{-- Order Summary: rapi + aksen --}}
            <div class="flex flex-col rounded-[32px] p-8 gap-6 bg-white border border-patungan-border">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-xl leading-[25px]">Order Summary</h2>
                </div>
                <hr class="border-patungan-border">

                @php
                $subtotal = (int)($bookingDetails->total_amount ?? 0) - (int)($bookingDetails->total_tax_amount ?? 0);
                @endphp

                <dl class="divide-y divide-patungan-border">
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                            {{-- icon kalender inline agar tidak tergantung asset --}}
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="4" width="18" height="18" rx="3" stroke-width="1.6" />
                                <path d="M16 2v4M8 2v4M3 10h18" stroke-width="1.6" />
                            </svg>
                            Date
                        </dt>
                        <dd class="font-bold text-xl">{{ $createdAtStr }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M3 7h18M3 12h18M3 17h18" stroke-width="1.6" />
                            </svg>
                            Price
                        </dt>
                        <dd class="font-bold text-xl">Rp {{ number_format($perPerson, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="12" cy="12" r="9" stroke-width="1.6" />
                                <path d="M12 7v5l3 3" stroke-width="1.6" />
                            </svg>
                            Duration
                        </dt>
                        <dd class="font-bold text-xl">{{ $durValue }} {{ $durUnit }}</dd>
                    </div>
                </dl>

                {{-- Ringkasan biaya dengan aksen background --}}
                <div class="mt-4 rounded-2xl border border-patungan-border overflow-hidden">
                    <dl class="divide-y divide-patungan-border">
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-patungan-grey font-semibold">Subtotal</dt>
                            <dd class="font-bold text-lg">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-5 bg-patungan-bg-grey">
                            <dt class="font-bold text-lg">Total</dt>
                            <dd class="font-bold text-2xl text-patungan-red">Rp {{ number_format((int)$bookingDetails->total_amount, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Payment: rapi + profesional + aksen --}}
            <div class="flex flex-col rounded-[32px] p-8 gap-6 bg-white border border-patungan-border">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-xl leading-[25px]">Payment</h2>
                </div>
                <hr class="border-patungan-border">

                <div class="rounded-2xl border border-patungan-border overflow-hidden">
                    {{-- Header metode pembayaran dengan chip --}}
                    <div class="flex items-center justify-between p-4 bg-patungan-bg-grey">
                        <div class="flex items-center gap-2">
                            <span class="text-patungan-grey font-semibold">Method</span>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-white border border-patungan-border">
                                {{ $bookingDetails->payment_method ?? $bookingDetails->customer_bank_name }}
                            </span>
                        </div>
                    </div>

                    {{-- Detail rekening --}}
                    <dl class="divide-y divide-patungan-border">
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 10l9-6 9 6v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" stroke-width="1.6" />
                                </svg>
                                Bank
                            </dt>
                            <dd class="font-bold text-lg text-slate-900">{{ $bookingDetails->customer_bank_name }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 7h16M4 12h16M4 17h10" stroke-width="1.6" />
                                </svg>
                                Account Name
                            </dt>
                            <dd class="font-bold text-lg text-slate-900">{{ $bookingDetails->customer_bank_account }}</dd>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <dt class="text-patungan-grey font-semibold flex items-center gap-2">
                                <svg class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="5" width="18" height="14" rx="2" stroke-width="1.6" />
                                    <path d="M7 12h10" stroke-width="1.6" />
                                </svg>
                                Account Number
                            </dt>
                            <dd class="font-bold text-lg font-mono tracking-wide text-slate-900">{{ $bookingDetails->customer_bank_number }}</dd>
                        </div>
                    </dl>

                    {{-- Catatan --}}
                    <div class="p-4 bg-white">
                        <p class="text-sm text-slate-500">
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
<main class="flex flex-col h-full items-center justify-center px-16 py-16">
    <div class="flex flex-col gap-6 text-center">
        <div class="flex items-center justify-center gap-2">
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Home</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Pesanan Saya</p>
        </div>
        <h1 class="font-Grifter font-bold text-[32px] leading-[33px]">Detail Pesanan Kamu</h1>
    </div>
    <div class="flex flex-col w-full max-w-[762px] mt-6 rounded-[32px] overflow-hidden">
        <div class="relative flex flex-col justify-center px-6 pt-8 pb-16 gap-1 -mb-8 text-center bg-[linear-gradient(113.19deg,#E25520_0%,#A83279_100.41%)]">
            <img src="{{asset('assets/images/backgrounds/header-lines-bg.svg')}}" class="absolute w-full h-full object-cover object-top" alt="background">
            <p class="relative font-semibold text-xl leading-[25px] text-[#E2B9BB]">Your Booking Code:</p>
            <p class="relative font-bold text-[32px] leading-10 text-white">{{ $bookingDetails->booking_trx_id }}</p>
        </div>
        <div class="relative flex flex-col items-center rounded-[32px] p-[52px] gap-8 bg-white overflow-hidden">
            <div class="flex items-center w-fit rounded-full p-[12px_24px] gap-[6px] bg-patungan-yellow">
                <img src="{{asset('assets/images/icons/clock-white.svg')}}" class="w-6 flex shrink-0" alt="icon">
                <p class="font-bold text-lg leading-[22px] text-white">Status Booking Pending</p>
            </div>
            <div class="flex flex-col text-center gap-4">
                <p class="font-Grifter font-bold text-[32px] leading-[50px] text-[#161616]">Akses patungan tertunda</p>
                <p class="font-['Poppins'] font-medium leading-[25px] text-patungan-grey">Pesanan kamu sedang diproses.</p>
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