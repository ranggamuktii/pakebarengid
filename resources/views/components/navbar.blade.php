@php
$isAuth = auth()->check();
$user = auth()->user();
// Inisial nama (fallback huruf email)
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
// Warna avatar stabil dari hash email
$palette = ['#007B9D','#FF7A00','#4F46E5','#059669','#EF4444','#0EA5E9'];
$color = $isAuth ? $palette[abs(crc32($user->email ?? 'u')) % count($palette)] : '#007B9D';
@endphp

<nav class="relative w-full max-w-[1280px] mx-auto h-auto  md:h-[140px]">
    <div class="fixed top-10 w-full max-w-[1280px] md:px-16 px-4 z-20">
        <div class="flex items-center w-full max-w-[1280px] md:h-[100px] mx-auto rounded-lg md:rounded-full py-2 px-4 md:p-5 justify-between bg-white shadow-[0px_23px_35px_0px_#0C0F2405] md:pl-9">
            <!-- Logo -->
            <a href="{{ route('front.index') }}">
                <img src="{{ Vite::asset('resources/images/logo/logo.svg') }}" class="md:h-10 flex shrink-0 h-[18px]" alt="logo">
            </a>

            <!-- Center menu -->
            <ul class="items-center gap-8 hidden lg:flex">
                <li>
                    <a href="#" class="font-semibold text-lg leading-[22.68px] text-patungan-grey hover:text-patungan-green">Layanan</a>
                </li>
                <div class="h-[18px] border-[1.5px] border-patungan-border"></div>
                <li>
                    <a href="#How-It-Works" class="font-semibold text-lg leading-[22.68px] text-patungan-grey hover:text-patungan-green">Cara Pesan</a>
                </li>
                <div class="h-[18px] border-[1.5px] border-patungan-border"></div>
                <li>
                    <a href="#Happy-Customer" class="font-semibold text-lg leading-[22.68px] text-patungan-grey hover:text-patungan-green">Testimoni</a>
                </li>
                <div class="h-[18px] border-[1.5px] border-patungan-border"></div>
                <li>
                    <a href="#FAQ" class="font-semibold text-lg leading-[22.68px] text-patungan-grey hover:text-patungan-green">FAQ</a>
                </li>
            </ul>

            <!-- Right group: auth links + Pesanan Saya -->
            <div class="flex items-center gap-6">
                @guest
                <!-- Desktop: hanya Login & Register -->
                <div class="hidden lg:flex items-center gap-6">
                    @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="font-semibold text-lg text-patungan-grey hover:text-patungan-black transition-colors">Masuk</a>
                    @endif
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="flex items-center justify-center rounded-full border border-patungan-border bg-white h-[60px] px-9 hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                        <span class="font-bold text-[#161616]">Daftar</span>
                    </a>
                    @endif
                </div>
                @endguest

                @auth
                <!-- Avatar + Dropdown (desktop) -->
                <div class="hidden lg:block relative">
                    <button id="profile-button" type="button"
                        class="w-12 h-12 rounded-full p-3 border-2 border-patungan-border bg-white flex items-center justify-center hover:border-patungan-orange transition-colors duration-200"
                        aria-haspopup="menu"
                        aria-expanded="false"
                        style="background-color: {{ $color }};">
                        <span class="text-white font-bold text-sm select-none">{{ $initials }}</span>
                    </button>
                    <!-- Profile Menu -->
                    <div id="profile-menu" class="absolute top-10 w-[222px] bg-white rounded-[18px] border border-patungan-border overflow-hidden opacity-0 z-20">
                        <div class="px-3 py-4">
                            <!-- Dashboard -->
                            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-[#161616] rounded-lg menu-item">
                                <svg class="w-[18px] h-[18px] text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 5 4-4 4 4" />
                                </svg>
                                <span class="font-semibold text-patungan-grey ml-4">Dashboard</span>
                            </a>

                            <!-- Pesanan Saya -->
                            <a href="{{ route('subscriptions.index') }}" class="flex items-center px-4 py-3 text-[#161616] rounded-lg menu-item mt-[2px]">
                                <svg class="w-[18px] h-[18px] text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <span class="font-semibold text-patungan-grey ml-4">Pesanan Saya</span>
                            </a>

                            <!-- Profil -->
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-[#161616] rounded-lg menu-item mt-[2px]">
                                <svg class="w-[18px] h-[18px] text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="font-semibold text-patungan-grey ml-4">Profil</span>
                            </a>

                            <!-- Divider -->
                            <div class="border border-patungan-border my-4 h-0 w-full"></div>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-3 text-[#161616] rounded-lg menu-logout">
                                    <svg class="w-[18px] h-[18px] text-patungan-grey" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="font-semibold text-patungan-grey ml-4">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth

                    <!-- Hamburger (selalu render, aktif hanya di mobile) -->
                    <button id="nav-hamburger" type="button"
                        class="lg:hidden w-12 h-12 rounded-full bg-white flex items-center justify-center hover:border-patungan-orange transition-colors duration-200"
                        aria-controls="mobile-menu"
                        aria-expanded="false">
                        <span class="sr-only">Open menu</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="#161616" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile panel -->
        <div id="mobile-menu" class="lg:hidden fixed inset-0 top-[140px] z-30 opacity-0 invisible transition-all duration-300 transform">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>

            <!-- Panel -->
            <div class="relative mx-auto w-full max-w-[1280px] px-4 sm:px-16">
                <div class="bg-white rounded-[18px] border border-patungan-border shadow-[0px_23px_35px_0px_#0C0F2405] p-6 mt-4 transform translate-y-[-20px] transition-transform duration-300">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <span class="font-semibold text-lg text-[#161616]">Menu</span>
                        <button id="nav-close" type="button"
                            class="w-10 h-10 rounded-full border-[1.5px] border-patungan-border bg-white flex items-center justify-center hover:border-patungan-orange transition-colors"
                            aria-label="Close menu">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                <path d="M6 6l12 12M18 6l-12 12" stroke="#161616" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>

                    <!-- Navigation Links -->
                    <div class="space-y-1 mb-6">
                        <a href="#" class="block py-3 px-3 font-semibold text-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5 rounded-lg transition-colors">Layanan</a>
                        <a href="#How-It-Works" class="block py-3 px-3 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Cara Pesan</a>
                        <a href="#Happy-Customer" class="block py-3 px-3 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Testimoni</a>
                        <a href="#FAQ" class="block py-3 px-3 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">FAQ</a>
                    </div>

                    <div class="border-t border-patungan-border/30 my-4"></div>

                    @guest
                    <!-- Auth Links for Guest -->
                    <div class="space-y-3">
                        @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="block py-3 px-3 font-semibold text-lg text-[#161616] hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Login</a>
                        @endif
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="flex items-center justify-center rounded-full border border-patungan-border bg-white h-[56px] px-9 font-bold text-[#161616] hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                            Register
                        </a>
                        @endif
                    </div>
                    @endguest

                    @auth
                    <!-- Auth Links for Authenticated User -->
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="block py-3 px-3 text-[#161616] hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Dashboard</a>
                        <a href="{{ route('front.check_booking') }}" class="block py-3 px-3 text-[#161616] hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Pesanan Saya</a>
                        <a href="{{ route('profile.edit') }}" class="block py-3 px-3 text-[#161616] hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Profil</a>
                        <div class="border-t border-patungan-border/30 my-2"></div>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left py-3 px-3 text-[#161616] hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">Logout</button>
                        </form>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
</nav>

@push('after-scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const profileBtn = document.getElementById('profile-button');
        const profileMenu = document.getElementById('profile-menu');
        const burger = document.getElementById('nav-hamburger');
        const closeBtn = document.getElementById('nav-close');
        const mobileMenu = document.getElementById('mobile-menu');

        // Utility function to set menu open/close state
        const setOpen = (element, isOpen) => {
            if (!element) return;

            if (isOpen) {
                element.setAttribute('data-open', 'true');
            } else {
                element.removeAttribute('data-open');
            }
        };

        // Profile dropdown functionality (desktop only)
        if (profileBtn && profileMenu) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = profileMenu.hasAttribute('data-open');

                // Close mobile menu if open
                setOpen(mobileMenu, false);

                // Toggle profile menu
                setOpen(profileMenu, !isOpen);
                profileBtn.setAttribute('aria-expanded', String(!isOpen));
            });

            // Close profile menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!profileMenu.contains(e.target) && e.target !== profileBtn) {
                    setOpen(profileMenu, false);
                    profileBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Mobile menu functionality
        if (burger && mobileMenu) {
            burger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = mobileMenu.hasAttribute('data-open');

                // Close profile menu if open
                setOpen(profileMenu, false);
                if (profileBtn) profileBtn.setAttribute('aria-expanded', 'false');

                // Toggle mobile menu
                setOpen(mobileMenu, !isOpen);
                burger.setAttribute('aria-expanded', String(!isOpen));

                // Prevent body scrolling when mobile menu is open
                if (!isOpen) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            });
        }

        if (closeBtn && mobileMenu) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                setOpen(mobileMenu, false);
                if (burger) burger.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        }

        // Close menus on backdrop click (mobile menu)
        if (mobileMenu) {
            mobileMenu.addEventListener('click', (e) => {
                // Only close if clicking the backdrop (not the menu panel itself)
                if (e.target === mobileMenu || e.target === mobileMenu.firstElementChild) {
                    setOpen(mobileMenu, false);
                    if (burger) burger.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                }
            });
        }

        // Close menus on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setOpen(profileMenu, false);
                setOpen(mobileMenu, false);

                if (profileBtn) profileBtn.setAttribute('aria-expanded', 'false');
                if (burger) burger.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });

        // Close mobile menu when resizing to desktop
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                if (window.innerWidth > 1024) {
                    setOpen(mobileMenu, false);
                    if (burger) burger.setAttribute('aria-expanded', 'false');
                    document.body.style.overflow = '';
                }
            }, 150);
        });

        // Handle focus management for accessibility
        if (profileMenu) {
            profileMenu.addEventListener('keydown', (e) => {
                const focusableElements = profileMenu.querySelectorAll('a, button');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                }
            });
        }
    });
</script>
<script>
    // Demo functionality untuk toggle menu
    const toggleButton = document.getElementById('profile-toggle');
    const profileMenu = document.getElementById('profile-menu');

    let isMenuOpen = false;

    toggleButton.addEventListener('click', function(e) {
        e.stopPropagation();
        isMenuOpen = !isMenuOpen;

        if (isMenuOpen) {
            profileMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
            profileMenu.classList.add('opacity-100', 'visible', 'scale-100');
        } else {
            profileMenu.classList.add('opacity-0', 'invisible', 'scale-95');
            profileMenu.classList.remove('opacity-100', 'visible', 'scale-100');
        }
    });

    // Close menu ketika klik di luar
    document.addEventListener('click', function(e) {
        if (!profileMenu.contains(e.target) && !toggleButton.contains(e.target)) {
            isMenuOpen = false;
            profileMenu.classList.add('opacity-0', 'invisible');
            profileMenu.classList.remove('opacity-100');
        }
    });

    // Close menu ketika klik menu item
    profileMenu.addEventListener('click', function(e) {
        if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') {
            isMenuOpen = false;
            profileMenu.classList.add('opacity-0', 'invisible');
            profileMenu.classList.remove('opacity-100');
        }
    });
</script>
@endpush