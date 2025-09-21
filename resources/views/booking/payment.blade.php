@extends('layouts.master')

@section('content')

<x-navbar />

<main class="flex flex-col w-full max-w-[1280px] mx-auto px-16 gap-9 mt-16">
    {{-- Breadcrumb + Title --}}
    <div class="flex flex-col gap-6">
        <div class="flex items-center gap-2">
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Home</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">{{ $product->name }}</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Checkout</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-black">Payment Details</p>
        </div>
        <h1 class="font-Grifter font-bold text-[32px] leading-[33px]">Payment Details</h1>
    </div>

    <div class="flex gap-9 mb-20">
        {{-- Product Info Card (kiri) --}}
        <div id="Product-Info" class="product-card flex flex-col w-[368px] h-fit shrink-0 rounded-[32px] overflow-hidden bg-white">
            <div class="w-full h-[180px] flex shrink-0 bg-[#D9D9D9]">
                <img src="{{ Storage::url($product->thumbnail) }}" class="w-full h-full object-cover" alt="thumbnails">
            </div>
            <div class="flex flex-col p-6 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-[62px] h-[62px] flex shrink-0 rounded-xl overflow-hidden">
                        <img src="{{ Storage::url($product->photo) }}" class="w-full h-full object-contain object-center" alt="icon">
                    </div>
                    <div>
                        <p class="font-bold text-xl leading-[25px]">{{ $product->name }}</p>
                        <div class="flex items-center gap-[2px] mt-[2px]">
                            <img src="{{ asset('assets/images/icons/Star.svg') }}" class="w-6 flex shrink-0" alt="icon">
                            <p class="font-bold text-lg leading-[22px]">4.9</p>
                            <p class="font-semibold leading-[20px] text-patungan-grey">(2120 Reviews)</p>
                        </div>
                    </div>
                </div>

                {{-- Ringkas harga pilihan user (pakai snapshot session) --}}
                <div class="flex flex-col rounded-3xl border border-patungan-border p-4 gap-4">
                    <div class="flex items-center justify-between">
                        <p class="font-extrabold text-2xl leading-[30px]">
                            Rp {{ number_format((int)($booking['price'] ?? 0), 0, ',', '.') }}
                            @if(!empty($package) && empty($package->is_private))
                            <span class="font-semibold text-lg leading-[22px] text-patungan-grey">/person</span>
                            @endif
                        </p>
                        <div class="flex items-center rounded-lg p-2 gap-1 bg-patungan-red/10">
                            <img src="{{ asset('assets/images/icons/clock-red.svg') }}" class="w-6 flex shrink-0" alt="icon">
                            <p class="font-bold leading-5 text-patungan-red">
                                {{ (int)($booking['duration_value'] ?? $booking['duration'] ?? 0) }} {{ $booking['duration_unit'] ?? 'month' }}
                            </p>
                        </div>
                    </div>

                    @if(!empty($package) && empty($package->is_private))
                    <div class="flex items-center justify-between">
                        <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Group Capacity</p>
                        <p class="font-bold text-xl leading-[25px]">{{ (int)($booking['seats'] ?? $package->seats ?? 1) }}</p>
                    </div>
                    @endif

                    <hr class="border-patungan-border">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-[18px] flex shrink-0" alt="icon">
                        <p class="font-medium text-lg leading-[22px] text-patungan-grey">Garansi akun</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pembayaran (Grouped Dropdown + Cards) -->
        <form id="payment-form" enctype="multipart/form-data" method="POST" action="{{ route('front.payment_store') }}" class="flex flex-col w-full rounded-[32px] overflow-hidden">
            @csrf

            <!-- Hidden Inputs -->
            <input type="hidden" name="product_package_detail_id" value="{{ $booking['product_package_detail_id'] ?? '' }}">
            <input type="hidden" name="product_package_id" value="{{ $booking['product_package_id'] ?? '' }}">
            <input type="hidden" name="product_id" value="{{ $booking['product_id'] ?? $product->id }}">
            <input type="hidden" name="payment_method" id="payment_method">
            <input type="hidden" name="customer_bank_name" id="customer_bank_name">

            @php
            // Redirect ke halaman detail produk jika pembayaran (QRIS) kedaluwarsa
            try {
            $detailRedirect = route('front.details', $product->slug);
            } catch (\Throwable $e) {
            $detailRedirect = url('/');
            }

            $ph = 'https://placehold.co/600x400';

            $groups = [
            [
            'key' => 'qris',
            'title' => 'QRIS (Semua bank & e-wallet)',
            'items' => [
            ['id' => 'qris', 'label' => 'QRIS', 'subtitle' => 'Pindai & bayar cepat', 'img' => $ph],
            ],
            ],
            [
            'key' => 'va',
            'title' => 'Virtual Account (Bank Transfer)',
            'items' => [
            ['id' => 'va_bca', 'label' => 'BCA VA', 'subtitle' => 'Bank Transfer', 'img' => asset('assets/images/logos/bca.svg')],
            ['id' => 'va_bri', 'label' => 'BRI VA', 'subtitle' => 'Bank Transfer', 'img' => asset('assets/images/logos/bri.svg')],
            ['id' => 'va_bni', 'label' => 'BNI VA', 'subtitle' => 'Bank Transfer', 'img' => asset('assets/images/logos/bni.svg')],
            ['id' => 'va_mandiri', 'label' => 'Mandiri VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_cimb', 'label' => 'CIMB Niaga VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_permata', 'label' => 'Permata VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_maybank', 'label' => 'Maybank VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_megasyariah', 'label' => 'Bank Mega/ Syariah VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_btn', 'label' => 'BTN VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ['id' => 'va_danamon', 'label' => 'Danamon VA', 'subtitle' => 'Bank Transfer', 'img' => $ph],
            ],
            ],
            [
            'key' => 'ewallet',
            'title' => 'e-Wallet',
            'items' => [
            ['id' => 'ew_gopay', 'label' => 'GoPay', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ['id' => 'ew_ovo', 'label' => 'OVO', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ['id' => 'ew_dana', 'label' => 'DANA', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ['id' => 'ew_shopeepay', 'label' => 'ShopeePay', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ['id' => 'ew_linkaja', 'label' => 'LinkAja', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ['id' => 'ew_sakuku', 'label' => 'Sakuku', 'subtitle' => 'e-Wallet', 'img' => $ph],
            ],
            ],
            [
            'key' => 'minimarket',
            'title' => 'Minimarket',
            'items' => [
            ['id' => 'mm_indomaret', 'label' => 'Indomaret', 'subtitle' => 'Bayar di kasir', 'img' => $ph],
            ['id' => 'mm_alfamart', 'label' => 'Alfamart', 'subtitle' => 'Bayar di kasir', 'img' => $ph],
            ],
            ],
            ];
            @endphp

            <div class="flex flex-col rounded-[32px] p-8 gap-8 overflow-hidden bg-white">
                <!-- Pilih Metode Pembayaran (Grouped Accordions) -->
                <div class="flex flex-col gap-5">
                    <h2 class="font-bold text-xl leading-[25px]">Pilih Metode Pembayaran</h2>

                    <div id="payment-accordions" class="space-y-3">
                        @foreach ($groups as $g)
                        <div class="payment-group rounded-2xl bg-white shadow-sm">
                            <button type="button" class="group-header w-full flex items-center justify-between px-5 py-4 rounded-2xl hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3">
                                    @switch($g['key'])
                                    @case('qris')
                                    <svg class="w-9 h-9 p-2 rounded-xl text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="3" width="7" height="7" rx="2" stroke-width="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="2" stroke-width="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="2" stroke-width="1.5" />
                                        <path d="M14 14h7v7h-7z" stroke-width="1.5" />
                                        <path d="M16.5 16.5h2v2h-2z" stroke-width="1.5" />
                                    </svg>
                                    @break
                                    @case('va')
                                    <svg class="w-9 h-9 p-2 rounded-xl text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="2" y="5" width="20" height="14" rx="2" stroke-width="1.5" />
                                        <path d="M2 10h20" stroke-width="1.5" />
                                        <rect x="6" y="13" width="6" height="3" rx="0.5" stroke-width="1.5" />
                                    </svg>
                                    @break
                                    @case('ewallet')
                                    <svg class="w-9 h-9 p-2 rounded-xl text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="6" width="18" height="12" rx="2" stroke-width="1.5" />
                                        <path d="M15 12h4v4h-4z" stroke-width="1.5" />
                                        <path d="M7 9h6" stroke-width="1.5" />
                                    </svg>
                                    @break
                                    @case('minimarket')
                                    <svg class="w-9 h-9 p-2 rounded-xl text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path d="M3 10l2-5h14l2 5v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-9z" stroke-width="1.5" />
                                        <path d="M3 10h18" stroke-width="1.5" />
                                        <rect x="7" y="14" width="4" height="5" rx="0.5" stroke-width="1.5" />
                                        <rect x="13" y="14" width="4" height="5" rx="0.5" stroke-width="1.5" />
                                    </svg>
                                    @break
                                    @default
                                    <svg class="w-9 h-9 p-2 rounded-xl text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <circle cx="12" cy="12" r="9" stroke-width="1.5" />
                                    </svg>
                                    @endswitch
                                    <span class="font-medium text-lg text-slate-800">{{ $g['title'] }}</span>
                                </div>
                                <svg class="w-4 h-4 arrow transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div class="group-body hidden px-5 pb-5">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach ($g['items'] as $it)
                                    <label class="pay-card relative cursor-pointer rounded-2xl bg-white shadow-sm ring-1 ring-transparent p-4 flex items-center gap-4 transition-transform duration-200 hover:scale-[1.01] hover:shadow-md active:scale-[0.99]"
                                        data-method="{{ $it['id'] }}" tabindex="0">
                                        <div class="w-12 h-12 shrink-0 rounded-xl overflow-hidden flex items-center justify-center">
                                            <img src="{{ $it['img'] }}" alt="{{ $it['label'] }}" class="w-10 h-10 object-contain">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold leading-6 text-slate-800 truncate">{{ $it['label'] }}</p>
                                            <p class="text-sm text-slate-600 truncate">{{ $it['subtitle'] }}</p>
                                        </div>
                                        <div class="ml-auto">
                                            <span class="checkmark hidden items-center justify-center w-6 h-6 rounded-full bg-patungan-orange text-white"></span>
                                        </div>
                                        <span class="active-ring pointer-events-none absolute inset-0 rounded-2xl hidden ring-2 ring-patungan-orange shadow-lg"></span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @php
                $seats = (int)($booking['seats'] ?? 1);
                $perPerson = (int)($booking['price_per_person'] ?? $booking['price'] ?? 0);
                // Tentukan sharing via $package; fallback seats>1
                $isSharing = isset($package) ? empty($package->is_private) : ($seats > 1);
                $originalPrice = $isSharing ? ($perPerson * max($seats,1)) : $perPerson;

                $ppn = (int)($booking['total_ppn'] ?? 0); // ikuti snapshot
                $total = (int)($booking['total_amount'] ?? ($perPerson + $ppn));
                @endphp

                <!-- Rincian Harga -->
                <div class="flex flex-col gap-5">
                    <h2 class="font-bold text-xl leading-[25px]">Rincian Harga</h2>
                    <div class="flex flex-col rounded-3xl p-6 gap-6 shadow-sm bg-white">
                        <div class="flex items-center justify-between py-3">
                            @if(empty($package))
                            <span class="text-gray-600 font-medium">Harga</span>
                            @elseif(!empty($package) && empty($package->is_private))
                            <span class="text-gray-600 font-medium">Harga Asli</span>
                            @endif
                            <span class="font-semibold text-slate-900">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                        </div>

                        @if(!empty($package) && empty($package->is_private))
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Harga Patungan</span>
                            <span class="font-semibold">Rp {{ number_format($perPerson, 0, ',', '.') }} <span class="text-sm font-medium text-gray-500">/ Orang</span></span>
                        </div>
                        @endif

                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Durasi</span>
                            <span class="font-semibold">
                                {{ (int)($booking['duration_value'] ?? $booking['duration'] ?? 0) }}
                                {{ $booking['duration_unit'] ?? 'bulan' }}
                            </span>
                        </div>

                        @if(!empty($package) && empty($package->is_private))
                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">Jumlah Orang</span>
                            <span class="font-semibold">{{ (int)($booking['seats'] ?? $package->seats ?? 1) }}</span>
                        </div>
                        @endif

                        <div class="flex justify-between">
                            <span class="text-gray-600 font-medium">PPN 11%</span>
                            <span class="font-semibold">
                                Rp {{ number_format((int)($booking['total_ppn'] ?? 0), 0, ',', '.') }}
                            </span>
                        </div>

                        <hr class="border-slate-100">
                        <div class="flex justify-between">
                            <span class="font-semibold text-lg text-gray-700">Total</span>
                            <span class="font-bold text-lg text-patungan-red">
                                Rp {{ number_format((int)($booking['total_amount'] ?? ($booking['price'] ?? 0)), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button id="btn-submit" type="submit" disabled
                    class="flex items-center justify-center gap-2 h-[60px] px-6 rounded-full font-bold text-lg transition
                       text-white bg-slate-300 cursor-not-allowed
                       enabled:bg-patungan-orange enabled:hover:bg-orange-600 enabled:cursor-pointer">
                    Bayar Sekarang
                </button>
            </div>

            <!-- QRIS MODAL (muncul setelah klik Bayar saat metode=QRIS) -->
            <div id="qris-modal" class="fixed inset-0 z-50 hidden" data-redirect="{{ $detailRedirect }}">
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-black/50"></div>

                <!-- Dialog -->
                <div class="relative mx-auto my-6 w-[92%] sm:w-[520px] bg-white rounded-2xl shadow-2xl overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                        <h3 class="font-semibold text-lg">QRIS Pembayaran</h3>
                        <button type="button" id="qris-close" class="w-9 h-9 rounded-full hover:bg-slate-100 flex items-center justify-center">✕</button>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="rounded-2xl bg-slate-50 p-4 flex items-center justify-center">
                            <img id="qris-image"
                                src="https://placehold.co/600x400"
                                alt="QRIS Code"
                                class="w-[280px] h-[280px] object-contain select-none"
                                draggable="false">
                        </div>

                        <p class="text-sm text-slate-500 text-center">
                            Scan QR ini dengan aplikasi bank / e-wallet kamu.
                        </p>

                        <!-- Countdown -->
                        <div class="text-center">
                            <p class="text-sm text-slate-600">Selesaikan pembayaran dalam</p>
                            <p id="qris-countdown" class="font-bold text-xl text-patungan-red">15:00</p>
                        </div>

                        <div class="flex items-center justify-center gap-3 pt-2">
                            <a id="qris-download"
                                href="https://placehold.co/1200x1200?text=QRIS"
                                download="qris-{{ $product->id ?? 'pakebareng' }}.png"
                                class="inline-flex items-center gap-2 rounded-full px-5 h-[44px] bg-patungan-orange text-white font-semibold hover:bg-orange-600 transition">
                                Download QR
                            </a>
                            <button type="button" id="qris-close-2"
                                class="inline-flex items-center gap-2 rounded-full px-5 h-[44px] bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</main>

@endsection

@push('after-scripts')
<script src="{{ asset('js/nav-tab.js') }}"></script>
<script src="{{ asset('js/accordion.js') }}"></script>
<script src="{{ asset('js/copy.js') }}"></script>
<script src="{{ asset('js/file-upload.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== Accordions (dropdown kelompok) =====
        const groups = document.querySelectorAll('#payment-accordions .payment-group');
        groups.forEach(g => {
            const header = g.querySelector('.group-header');
            const body = g.querySelector('.group-body');
            const arrow = g.querySelector('.arrow');
            header.addEventListener('click', () => {
                const isOpen = !body.classList.contains('hidden');
                // Tutup semua
                groups.forEach(x => {
                    x.querySelector('.group-body').classList.add('hidden');
                    x.querySelector('.arrow').classList.remove('rotate-180');
                });
                // Buka jika sebelumnya tertutup
                if (!isOpen) {
                    body.classList.remove('hidden');
                    arrow.classList.add('rotate-180');
                }
            });
        });

        // ===== Pilih Metode (satu card aktif untuk semua kelompok) =====
        const payCards = document.querySelectorAll('.pay-card');
        const methodInput = document.getElementById('payment_method');
        const bankNameInput = document.getElementById('customer_bank_name');
        const submitBtn = document.getElementById('btn-submit');

        const bankMap = {
            qris: 'QRIS',
            va_bca: 'BCA',
            va_bri: 'BRI',
            va_bni: 'BNI',
            va_mandiri: 'Mandiri',
            va_cimb: 'CIMB Niaga',
            va_permata: 'Permata',
            va_maybank: 'Maybank',
            va_megasyariah: 'Bank Mega/Syariah',
            va_btn: 'BTN',
            va_danamon: 'Danamon',
            ew_gopay: 'GoPay',
            ew_ovo: 'OVO',
            ew_dana: 'DANA',
            ew_shopeepay: 'ShopeePay',
            ew_linkaja: 'LinkAja',
            ew_sakuku: 'Sakuku',
            mm_indomaret: 'Indomaret',
            mm_alfamart: 'Alfamart'
        };

        function clearActive() {
            payCards.forEach(c => {
                c.querySelector('.active-ring').classList.add('hidden');
                c.querySelector('.checkmark').classList.add('hidden');
                c.classList.remove('scale-[1.01]');
            });
        }

        payCards.forEach(card => {
            card.addEventListener('click', () => {
                const id = card.getAttribute('data-method');
                clearActive();
                card.querySelector('.active-ring').classList.remove('hidden');
                card.querySelector('.checkmark').classList.remove('hidden');
                methodInput.value = id;
                bankNameInput.value = bankMap[id] ?? id.toUpperCase();
                submitBtn.disabled = false;
            });
            // Keyboard accessibility
            card.addEventListener('keydown', (ev) => {
                if (ev.key === 'Enter' || ev.key === ' ') {
                    ev.preventDefault();
                    card.click();
                }
            });
        });

        // ===== QRIS Modal & Countdown (15 menit) =====
        const modal = document.getElementById('qris-modal');
        const closeBtns = [document.getElementById('qris-close'), document.getElementById('qris-close-2')];
        const countdownEl = document.getElementById('qris-countdown');
        let countdownTimer = null;
        let deadline = null;

        function startCountdown(minutes = 15) {
            deadline = Date.now() + minutes * 60 * 1000;
            tick(); // update langsung
            countdownTimer = setInterval(tick, 1000);
        }

        function pad(n) {
            return n.toString().padStart(2, '0');
        }

        function tick() {
            const remain = Math.max(0, deadline - Date.now());
            const m = Math.floor(remain / 60000);
            const s = Math.floor((remain % 60000) / 1000);
            countdownEl.textContent = `${pad(m)}:${pad(s)}`;

            if (remain <= 0) {
                clearInterval(countdownTimer);
                // Expired → redirect ke detail
                const redirectTo = modal.getAttribute('data-redirect') || '/';
                window.location.assign(redirectTo + (redirectTo.includes('?') ? '&' : '?') + 'payment=expired');
            }
        }

        function openQris() {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            startCountdown(15);
        }

        function closeQris() {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            if (countdownTimer) clearInterval(countdownTimer);
        }
        closeBtns.forEach(btn => btn && btn.addEventListener('click', closeQris));
        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target === modal.firstElementChild) {
                closeQris();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeQris();
            }
        });

        // ===== Submit behavior: QRIS → tampilkan modal; selain itu → kirim form biasa =====
        const form = document.getElementById('payment-form');
        form.addEventListener('submit', function(e) {
            const method = methodInput.value;
            if (!method) return; // biarkan HTML5 handle disabled

            if (method === 'qris') {
                // Tampilkan modal terlebih dahulu (klik "Bayar Sekarang" = mulai proses bayar)
                e.preventDefault();
                openQris();
                // NOTE:
                // Jika perlu membuat transaksi & generate QR di backend lebih dulu,
                // lakukan fetch/AJAX di sini, set src #qris-image dari response, dst.
            }
            // else: lanjutkan submit normal (VA/E-Wallet/Minimarket)
        });
    });
</script>
@endpush