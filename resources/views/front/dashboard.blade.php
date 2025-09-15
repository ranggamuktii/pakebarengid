@extends('layouts.master')
@section('content')
@include('front.partials.dashboard-content')
<X-navbar />
<main class="w-full mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-patungan-violet my-4">Dashboard</h1>
    <section class="grid grid-cols-2 gap-8">
        <div class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-patungan-violet my-4">Ringkasan Akun</h2>
            <p class="text-patungan-grey">Nama: {{ auth()->user()->name }}</p>
            <p class="text-patungan-grey">Email: {{ auth()->user()->email }}</p>
        </div>
        <div class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-patungan-violet my-4">Statistik</h2>
            <ul class="text-patungan-grey">
                <li>Total Pesanan: <span class="font-semibold text-patungan-violet">{{ $total }}</span></li>
                <li>Sudah Dibayar: <span class="font-semibold text-patungan-violet">{{ $paid }}</span></li>
                <li>Belum Dibayar: <span class="font-semibold text-patungan-violet">{{ $unpaid }}</span></li>
                <li>Jumlah Grup Bergabung: <span class="font-semibold text-patungan-violet">{{ $groups }}</span></li>
            </ul>
        </div>
    </section>
    <section class="mt-6">
        <h2 class="text-lg font-semibold text-patungan-violet my-4">Pesanan Terbaru</h2>
        <div class="rounded-xl border border-patungan-border bg-white p-6"> @if ($recent->isEmpty()) <p class="text-patungan-grey">Belum ada pesanan.</p> @else <div class=""> @foreach ($recent as $row) <div class="flex items-center justify-between">
                    <div>
                        <p class="text-patungan-violet font-medium">{{ $row->product_name ?? 'Produk' }}</p>
                        <p class="text-patungan-grey">TRX: {{ $row->booking_trx_id }}</p>
                    </div>
                    <div class="">
                        <p class="text-patungan-violet font-semibold">Rp {{ number_format($row->total_amount, 0, ',', '.') }}</p>
                        <p class="{{ $row->is_paid ? 'text-patungan-green' : 'text-patungan-grey' }}"> {{ $row->is_paid ? 'Lunas' : 'Menunggu Pembayaran/Verifikasi' }} </p>
                    </div>
                </div> @if (!$loop->last) <div class="border border-patungan-border"></div> @endif @endforeach </div> @endif </div>
    </section>
</main>
@endsection