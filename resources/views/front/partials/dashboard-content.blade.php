@extends('layouts.master')
@section('content')
<main class="w-full mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-patungan-violet my-4">Dashboard</h1>

    <section class="grid grid-cols-2 gap-8">
        {{-- Info Akun --}}
        <div class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-patungan-violet my-4">Ringkasan Akun</h2>
            <p class="text-patungan-grey">Nama: {{ auth()->user()->name }}</p>
            <p class="text-patungan-grey">Email: {{ auth()->user()->email }}</p>
        </div>

        {{-- Statistik --}}
        <div class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-patungan-violet my-4">Statistik</h2>
            <ul class="text-patungan-grey">
                <li>Total Pesanan:
                    <span class="font-semibold text-patungan-violet">{{ $total ?? 0 }}</span>
                </li>
                <li>Sudah Dibayar:
                    <span class="font-semibold text-patungan-violet">{{ $paid ?? 0 }}</span>
                </li>
                <li>Belum Dibayar:
                    <span class="font-semibold text-patungan-violet">{{ $unpaid ?? 0 }}</span>
                </li>
                <li>Grup Saya:
                    <span class="font-semibold text-patungan-violet">{{ $groups ?? 0 }}</span>
                </li>
            </ul>
        </div>
    </section>

    {{-- Riwayat Terbaru --}}
    <section class="mt-6">
        <div class="rounded-xl border border-patungan-border bg-white p-6">
            <h2 class="text-lg font-semibold text-patungan-violet my-4">Aktivitas Terbaru</h2>

            @if(!empty($recent) && count($recent))
            <div class="flex flex-col gap-4">
                @foreach($recent as $r)
                <div>
                    <p class="text-patungan-violet font-medium">{{ $r->product_name ?? 'Produk' }}</p>
                    <p class="text-patungan-grey">TRX: {{ $r->booking_trx_id }}</p>
                    <p class="text-patungan-grey">
                        Total: Rp {{ number_format($r->total_amount ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="{{ ($r->is_paid ?? false) ? 'text-patungan-green' : 'text-patungan-grey' }}">
                        {{ ($r->is_paid ?? false) ? 'Lunas' : 'Belum Lunas' }}
                    </p>
                </div>

                @if(!$loop->last)
                <div class="border border-patungan-border"></div>
                @endif
                @endforeach
            </div>
            @else
            <p class="text-patungan-grey">Belum ada aktivitas terbaru.</p>
            @endif
        </div>
    </section>
</main>
@endsection