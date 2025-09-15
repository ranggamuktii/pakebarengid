@extends('layouts.master')
@section('content')

@include('front.partials.subscriptions-content')
<X-navbar />

<main class="w-full mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-patungan-violet my-4">Langganan Saya</h1>
    <div class="rounded-xl border border-patungan-border bg-white p-6"> @if ($subscriptions->isEmpty()) <p class="text-patungan-grey">Belum ada riwayat langganan.</p> @else <div class=""> @foreach ($subscriptions as $s) <div class="flex items-center justify-between">
                <div>
                    <p class="text-patungan-violet font-medium">{{ $s->product_name ?? 'Produk' }}</p>
                    <p class="text-patungan-grey">TRX: {{ $s->booking_trx_id }}</p>
                    <p class="text-patungan-grey">Durasi: {{ $s->duration }} bulan</p>
                </div>
                <div class="">
                    <p class="text-patungan-violet font-semibold">Rp {{ number_format($s->total_amount, 0, ',', '.') }}</p>
                    <p class="{{ $s->is_paid ? 'text-patungan-green' : 'text-patungan-grey' }}"> {{ $s->is_paid ? 'Lunas' : 'Belum Lunas' }} </p>
                </div>
            </div> @if (!$loop->last) <div class="border border-patungan-border"></div> @endif @endforeach </div>
        <div class="mt-6"> {{ $subscriptions->links() }} </div> @endif
    </div>
</main>
@endsection