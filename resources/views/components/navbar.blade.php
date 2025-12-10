@php
// --- LOGIC KUPON PROMO (AUTO LOAD) ---
if (!isset($promoCoupon) || !$promoCoupon) {
$promoCoupon = \App\Models\Coupon::where('is_active', true)
->where('is_featured', true)
->where(function ($q) {
$q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
    })
    ->where(function ($q) {
    $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
    })
    ->orderBy('created_at', 'desc')
    ->first();
    }

    // --- 1. LOGIC AUTH ---
    $isAuth = auth()->check();
    $user = auth()->user();
    $initials = '';
    if ($isAuth) {
    $name = trim($user->name ?? '');
    if ($name !== '') {
    $parts = preg_split('/\s+/', $name);
    $initials = strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
    } else {
    $initials = strtoupper(mb_substr($user->email ?? 'U', 0, 1));
    }
    }
    $palette = ['#007B9D', '#FF7A00', '#4F46E5', '#059669', '#EF4444', '#0EA5E9'];
    $color = $isAuth ? $palette[abs(crc32($user->email ?? 'u')) % count($palette)] : '#007B9D';
    $displayName = $isAuth ? trim($user->name ?? '') : '';
    if ($displayName === '') {
    $displayName = $isAuth ? (explode('@', $user->email ?? 'Akun Saya')[0] ?: 'Akun Saya') : 'Akun Saya';
    }

    // --- 2. LOGIC KUPON DINAMIS ---
    // $promoCoupon sekarang DIKIRIM dari controller, tidak perlu query ulang di Blade

    // --- 3. LOGIC TIMER ---
    // Banner promo tampil jika ada $promoCoupon. Timer hanya jika ends_at ada dan belum expired.
    $targetTimestamp = null;
    $showPromoBanner = false;
    if (isset($promoCoupon) && $promoCoupon) {
    if ($promoCoupon->ends_at) {
    $now = now()->timezone(config('app.timezone'));
    $endsAt = $promoCoupon->ends_at instanceof \Carbon\Carbon ? $promoCoupon->ends_at : \Carbon\Carbon::parse($promoCoupon->ends_at);
    $showPromoBanner = $now->lessThanOrEqualTo($endsAt);
    $targetTimestamp = $endsAt->timestamp;
    } else {
    $showPromoBanner = true;
    }
    }
    @endphp

    {{--
    SPACER
--}}
    <div class="h-36 md:h-40"></div>

    {{--
    WRAPPER HEADER (FIXED)
--}}
    <header class="fixed top-0 left-0 z-50 w-full">

        {{-- === BAGIAN PROMO BAR (DINAMIS) === --}}
        @if ($promoCoupon && $showPromoBanner)
        <div id="promo-banner" data-target-ts="{{ $targetTimestamp ? $targetTimestamp * 1000 : '' }}"
            data-has-expiry="{{ $promoCoupon->ends_at ? '1' : '0' }}"
            class="bg-[#0F082D] text-white border-b border-indigo-900 relative z-50 transition-all duration-300">

            <div class="max-w-[1280px] mx-auto px-4 md:px-9 py-2.5 sm:py-0">
                {{-- Flex Container --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-4 sm:h-[50px]">

                    {{-- KIRI: Info Diskon --}}
                    <div
                        class="flex items-center gap-2.5 text-center sm:text-left justify-center sm:justify-start w-full sm:w-auto">
                        <span
                            class="bg-red-500 text-white text-[9px] sm:text-[10px] font-black px-1.5 py-0.5 rounded shadow-sm tracking-wider uppercase shrink-0 transform -rotate-2">
                            {{ $promoCoupon->feature_badge ?: 'PROMO' }}
                        </span>
                        <p class="text-xs sm:text-sm font-medium leading-tight truncate">
                            Dapatkan
                            @if ($promoCoupon->type == 'percent')
                            <span class="font-bold text-yellow-300">Diskon {{ (int) $promoCoupon->value }}%</span>
                            @else
                            <span class="font-bold text-yellow-300">Potongan Rp
                                {{ number_format($promoCoupon->value, 0, ',', '.') }}</span>
                            @endif
                            <span class="opacity-80 mx-0.5">untuk</span>
                            <span class="font-semibold text-white border-b border-white/20 pb-0.5">
                                {{ $promoCoupon->is_global ? 'Semua Aplikasi' : 'Aplikasi Pilihan' }}
                            </span>
                        </p>
                    </div>

                    {{-- KANAN: Timer & Kode --}}
                    <div class="flex items-center gap-3 sm:gap-5 justify-center sm:justify-end w-full sm:w-auto">

                        {{-- Timer --}}
                        <div class="flex items-center gap-1.5 text-xs font-mono text-yellow-300/90 tracking-wide">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            @if ($promoCoupon->max_uses)
                            <span>Sisa {{ max(0, $promoCoupon->max_uses - $promoCoupon->usage_count) }}</span>
                            @elseif ($promoCoupon->ends_at)
                            <span id="promo-timer">00:00:00</span>
                            @endif
                        </div>

                        <div class="h-3 w-px bg-white/20"></div>

                        {{-- Box Kode Kupon (INTERAKTIF) --}}
                        {{-- Min-w diset agar ukuran tombol stabil saat teks berubah --}}
                        <button type="button" onclick="copyPromoCode(this, '{{ $promoCoupon->code }}')"
                            class="group relative flex items-center justify-center bg-green-500/10 border border-green-500/50 hover:bg-green-500 hover:border-green-500 rounded px-3 py-1.5 transition-all duration-200 cursor-pointer active:scale-95 select-none min-w-[120px]">

                            {{-- STATE 1: Default (Tampil Awal) --}}
                            <div
                                class="promo-default flex items-center gap-2 transition-all duration-200 group-hover:opacity-100">
                                <span
                                    class="text-[10px] uppercase text-green-400 group-hover:text-green-100 font-semibold tracking-wider">KODE:</span>
                                <span
                                    class="text-xs sm:text-sm font-bold text-white tracking-widest">{{ $promoCoupon->code }}</span>
                                <svg class="w-3.5 h-3.5 text-green-400 group-hover:text-white transition-colors"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2">
                                        <path
                                            d="M8 4v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7.242a2 2 0 0 0-.602-1.43L16.083 2.57A2 2 0 0 0 14.685 2H10a2 2 0 0 0-2 2" />
                                        <path d="M16 18v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h2" />
                                    </g>
                                </svg>
                            </div>

                            {{-- STATE 2: Success (Tampil Saat Diklik) --}}
                            <div class="promo-success absolute inset-0 hidden items-center justify-center gap-1.5">
                                <span class="text-xs font-bold text-white tracking-wide">TERSALIN</span>
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>

                        </button>

                    </div>
                </div>
            </div>
        </div>
        @endif
        {{-- === END PROMO BAR === --}}

        {{-- === NAVBAR ORIGINAL === --}}
        <nav class="w-full bg-white shadow-[0px_5px_5px_0px_rgba(12,15,36,0.03)] relative z-40">
            <div class="flex items-center justify-between max-w-[1280px] mx-auto h-20 md:h-24 px-4 md:px-9">
                <a href="{{ route('front.index') }}" class="shrink-0">
                    <img src="{{ asset('assets/images/logos/logo.svg') }}" class="h-5 md:h-8" alt="logo">
                </a>

                <ul class="items-center hidden gap-8 lg:flex">
                    <li>
                        <a href="{{ url('/#Products') }}"
                            class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Layanan</a>
                    </li>
                    <li class="h-5 border-l-2 border-patungan-border"></li>
                    <li>
                        <a href="{{ url('/#How-It-Works') }}"
                            class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Cara
                            Pesan</a>
                    </li>
                    <li class="h-5 border-l-2 border-patungan-border"></li>
                    <li>
                        <a href="{{ url('/#Happy-Customer') }}"
                            class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Testimoni</a>
                    </li>
                    <li class="h-5 border-l-2 border-patungan-border"></li>
                    <li>
                        <a href="{{ url('/#FAQ') }}"
                            class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">FAQ</a>
                    </li>
                </ul>

                <div class="flex items-center gap-3 md:gap-6">
                    @guest
                    <div class="items-center hidden gap-6 lg:flex">
                        <a href="{{ route('oauth.google.redirect') }}"
                            class="flex items-center justify-center rounded-full border border-patungan-border bg-white h-[60px] px-6 hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                            <img src="{{ asset('assets/images/icons/google.svg') }}" alt="Google" class="w-5 h-5 mr-2.5" aria-hidden="true">
                            <span class="font-bold text-[#161616]">Masuk dengan Google</span>
                        </a>
                    </div>
                    @endguest

                    @auth
                    {{-- Profile Button Mobile - Tampil di mobile, hidden di desktop --}}
                    <div class="flex items-center lg:hidden">
                        @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-full object-cover border-2 border-patungan-border">
                        @else
                        <div class="flex items-center justify-center w-9 h-9 rounded-full border-2 border-patungan-border" style="background-color: {{ $color }};">
                            <span class="text-sm font-bold text-white select-none">{{ $initials }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Profile Button Desktop - Hidden di mobile, tampil di desktop --}}
                    <div class="relative hidden lg:block">
                        <button id="profile-button" type="button"
                            class="flex items-center gap-3 px-3 py-2 transition-all duration-300 ease-in-out border-2 rounded-full border-patungan-border hover:border-patungan-green/40 hover:bg-gray-50/50 hover:scale-[1.02] hover:shadow-md hover:shadow-patungan-green/10 cursor-pointer"
                            aria-haspopup="menu" aria-expanded="false">
                            @if($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-8 h-8 rounded-full object-cover">
                            @else
                            <div class="flex items-center justify-center w-8 h-8 rounded-full" style="background-color: {{ $color }};">
                                <span class="text-sm font-bold text-white select-none">{{ $initials }}</span>
                            </div>
                            @endif
                            <span class="font-semibold text-patungan-black pr-1">{{ $displayName }}</span>
                        </button>

                        <div id="profile-menu"
                            class="absolute top-full right-0 mt-3 w-[222px] bg-white rounded-xl border border-patungan-border shadow-lg overflow-hidden z-20 transition-all duration-200">
                            <div class="p-2">
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-3 px-3 py-2 mt-1 transition-colors rounded-lg text-patungan-grey hover:bg-gray-50 hover:text-patungan-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-semibold truncate max-w-[160px]">{{ $displayName }}</span>
                                </a>
                                <a href="{{ route('subscriptions.index') }}"
                                    class="flex items-center gap-3 px-3 py-2 mt-1 transition-colors rounded-lg text-patungan-grey hover:bg-gray-50 hover:text-patungan-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <span class="font-semibold">Pesanan Saya</span>
                                </a>

                                <div class="my-2 border-t border-patungan-border"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full gap-3 px-3 py-2 cursor-pointer transition-colors rounded-lg text-patungan-grey hover:bg-red-50 hover:text-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span class="font-semibold">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endauth

                    <button id="nav-hamburger" type="button"
                        class="flex items-center justify-center w-12 h-12 transition-colors duration-200 rounded-full lg:hidden hover:bg-gray-100"
                        aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open menu</span>
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="#161616" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <div id="mobile-menu" class="fixed inset-0 z-40 transition-all duration-300 transform lg:hidden">
        <div class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>
        <div class="relative w-full p-6 transition-transform duration-300 transform bg-white shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <span class="font-bold text-lg text-[#161616]">Menu</span>
                <button id="nav-close" type="button"
                    class="flex items-center justify-center w-10 h-10 transition-colors border rounded-full border-patungan-border hover:border-patungan-orange"
                    aria-label="Close menu">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M6 6l12 12M18 6l-12 12" stroke="#161616" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-col mb-6 space-y-1">
                <a href="{{ url('/#Products') }}"
                    class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Layanan</a>
                <a href="{{ url('/#How-It-Works') }}"
                    class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">Cara
                    Pesan</a>
                <a href="{{ url('/#Happy-Customer') }}"
                    class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">Testimoni</a>
                <a href="{{ url('/#FAQ') }}"
                    class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">FAQ</a>
            </div>
            <div class="my-4 border-t border-patungan-border/30"></div>

            @guest
            <div class="flex flex-col space-y-3">
                <a href="{{ route('oauth.google.redirect') }}"
                    class="flex items-center justify-center rounded-full h-14 font-bold text-lg text-white transition-all duration-300 bg-patungan-orange hover:bg-opacity-90">
                    <img src="{{ asset('assets/images/icons/google.svg') }}" alt="Google" class="w-5 h-5 mr-2.5" aria-hidden="true">
                    Masuk dengan Google
                </a>
            </div>
            @endguest

            @auth
            <div class="flex flex-col space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-3 font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">
                    @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-6 h-6 rounded-full object-cover">
                    @else
                    <div class="flex items-center justify-center w-6 h-6 rounded-full" style="background-color: {{ $color }};">
                        <span class="text-sm font-bold text-white select-none">{{ $initials }}</span>
                    </div>
                    @endif
                    <span>{{ $displayName }}</span>
                </a>
                <a href="{{ route('subscriptions.index') }}"
                    class="block px-4 py-3 font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Pesanan
                    Saya</a>

                <div class="my-2 border-t border-patungan-border/30"></div>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit"
                        class="w-full px-4 py-3 cursor-pointer font-semibold text-left transition-colors rounded-lg text-patungan-grey hover:text-red-600 hover:bg-red-50">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </div>

    @push('after-styles')
    <style>
        #profile-menu,
        #mobile-menu {
            opacity: 0;
            visibility: hidden;
            transform: scale(0.95) translateY(-10px);
        }

        #profile-menu[data-open="true"],
        #mobile-menu[data-open="true"] {
            opacity: 1;
            visibility: visible;
            transform: scale(1) translateY(0);
        }

        #mobile-menu {
            transform: translateY(-100%);
        }

        #mobile-menu[data-open="true"] {
            transform: translateY(0);
        }
    </style>
    @endpush

    @push('after-scripts')
    <script>
        function copyPromoCode(btn, code) {
            // 1. Salin ke clipboard
            navigator.clipboard.writeText(code).then(() => {

                // 2. Ambil elemen child
                const defaultState = btn.querySelector('.promo-default');
                const successState = btn.querySelector('.promo-success');

                // 3. Ubah Tampilan: Sembunyikan default, munculkan success
                // Kita gunakan class opacity-0 agar transisi halus jika mau, tapi hidden lebih safe untuk layout
                defaultState.classList.add('opacity-0', 'invisible');
                successState.classList.remove('hidden');
                successState.classList.add('flex');

                // Ubah background button jadi solid hijau seketika (visual feedback)
                btn.classList.add('bg-green-500', 'border-green-500');
                btn.classList.remove('bg-green-500/10', 'border-green-500/50');

                // 4. Balikkan ke semula setelah 2 detik
                setTimeout(() => {
                    defaultState.classList.remove('opacity-0', 'invisible');
                    successState.classList.add('hidden');
                    successState.classList.remove('flex');

                    // Reset background style
                    btn.classList.remove('bg-green-500', 'border-green-500');
                    btn.classList.add('bg-green-500/10', 'border-green-500/50');
                }, 2000);

            }).catch(err => {
                console.error('Gagal menyalin', err);
            });
        }
        document.addEventListener('DOMContentLoaded', () => {
            // --- TIMER LOGIC ---
            const promoBanner = document.getElementById('promo-banner');
            const targetTime = promoBanner ? Number(promoBanner.dataset.targetTs || '0') : 0;
            const hasHardExpiry = promoBanner ? promoBanner.dataset.hasExpiry === '1' : false;
            const timerEl = document.getElementById('promo-timer');


            if (timerEl && targetTime > 0) {
                const updateTimer = () => {
                    const now = new Date().getTime();
                    const distance = targetTime - now;

                    // Jika waktu habis
                    if (distance < 0) {
                        timerEl.innerText = "00:00:00";
                        if (hasHardExpiry && promoBanner) {
                            promoBanner.remove();
                        }
                        clearInterval(timerInterval);
                        return;
                    }

                    // Kalkulasi hari, jam, menit, detik
                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    // Format output: jika ada hari, tampilkan hari
                    let timeStr = '';
                    if (days > 0) {
                        timeStr = `${days} hari ${hours < 10 ? "0" + hours : hours}:${minutes < 10 ? "0" + minutes : minutes}:${seconds < 10 ? "0" + seconds : seconds}`;
                    } else {
                        timeStr = `${hours < 10 ? "0" + hours : hours}:${minutes < 10 ? "0" + minutes : minutes}:${seconds < 10 ? "0" + seconds : seconds}`;
                    }
                    timerEl.innerText = timeStr;
                };

                // Update setiap 1 detik
                const timerInterval = setInterval(updateTimer, 1000);
                updateTimer(); // Jalankan langsung biar ga nunggu 1 detik
            }

            // --- MENU LOGIC (Original) ---
            const profileBtn = document.getElementById('profile-button');
            const profileMenu = document.getElementById('profile-menu');
            const burgerBtn = document.getElementById('nav-hamburger');
            const closeBtn = document.getElementById('nav-close');
            const mobileMenu = document.getElementById('mobile-menu');

            // Helper
            const toggleMenu = (element, forceOpen = null) => {
                if (!element) return;
                const isOpen = forceOpen !== null ? forceOpen : !element.hasAttribute('data-open');
                const triggerBtn = document.querySelector(
                    `[aria-controls="${element.id}"], [aria-haspopup="menu"]`);
                if (isOpen) {
                    element.setAttribute('data-open', 'true');
                    if (triggerBtn) triggerBtn.setAttribute('aria-expanded', 'true');
                } else {
                    element.removeAttribute('data-open');
                    if (triggerBtn) triggerBtn.setAttribute('aria-expanded', 'false');
                }
                if (element.id === 'mobile-menu') {
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                }
            };

            // Listeners
            if (profileBtn) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleMenu(profileMenu);
                    if (mobileMenu.hasAttribute('data-open')) toggleMenu(mobileMenu, false);
                });
            }
            if (burgerBtn) {
                burgerBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleMenu(mobileMenu);
                    if (profileMenu && profileMenu.hasAttribute('data-open')) toggleMenu(profileMenu,
                        false);
                });
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', () => toggleMenu(mobileMenu, false));
            }
            if (mobileMenu) {
                const mobileMenuLinks = mobileMenu.querySelectorAll('a[href^="#"]');
                mobileMenuLinks.forEach(link => {
                    link.addEventListener('click', () => toggleMenu(mobileMenu, false));
                });
            }
            document.addEventListener('click', (e) => {
                if (profileMenu && profileMenu.hasAttribute('data-open') && !profileMenu.contains(e
                        .target) && !profileBtn.contains(e.target)) {
                    toggleMenu(profileMenu, false);
                }
                if (mobileMenu.hasAttribute('data-open') && e.target === mobileMenu.firstElementChild) {
                    toggleMenu(mobileMenu, false);
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (profileMenu) toggleMenu(profileMenu, false);
                    if (mobileMenu) toggleMenu(mobileMenu, false);
                }
            });
        });
    </script>
    @endpush