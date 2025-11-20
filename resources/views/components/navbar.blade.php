@php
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
@endphp

{{-- 
    SPACER
    Untuk mencegah konten tertutup header fixed. 
--}}
<div class="h-36 md:h-40"></div>

{{-- 
    WRAPPER HEADER (FIXED)
--}}
<header class="fixed top-0 left-0 z-50 w-full">

    {{-- === BAGIAN PROMO BAR (BARU - BUTTON HIJAU) === --}}
    <div class="bg-[#0F082D] text-white border-b border-indigo-900 relative z-50">
        <div class="max-w-[1280px] mx-auto px-4 md:px-9">
            <div class="flex items-center justify-between h-14">

                <div class="flex items-center gap-4">
                    <div
                        class="hidden md:block transform -rotate-2 bg-pink-500 text-white text-[10px] font-black px-2 py-1 shadow-sm tracking-wide">
                        TODAY'S SALE
                    </div>

                    <div class="text-sm font-medium">
                        <span class="font-bold text-pink-400 md:text-white">Promo UPSKILL</span>
                        harga kelas menjadi <span class="font-bold">69rb</span>
                        <span class="hidden ml-1 text-xs text-gray-300 lg:inline">
                            Gunakan kode promo <span class="font-bold text-white">UPSKILL</span>
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="items-center hidden gap-2 text-sm font-medium md:flex">
                        <div class="bg-green-500 rounded-full p-0.5">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span>Akses Selamanya</span>
                    </div>

                    <a href="#"
                        class="bg-green-500 hover:bg-green-600 text-white text-xs sm:text-sm font-bold py-1.5 px-5 rounded-full transition shadow-lg shadow-green-500/30">
                        Ambil Promo
                    </a>
                </div>

            </div>
        </div>
    </div>
    {{-- === END PROMO BAR === --}}

    {{-- === NAVBAR ORIGINAL === --}}
    <nav class="w-full bg-white shadow-[0px_10px_30px_0px_rgba(12,15,36,0.05)] relative z-40">
        <div class="flex items-center justify-between max-w-[1280px] mx-auto h-20 md:h-24 px-4 md:px-9">
            <a href="{{ route('front.index') }}" class="shrink-0">
                <img src="{{ asset('assets/images/logos/logo.svg') }}" class="h-5 md:h-8" alt="logo">
            </a>

            <ul class="items-center hidden gap-8 lg:flex">
                <li>
                    <a href="#"
                        class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Layanan</a>
                </li>
                <li class="h-5 border-l-2 border-patungan-border"></li>
                <li>
                    <a href="#How-It-Works"
                        class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Cara
                        Pesan</a>
                </li>
                <li class="h-5 border-l-2 border-patungan-border"></li>
                <li>
                    <a href="#Happy-Customer"
                        class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">Testimoni</a>
                </li>
                <li class="h-5 border-l-2 border-patungan-border"></li>
                <li>
                    <a href="#FAQ"
                        class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-green">FAQ</a>
                </li>
            </ul>

            <div class="flex items-center gap-3 md:gap-6">
                @guest
                    <div class="items-center hidden gap-6 lg:flex">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                                class="text-lg font-semibold transition-colors text-patungan-grey hover:text-patungan-black">Masuk</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="flex items-center justify-center rounded-full border border-patungan-border bg-white h-[60px] px-9 hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                                <span class="font-bold text-[#161616]">Daftar</span>
                            </a>
                        @endif
                    </div>
                @endguest

                @auth
                    <div class="relative hidden lg:block">
                        <button id="profile-button" type="button"
                            class="flex items-center justify-center w-12 h-12 transition-colors duration-200 border-2 rounded-full border-patungan-border hover:border-patungan-orange"
                            style="background-color: {{ $color }};" aria-haspopup="menu" aria-expanded="false">
                            <span class="text-sm font-bold text-white select-none">{{ $initials }}</span>
                        </button>

                        <div id="profile-menu"
                            class="absolute top-full right-0 mt-3 w-[222px] bg-white rounded-xl border border-patungan-border shadow-lg overflow-hidden z-20 transition-all duration-200">
                            <div class="p-2">
                                <a href="{{ route('dashboard') }}"
                                    class="flex items-center gap-3 px-3 py-2 transition-colors rounded-lg text-patungan-grey hover:bg-gray-50 hover:text-patungan-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span class="font-semibold">Dashboard</span>
                                </a>
                                <a href="{{ route('subscriptions.index') }}"
                                    class="flex items-center gap-3 px-3 py-2 mt-1 transition-colors rounded-lg text-patungan-grey hover:bg-gray-50 hover:text-patungan-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <span class="font-semibold">Pesanan Saya</span>
                                </a>
                                <a href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-3 px-3 py-2 mt-1 transition-colors rounded-lg text-patungan-grey hover:bg-gray-50 hover:text-patungan-black">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-semibold">Profil</span>
                                </a>
                                <div class="my-2 border-t border-patungan-border"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center w-full gap-3 px-3 py-2 transition-colors rounded-lg text-patungan-grey hover:bg-red-50 hover:text-red-600">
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
            <a href="#"
                class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Layanan</a>
            <a href="#How-It-Works"
                class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">Cara
                Pesan</a>
            <a href="#Happy-Customer"
                class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">Testimoni</a>
            <a href="#FAQ"
                class="block px-4 py-3 text-lg font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5">FAQ</a>
        </div>
        <div class="my-4 border-t border-patungan-border/30"></div>

        @guest
            <div class="flex flex-col space-y-3">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                        class="flex items-center justify-center rounded-full h-14 font-bold text-lg text-[#161616] hover:bg-gray-100 transition-colors">Login</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="flex items-center justify-center font-bold text-white transition-all duration-300 rounded-full bg-patungan-orange h-14 hover:bg-opacity-90">Register</a>
                @endif
            </div>
        @endguest

        @auth
            <div class="flex flex-col space-y-1">
                <a href="{{ route('dashboard') }}"
                    class="block px-4 py-3 font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Dashboard</a>
                <a href="{{ route('subscriptions.index') }}"
                    class="block px-4 py-3 font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Pesanan
                    Saya</a>
                <a href="{{ route('profile.edit') }}"
                    class="block px-4 py-3 font-semibold transition-colors rounded-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5">Profil</a>
                <div class="my-2 border-t border-patungan-border/30"></div>
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit"
                        class="w-full px-4 py-3 font-semibold text-left transition-colors rounded-lg text-patungan-grey hover:text-red-600 hover:bg-red-50">Logout</button>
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
        document.addEventListener('DOMContentLoaded', () => {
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
