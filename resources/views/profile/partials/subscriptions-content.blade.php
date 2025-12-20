{{-- resources/views/profile/partials/subscriptions-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}

<div class="space-y-8">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16 opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12 opacity-50"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold font-Grifter mb-1">Pesanan Sewa Saya</h1>
                <p class="text-white/80 text-base sm:text-lg">Kelola semua transaksi dan penyewaan peralatan Anda di sini.</p>
            </div>
        </div>
    </div>

    {{-- Daftar pesanan sewa --}}
    <div class="bg-white rounded-3xl border border-patungan-border shadow-sm overflow-hidden">
        @if(isset($subscriptions) && $subscriptions->isNotEmpty())
        <div class="p-4 sm:p-6 lg:p-8">

            {{-- Controls: filter status --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="inline-flex items-center rounded-xl border border-patungan-border p-1 bg-gray-50 text-sm font-semibold">
                    <button type="button" class="sub-filter px-3 py-1.5 rounded-lg transition-colors" data-filter="all">Semua</button>
                    <button type="button" class="sub-filter px-3 py-1.5 rounded-lg transition-colors" data-filter="paid">Lunas</button>
                    <button type="button" class="sub-filter px-3 py-1.5 rounded-lg transition-colors" data-filter="unpaid">Belum Lunas</button>
                    <button type="button" class="sub-filter px-3 py-1.5 rounded-lg transition-colors" data-filter="expired">Expired</button>
                    <button type="button" class="sub-filter px-3 py-1.5 rounded-lg transition-colors" data-filter="cancelled">Dibatalkan</button>
                </div>
                <span class="text-sm text-patungan-grey font-medium">{{ $subscriptions->count() }} pesanan sewa ditemukan</span>
            </div>

            <div class="space-y-4" id="subscription-list">
                @foreach($subscriptions as $s)
                @php
                // TASK-001 FIX: Hierarchical status checking - Cancelled > Paid > Expired > Unpaid
                $status = 'unpaid';
                $statusText = 'Belum Lunas';
                $statusClasses = 'bg-yellow-100 text-yellow-800';

                // Priority 1: Check if cancelled
                if (!empty($s->status) && $s->status == 'cancelled') {
                $status = 'cancelled';
                $statusText = 'Dibatalkan';
                $statusClasses = 'bg-red-100 text-red-800';
                }
                // Priority 2: Check if paid (either is_paid flag or status field)
                elseif ($s->is_paid || (!empty($s->status) && $s->status == 'paid')) {
                $status = 'paid';
                $statusText = 'Lunas';
                $statusClasses = 'bg-green-100 text-green-800';
                }
                // Priority 3: Check if QRIS expired (unpaid + qris_expires_at < now)
                    elseif (!$s->is_paid && $s->qris_expires_at && now()->isAfter($s->qris_expires_at)) {
                    $status = 'expired';
                    $statusText = 'Expired';
                    $statusClasses = 'bg-red-100 text-red-800';
                    }
                    // Priority 4: Everything else is unpaid (default)
                    @endphp <form method="POST" action="{{ route('front.check_booking_details') }}"
                        class="subscription-card group"
                        data-status="{{ $status }}">
                        @csrf
                        <input type="hidden" name="booking_trx_id" value="{{ $s->booking_trx_id }}">
                        <input type="hidden" name="phone" value="{{ $s->phone ?? auth()->user()->phone }}">

                        <button type="submit" class="w-full text-left rounded-2xl border border-patungan-border bg-white hover:border-patungan-green hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-patungan-green/50 transition-all duration-300 group-hover:-translate-y-1 overflow-hidden p-0">
                            {{-- Bagian Atas: No Pesanan & Status --}}
                            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-2 px-4 py-3 sm:px-5 bg-slate-50 border-b border-patungan-border">
                                <div class="flex flex-col items-start gap-2">
                                    <span class="text-sm font-semibold text-patungan-grey">No Pesanan:</span>
                                    <span class="text-sm font-bold text-patungan-black">{{ $s->booking_trx_id }}</span>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="text-xs font-bold px-3 py-1.5 rounded-full {{ $statusClasses }}">{{ $statusText }}</span>
                                    @if($status === 'unpaid')
                                    <span class="text-xs text-patungan-grey italic">Klik untuk cek status</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Bagian Bawah: Detail Produk dengan Ikon --}}
                            <div class="flex items-center justify-between gap-4 p-4 sm:p-5">
                                <div class="flex-grow min-w-0 space-y-[4px]">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-patungan-grey flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path fill="currentColor" d="M22 3H2v6h1v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9h1zM4 5h16v2H4zm15 15H5V9h14zM9 11h6a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2" />
                                        </svg>
                                        <p class="font-bold text-base sm:text-lg text-patungan-black truncate" title="{{ $s->product->name ?? 'Produk' }}">{{ $s->product->name ?? 'Produk' }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-patungan-grey flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M403.29 32H280.36a14.46 14.46 0 0 0-10.2 4.2L24.4 281.9a28.85 28.85 0 0 0 0 40.7l117 117a28.86 28.86 0 0 0 40.71 0L427.8 194a14.46 14.46 0 0 0 4.2-10.2v-123A28.66 28.66 0 0 0 403.29 32" />
                                            <path fill="currentColor" d="M352 144a32 32 0 1 1 32-32a32 32 0 0 1-32 32" />
                                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="m230 480l262-262a13.8 13.8 0 0 0 4-10V80" />
                                        </svg>
                                        <p class="text-sm sm:text-base text-patungan-grey font-medium">Rp {{ number_format($s->total_amount, 0, ',', '.') }} / {{ $s->duration }} Bulan</p>
                                    </div>
                                </div>

                                <div class="">
                                    <img loading="lazy" class="max-h-[39px] lg:max-h-[35px]" src="{{ asset('assets/images/logos/' . Str::slug($s->product->name ?? '') . '.png') }}"
                                        alt="{{ Str::lower($s->product->name ?? '') }}">
                                </div>
                            </div>
                        </button>
                    </form>
                    @endforeach
            </div>

            {{-- Pagination --}}
            @if($subscriptions->hasPages())
            <div class="mt-8 pt-6 border-t border-patungan-border">
                {{ $subscriptions->appends(['tab' => 'subscriptions'])->links() }}
            </div>
            @endif
        </div>
        @else
        {{-- Empty state --}}
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-patungan-grey/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-patungan-grey/60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3.375m-3.375 2.25h10.5m-10.5 2.25h10.5m4.5-16.5a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5h16.5a1.5 1.5 0 001.5-1.5V6z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-patungan-black font-Grifter mb-2">Belum Ada Pesanan Sewa</h3>
            <p class="text-patungan-grey mb-6 max-w-md mx-auto">Anda belum melakukan transaksi apapun. Ayo mulai menyewa peralatan sekarang!</p>
            <a href="{{ route('front.index') }}#Products" class="inline-flex items-center gap-2 bg-patungan-green text-white px-6 py-3 rounded-xl font-semibold hover:bg-patungan-green/90 transition-colors duration-200">
                Lihat Semua Produk
            </a>
        </div>
        @endif
    </div>
</div>

@push('after-scripts')
{{-- Script tidak perlu diubah, sudah kompatibel --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter status
        const filterContainer = document.querySelector('.sub-filter')?.parentElement;
        if (filterContainer) {
            const buttons = Array.from(filterContainer.querySelectorAll('.sub-filter'));
            const cards = Array.from(document.querySelectorAll('.subscription-card'));
            const activeClasses = ['bg-patungan-green', 'text-white'];
            const inactiveClasses = ['hover:bg-gray-200'];

            function applyFilter(filterValue) {
                cards.forEach(card => {
                    const cardStatus = card.dataset.status;
                    const shouldShow = (filterValue === 'all' || filterValue === cardStatus);
                    card.style.display = shouldShow ? '' : 'none';
                });
            }

            function setActiveButton(activeBtn) {
                buttons.forEach(btn => {
                    btn.classList.remove(...activeClasses);
                    btn.classList.add(...inactiveClasses);
                });
                activeBtn.classList.add(...activeClasses);
                activeBtn.classList.remove(...inactiveClasses);
            }

            buttons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const filter = btn.dataset.filter;
                    setActiveButton(btn);
                    applyFilter(filter);
                });
            });

            const initialActive = buttons[0];
            if (initialActive) {
                setActiveButton(initialActive);
                applyFilter(initialActive.dataset.filter);
            }
        }
    });
</script>
@endpush