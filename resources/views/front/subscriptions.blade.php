@extends('layouts.master')

@section('content')
<X-navbar />

<main class="w-full max-w-[1280px] mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-[#161616] mb-6">Langganan Saya</h1>

    <div class="rounded-[18px] border border-patungan-border bg-white p-6">
        @if ($subscriptions->isEmpty())
        <p class="text-patungan-grey">Belum ada riwayat langganan.</p>
        @else
        <div class="space-y-4">
            @foreach ($subscriptions as $s)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[#161616] font-medium">{{ $s->product_name ?? 'Produk' }}</p>
                    <p class="text-patungan-grey text-sm">TRX: {{ $s->booking_trx_id }}</p>
                    <p class="text-patungan-grey text-sm">Durasi: {{ $s->duration }} bulan</p>
                </div>
                <div class="text-right">
                    <p class="text-[#161616] font-semibold">Rp {{ number_format($s->total_amount, 0, ',', '.') }}</p>
                    <p class="text-sm {{ $s->is_paid ? 'text-[#059669]' : 'text-patungan-grey' }}">
                        {{ $s->is_paid ? 'Lunas' : 'Belum Lunas' }}
                    </p>
                </div>
            </div>
            @if (!$loop->last)
            <div class="h-px border border-patungan-border/70"></div>
            @endif
            @endforeach
        </div>

        <div class="mt-6">
            {{ $subscriptions->links() }}
        </div>
        @endif
    </div>
</main>
@endsection