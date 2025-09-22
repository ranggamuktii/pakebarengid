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
  Wrapper nav ini hanya untuk "mengisi" ruang kosong yang ditinggalkan navbar fixed,
  sehingga konten di bawahnya tidak tertimpa. Sesuaikan tinggi (h-20 md:h-24) 
  dengan tinggi navbar Anda.
--}}
<div class="h-20 md:h-24"></div>

<nav class="fixed top-0 left-0 w-full bg-white shadow-[0px_10px_30px_0px_rgba(12,15,36,0.05)] z-50">
    <div class="flex items-center justify-between max-w-[1280px] mx-auto h-20 md:h-24 px-4 md:px-9">
        <a href="{{ route('front.index') }}" class="shrink-0">
            <img src="{{ asset('assets/images/logos/logo.svg') }}" class="h-5 md:h-8" alt="logo">
        </a>

        <ul class="items-center gap-8 hidden lg:flex">
            <li>
                <a href="{{ url('/#Products') }}" class="font-semibold text-lg text-patungan-grey hover:text-patungan-green transition-colors">Layanan</a>
            </li>
            <li class="h-5 border-l-2 border-patungan-border"></li>
            <li>
                <a href="{{ url('/#How-It-Works') }}" class="font-semibold text-lg text-patungan-grey hover:text-patungan-green transition-colors">Cara Pesan</a>
            </li>
            <li class="h-5 border-l-2 border-patungan-border"></li>
            <li>
                <a href="{{ url('/#Happy-Customer') }}" class="font-semibold text-lg text-patungan-grey hover:text-patungan-green transition-colors">Testimoni</a>
            </li>
            <li class="h-5 border-l-2 border-patungan-border"></li>
            <li>
                <a href="{{ url('/#FAQ') }}" class="font-semibold text-lg text-patungan-grey hover:text-patungan-green transition-colors">FAQ</a>
            </li>
        </ul>

        <div class="flex items-center gap-3 md:gap-6">
            @guest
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
            <div class="hidden lg:block relative">
                <button id="profile-button" type="button" class="w-12 h-12 rounded-full border-2 border-patungan-border flex items-center justify-center hover:border-patungan-orange transition-colors duration-200" style="background-color: {{ $color }};" aria-haspopup="menu" aria-expanded="false">
                    <span class="text-white font-bold text-sm select-none">{{ $initials }}</span>
                </button>
                
                <div id="profile-menu" class="absolute top-full right-0 mt-3 w-[222px] bg-white rounded-xl border border-patungan-border shadow-lg overflow-hidden z-20 transition-all duration-200">
                    <div class="p-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 text-patungan-grey hover:bg-gray-50 hover:text-patungan-black rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span class="font-semibold">Dashboard</span>
                        </a>
                        <a href="{{ route('subscriptions.index') }}" class="flex items-center gap-3 px-3 py-2 mt-1 text-patungan-grey hover:bg-gray-50 hover:text-patungan-black rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span class="font-semibold">Pesanan Saya</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 mt-1 text-patungan-grey hover:bg-gray-50 hover:text-patungan-black rounded-lg transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <span class="font-semibold">Profil</span>
                        </a>
                        <div class="border-t border-patungan-border my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 px-3 py-2 text-patungan-grey hover:bg-red-50 hover:text-red-600 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span class="font-semibold">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth

            <button id="nav-hamburger" type="button" class="lg:hidden w-12 h-12 rounded-full flex items-center justify-center hover:bg-gray-100 transition-colors duration-200" aria-controls="mobile-menu" aria-expanded="false">
                <span class="sr-only">Open menu</span>
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="#161616" stroke-width="2" stroke-linecap="round" /></svg>
            </button>
        </div>
    </div>
</nav>

