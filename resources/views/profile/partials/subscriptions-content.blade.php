{{-- resources/views/front/partials/subscriptions-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}
<main class="w-full mx-auto px-16 mt-16">
    <h1 class="text-2xl font-bold text-patungan-violet my-4">Langganan Saya</h1>

    <div class="rounded-xl border border-patungan-border bg-white p-6">
        @if(isset($subscriptions) && $subscriptions->count())
            <div class="flex flex-col gap-4">
                @foreach($subscriptions as $s)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-patungan-violet font-medium">{{ $s->product_name ?? 'Produk' }}</p>
                            <p class="text-patungan-grey">TRX: {{ $s->booking_trx_id }}</p>
                            @if(!empty($s->duration))
                                <p class="text-patungan-grey">Durasi: {{ $s->duration }} bulan</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-patungan-violet font-semibold">
                                Rp {{ number_format($s->total_amount, 0, ',', '.') }}
                            </p>
                            <p class="{{ $s->is_paid ? 'text-patungan-green' : 'text-patungan-grey' }}">
                                {{ $s->is_paid ? 'Lunas' : 'Belum Lunas' }}
                            </p>
                        </div>
                    </div>

                    @if(!$loop->last)
                        <div class="border border-patungan-border"></div>
                    @endif
                @endforeach
            </div>

            <div class="mt-6">
                {{-- pakai appends jika perlu tab --}}
                {{ $subscriptions->appends(['tab' => 'subscriptions'])->links() }}
            </div>
        @else
            <p class="text-patungan-grey">Belum ada langganan.</p>
        @endif
    </div>
</main>
