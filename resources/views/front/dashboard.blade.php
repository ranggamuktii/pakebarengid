@extends('layouts.master')

@section('content')

<X-navbar />

<main class="w-full max-w-[1280px] mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-[#161616] mb-6">Dashboard</h1>

    <section class="grid grid-cols-2 gap-8">
        <div class="rounded-[18px] border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-[#161616] mb-4">Ringkasan Akun</h2>
            <p class="text-patungan-grey">Nama: {{ auth()->user()->name }}</p>
            <p class="text-patungan-grey">Email: {{ auth()->user()->email }}</p>
        </div>

        <div class="rounded-[18px] border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-[#161616] mb-4">Statistik</h2>
            <ul class="text-patungan-grey space-y-2">
                <li>Total Pesanan: <span class="font-semibold text-[#161616]">{{ $total }}</span></li>
                <li>Sudah Dibayar: <span class="font-semibold text-[#161616]">{{ $paid }}</span></li>
                <li>Belum Dibayar: <span class="font-semibold text-[#161616]">{{ $unpaid }}</span></li>
                <li>Jumlah Grup Bergabung: <span class="font-semibold text-[#161616]">{{ $groups }}</span></li>
            </ul>
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-lg font-semibold text-[#161616] mb-4">Pesanan Terbaru</h2>
        <div class="rounded-[18px] border border-patungan-border bg-white p-6">
            @if ($recent->isEmpty())
            <p class="text-patungan-grey">Belum ada pesanan.</p>
            @else
            <div class="space-y-4">
                @foreach ($recent as $row)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[#161616] font-medium">{{ $row->product_name ?? 'Produk' }}</p>
                        <p class="text-patungan-grey text-sm">TRX: {{ $row->booking_trx_id }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[#161616] font-semibold">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</p>
                        <p class="text-sm {{ $row->is_paid ? 'text-[#059669]' : 'text-patungan-grey' }}">
                            {{ $row->is_paid ? 'Lunas' : 'Menunggu Pembayaran/Verifikasi' }}
                        </p>
                    </div>
                </div>
                @if (!$loop->last)
                <div class="h-px border border-patungan-border/70"></div>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </section>
</main>
@endsection