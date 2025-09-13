@extends('layouts.master')


@section('content')
<main class="max-w-[960px] mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-4">Status Pembayaran</h1>
    <div class="p-4 rounded-xl border bg-white shadow-patungan">
        <p class="mb-2">Subscription: <span class="font-semibold">#{{ $payment->product_subscription_id }}</span></p>
        <p class="mb-2">Jumlah: <span class="font-semibold">Rp {{ number_format($payment->amount,0,',','.') }}</span></p>
        <p class="mb-4">Status: <span class="font-semibold capitalize text-patungan-orange">{{ $payment->status->value }}</span></p>
        @if($payment->status->value === 'paid')
        <p class="text-green-600 font-medium">Pembayaran berhasil. Anda akan ditempatkan ke grup secara otomatis.</p>
        @elseif($payment->status->value === 'pending')
        <p>Menunggu konfirmasi pembayaran...</p>
        @elseif($payment->status->value === 'expired')
        <p class="text-red-600">Pembayaran kedaluwarsa. Silakan ulangi.</p>
        @else
        <p class="text-red-600">Pembayaran gagal. Silakan coba lagi.</p>
        @endif
    </div>
</main>
@endsection