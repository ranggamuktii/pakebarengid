{{-- resources/views/profile/partials/subscriptions-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}

<div class="space-y-8">
    {{-- Enhanced header with subscription theme --}}
    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center">
                <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                    <path fill="currentColor" fill-rule="evenodd" d="M1.249 7.001a5.751 5.751 0 0 1 10.412-3.37l-.515.515A.5.5 0 0 0 11.5 5h2a.5.5 0 0 0 .5-.5v-2a.5.5 0 0 0-.854-.354l-.592.593A7.001 7.001 0 0 0 0 7a.625.625 0 1 0 1.25 0M7 2.875c.345 0 .625.28.625.625v.557a1.79 1.79 0 0 1 1.453 1.18a.625.625 0 1 1-1.178.416a.54.54 0 0 0-.511-.361h-.903a.416.416 0 0 0-.09.823l1.376.3a1.792 1.792 0 0 1-.147 3.528v.557a.625.625 0 1 1-1.25 0v-.557a1.79 1.79 0 0 1-1.453-1.18a.625.625 0 1 1 1.178-.416a.54.54 0 0 0 .511.361h.778a.542.542 0 0 0 .116-1.071L6.13 7.336a1.666 1.666 0 0 1 .245-3.29V3.5c0-.345.28-.625.625-.625M.309 11.962A.5.5 0 0 1 0 11.5v-2A.5.5 0 0 1 .5 9h2a.5.5 0 0 1 .354.854l-.515.514a5.751 5.751 0 0 0 10.412-3.37a.625.625 0 1 1 1.25.001a7.001 7.001 0 0 1-12.555 4.262l-.592.593a.5.5 0 0 1-.545.108" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold font-Grifter mb-2">Langganan Saya</h1>
                <p class="text-white/80 text-lg">Kelola semua langganan dan pembayaran Anda</p>
            </div>
        </div>
    </div>

    {{-- Daftar langganan (lebih jelas & mudah dipindai) --}}
    <div class="bg-white rounded-3xl border border-patungan-border shadow-sm overflow-hidden">
        @if(isset($subscriptions) && $subscriptions->count())
        <div class="p-6 sm:p-8">

            {{-- Controls: filter status + jumlah --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div class="inline-flex items-center rounded-xl border border-patungan-border overflow-hidden">
                    <button type="button" class="sub-filter px-3 py-2 text-sm font-semibold bg-patungan-bg-grey/70"
                        data-filter="all">Semua</button>
                    <button type="button" class="sub-filter px-3 py-2 text-sm font-semibold hover:bg-patungan-bg-grey/50"
                        data-filter="paid">Lunas</button>
                    <button type="button" class="sub-filter px-3 py-2 text-sm font-semibold hover:bg-patungan-bg-grey/50"
                        data-filter="unpaid">Belum Lunas</button>
                </div>
                <span class="text-sm text-patungan-grey">{{ $subscriptions->count() }} langganan</span>
            </div>

            <div class="space-y-5">
                @foreach($subscriptions as $s)
                @php
                $isPaid = (bool)($s->is_paid ?? false);
                $statusCl = $isPaid ? 'bg-patungan-green/10 text-patungan-green' : 'bg-patungan-grey/10 text-patungan-grey';
                $dotCl = $isPaid ? 'bg-patungan-green' : 'bg-patungan-grey';

                $hasGroup = !empty($s->group);
                $joined = $hasGroup ? (int)($s->group->participant_count ?? 0) : 0;
                $cap = $hasGroup ? max(1, (int)($s->group->max_capacity ?? 1)) : 1;
                $pct = $hasGroup ? min(100, round(($joined / max($cap,1)) * 100)) : 0;

                // Aman dari null
                $latestMessage = optional(optional($s->group)->groupMessages)->first();
                @endphp

                <article
                    class="subscription-card group rounded-2xl border border-patungan-border bg-white px-5 py-5 sm:px-6 sm:py-6 hover:shadow-lg transition-all duration-200"
                    data-status="{{ $isPaid ? 'paid' : 'unpaid' }}">

                    {{-- BARIS ATAS: Produk + TRX + Durasi | Harga + Status --}}
                    <div class="grid gap-4 md:grid-cols-[1fr_auto] md:items-start">
                        <div class="min-w-0">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-patungan-green/20 to-patungan-green/10 rounded-xl grid place-items-center flex-shrink-0">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-lg sm:text-xl font-bold text-patungan-black font-Grifter truncate">
                                        {{ $s->product_name ?? 'Produk' }}
                                    </h3>

                                    {{-- META: TRX (copy) • Durasi --}}
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-patungan-grey">
                                        <div class="inline-flex items-center gap-2 rounded-lg px-2.5 py-1 bg-patungan-bg-grey/80">
                                            <span class="font-medium">TRX:</span>
                                            <code id="trx-{{ $loop->index }}" class="font-mono tracking-wide text-patungan-black">{{ $s->booking_trx_id }}</code>
                                            <button type="button"
                                                class="js-copy rounded-md border border-patungan-border/70 px-1.5 py-0.5 text-[12px] hover:bg-white active:scale-95"
                                                aria-label="Salin TRX"
                                                data-copy-target="#trx-{{ $loop->index }}">
                                                Salin
                                            </button>
                                        </div>

                                        @if(!empty($s->duration))
                                        <span class="flex items-center gap-1">
                                            <svg class="w-4 h-4 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <circle cx="12" cy="12" r="10" stroke-width="2" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                                            </svg>
                                            {{ $s->duration }} bulan
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <p class="text-xl sm:text-2xl font-bold text-patungan-black font-Grifter">
                                Rp {{ number_format($s->total_amount, 0, ',', '.') }}
                            </p>
                            <span class="mt-2 inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs sm:text-sm font-semibold {{ $statusCl }}">
                                <span class="w-2 h-2 rounded-full {{ $dotCl }}"></span>
                                {{ $isPaid ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </div>
                    </div>

                    {{-- BARIS BAWAH (opsional jika ada grup): Progress + Sisa/Penuh + Pesan terakhir + CTA --}}
                    @if($hasGroup)
                    <div class="mt-4 rounded-xl border border-patungan-border/60 p-4 bg-patungan-bg-grey/40">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                            <p class="font-semibold text-patungan-black">
                                Grup: {{ $joined }}/{{ $cap }} anggota
                            </p>
                            @if($joined >= $cap)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Penuh</span>
                            @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Tersisa {{ $cap - $joined }} kursi
                            </span>
                            @endif
                        </div>
                        <div class="mt-2 h-2 w-full rounded-full bg-white/70 overflow-hidden">
                            <div class="h-full rounded-full bg-patungan-green transition-all" style="width: {{ $pct }}%"></div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                            {{-- Pesan terakhir (satu baris, aman dari null) --}}
                            <p class="text-sm text-patungan-grey line-clamp-1">
                                @if($latestMessage)
                                “{{ \Illuminate\Support\Str::limit($latestMessage->message, 80) }}”
                                <span class="text-xs">— {{ optional($latestMessage->created_at)->diffForHumans() }}</span>
                                @else
                                Belum ada pesan
                                @endif
                            </p>

                            {{-- CTA: Chat Admin / cek booking details --}}
                            <form method="POST" action="{{ route('front.check_booking_details') }}" class="inline-block">
                                @csrf
                                <input type="hidden" name="booking_trx_id" value="{{ $s->booking_trx_id }}">
                                <input type="hidden" name="phone" value="{{ $s->phone }}">
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-patungan-green text-white px-4 py-2 font-semibold hover:bg-patungan-green/90 transition-colors">
                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10z" />
                                    </svg>
                                    Chat Admin
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </article>

                @if(!$loop->last)
                <div class="border-t border-patungan-border/50"></div>
                @endif
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($subscriptions->hasPages())
            <div class="mt-8 pt-6 border-t border-patungan-border">
                <div class="flex justify-center">
                    {{ $subscriptions->appends(['tab' => 'subscriptions'])->links() }}
                </div>
            </div>
            @endif
        </div>
        @else
        {{-- Empty state --}}
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-patungan-grey/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-patungan-grey" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-patungan-black font-Grifter mb-2">Belum Ada Langganan</h3>
            <p class="text-patungan-grey mb-6 max-w-md mx-auto">Anda belum memiliki langganan aktif. Mulai berlangganan untuk menikmati layanan kami.</p>
            <button class="inline-flex items-center gap-2 bg-patungan-green text-white px-6 py-3 rounded-2xl font-semibold hover:bg-patungan-green/90 transition-colors duration-200">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Mulai Berlangganan
            </button>
        </div>
        @endif
    </div>
</div>

@push('after-scripts')
<script>
    // Copy TRX
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.js-copy');
        if (!btn) return;
        const target = document.querySelector(btn.dataset.copyTarget);
        if (!target) return;
        const text = (target.textContent || '').trim();
        if (!text) return;
        (navigator.clipboard?.writeText(text) || Promise.reject()).then(() => {
            const old = btn.textContent;
            btn.textContent = 'Tersalin';
            setTimeout(() => {
                btn.textContent = old;
            }, 1200);
        });
    }, {
        passive: true
    });

    // Filter status
    (function() {
        const buttons = Array.from(document.querySelectorAll('.sub-filter'));
        const cards = Array.from(document.querySelectorAll('.subscription-card'));

        function setActive(btn) {
            buttons.forEach(b => b.classList.remove('bg-patungan-bg-grey/70'));
            btn.classList.add('bg-patungan-bg-grey/70');
        }
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                setActive(btn);
                const f = btn.dataset.filter;
                cards.forEach(c => {
                    const st = c.dataset.status;
                    c.style.display = (f === 'all' || f === st) ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush