@extends('layouts.master')

@section('content')
<x-navbar />

<main class="flex flex-col w-full max-w-[1280px] mx-auto px-6 md:px-16 gap-12 mt-16 mb-24">
    {{-- Breadcrumb + Title --}}
    <div class="flex flex-col gap-4">
        <div class="flex items-center gap-2 text-patungan-grey text-sm">
            <span class="font-semibold">Beranda</span>
            <span class="font-semibold">></span>
            <span class="font-semibold">Checkout</span>
            <span class="font-semibold">></span>
            <span class="font-semibold text-patungan-black">Pembayaran QRIS</span>
        </div>
        <h1 class="font-Grifter font-bold text-3xl text-patungan-black">Pembayaran QRIS</h1>
    </div>

    {{-- QR Code Card --}}
    <div class="w-full max-w-2xl mx-auto bg-white rounded-3xl p-8 border border-patungan-border flex flex-col items-center gap-6">
        <h2 class="font-bold text-xl text-center text-patungan-black">Pindai QR Code untuk Membayar</h2>

        {{-- QR Image --}}
        <div class="w-64 h-64 rounded-xl overflow-hidden bg-gray-100 flex items-center justify-center">
            @if(!empty($qrisUrl))
            <img src="{{ $qrisUrl }}" alt="Kode QR QRIS" class="object-contain w-full h-full">
            @else
            <p class="text-gray-400">Kode QR tidak tersedia.</p>
            @endif
        </div>

        {{-- Price --}}
        <p class="text-center text-lg font-bold text-patungan-green">
            Rp {{ number_format((int)($amount ?? 0), 0, ',', '.') }}
        </p>

        <div class="text-center text-sm text-gray-500">
            <p>Gunakan aplikasi pembayaran apapun yang mendukung QRIS untuk menyelesaikan transaksi.</p>
            <p class="mt-1">Pembayaran akan diverifikasi secara otomatis.</p>
        </div>

        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-full bg-patungan-orange text-white font-bold px-6 py-3 text-sm hover:bg-patungan-orange/80 transition">Kembali ke Beranda</a>
    </div>
</main>
@endsection