<div id="mobile-menu" class="lg:hidden fixed inset-0 z-40 transition-all duration-300 transform">
    <div class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>
    <div class="relative w-full bg-white p-6 shadow-lg transform transition-transform duration-300">
        <div class="flex items-center justify-between mb-6">
            <span class="font-bold text-lg text-[#161616]">Menu</span>
            <button id="nav-close" type="button" class="w-10 h-10 rounded-full border border-patungan-border flex items-center justify-center hover:border-patungan-orange transition-colors" aria-label="Close menu">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6l-12 12" stroke="#161616" stroke-width="2" stroke-linecap="round" /></svg>
            </button>
        </div>

        <div class="flex flex-col space-y-1 mb-6">
            <a href="{{ url('/#Products') }}" class="block py-3 px-4 font-semibold text-lg text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5 rounded-lg transition-colors">Layanan</a>
            <a href="{{ url('/#How-It-Works') }}" class="block py-3 px-4 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Cara Pesan</a>
            <a href="{{ url('/#Happy-Customer') }}" class="block py-3 px-4 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">Testimoni</a>
            <a href="{{ url('/#FAQ') }}" class="block py-3 px-4 font-semibold text-lg text-patungan-grey hover:text-patungan-green hover:bg-patungan-orange/5 rounded-lg transition-colors">FAQ</a>
        </div>
        <div class="border-t border-patungan-border/30 my-4"></div>

        @guest
        <div class="flex flex-col space-y-3">
            @if (Route::has('login'))
            <a href="{{ route('login') }}" class="flex items-center justify-center rounded-full h-14 font-bold text-lg text-[#161616] hover:bg-gray-100 transition-colors">Login</a>
            @endif
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="flex items-center justify-center rounded-full bg-patungan-orange h-14 font-bold text-white hover:bg-opacity-90 transition-all duration-300">Register</a>
            @endif
        </div>
        @endguest

        @auth
        <div class="flex flex-col space-y-1">
            <a href="{{ route('dashboard') }}" class="block py-3 px-4 font-semibold text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5 rounded-lg transition-colors">Dashboard</a>
            <a href="{{ route('subscriptions.index') }}" class="block py-3 px-4 font-semibold text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5 rounded-lg transition-colors">Pesanan Saya</a>
            <a href="{{ route('profile.edit') }}" class="block py-3 px-4 font-semibold text-patungan-grey hover:text-patungan-black hover:bg-patungan-orange/5 rounded-lg transition-colors">Profil</a>
            <div class="border-t border-patungan-border/30 my-2"></div>
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="w-full text-left py-3 px-4 font-semibold text-patungan-grey hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">Logout</button>
            </form>
        </div>
        @endauth
    </div>
</div>


@push('after-styles')
<style>
    #profile-menu, #mobile-menu {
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

        // Helper untuk membuka/menutup menu
        const toggleMenu = (element, forceOpen = null) => {
            if (!element) return;
            const isOpen = forceOpen !== null ? forceOpen : !element.hasAttribute('data-open');
            
            // Cari tombol pemicu yang sesuai
            const triggerBtn = document.querySelector(`[aria-controls="${element.id}"], [aria-haspopup="menu"]`);

            if (isOpen) {
                element.setAttribute('data-open', 'true');
                if(triggerBtn) triggerBtn.setAttribute('aria-expanded', 'true');
            } else {
                element.removeAttribute('data-open');
                if(triggerBtn) triggerBtn.setAttribute('aria-expanded', 'false');
            }

            // Handle body scroll untuk mobile menu
            if (element.id === 'mobile-menu') {
                document.body.style.overflow = isOpen ? 'hidden' : '';
            }
        };

        // Event listener untuk tombol profil (desktop)
        if (profileBtn) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleMenu(profileMenu);
                if (mobileMenu.hasAttribute('data-open')) {
                    toggleMenu(mobileMenu, false);
                }
            });
        }

        // Event listener untuk tombol hamburger (mobile)
        if (burgerBtn) {
            burgerBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleMenu(mobileMenu);
                if (profileMenu && profileMenu.hasAttribute('data-open')) {
                    toggleMenu(profileMenu, false);
                }
            });
        }
        
        // Event listener untuk tombol close (mobile)
        if (closeBtn) {
            closeBtn.addEventListener('click', () => toggleMenu(mobileMenu, false));
        }

        // --- [INI PERBAIKANNYA] ---
        // Menutup menu mobile ketika salah satu link section di-klik
        if (mobileMenu) {
            const mobileMenuLinks = mobileMenu.querySelectorAll('a[href^="#"]');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', () => {
                    toggleMenu(mobileMenu, false);
                });
            });
        }
        // --- [AKHIR DARI PERBAIKAN] ---

        // Klik di luar menu untuk menutupnya
        document.addEventListener('click', (e) => {
            if (profileMenu && profileMenu.hasAttribute('data-open') && !profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                toggleMenu(profileMenu, false);
            }
            // Menutup jika klik backdrop (di luar panel konten)
            if (mobileMenu.hasAttribute('data-open') && e.target === mobileMenu.firstElementChild) {
                toggleMenu(mobileMenu, false);
            }
        });

        // Tombol Escape untuk menutup semua menu
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (profileMenu) toggleMenu(profileMenu, false);
                if (mobileMenu) toggleMenu(mobileMenu, false);
            }
        });
    });
</script>
@endpush