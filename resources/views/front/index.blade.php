@extends('layouts.master')

@section('content')
    <x-navbar />
    <header
        class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-12 pt-28 md:px-16 md:pb-[50px] md:pt-[25px] relative">

        <h1
            class="font-Grifter text-3xl sm:text-4xl md:text-6xl text-center mt-6 md:mt-[42px] flex justify-center flex-wrap max-w-[1080px] leading-tight md:leading-18">
            <span class="!block">Nikmatin Layanan</span>

            {{-- Ini adalah target untuk animasi ketik kita. --}}
            {{-- Class gradient tetap ada agar warnanya sesuai. --}}
            <span id="typed-text"
                class="bg-gradient-to-r from-green-500 to-green-500 bg-clip-text text-transparent whitespace-nowrap md:ml-4"></span>

            <span class="!block w-full"> Hemat Biaya, Tanpa Berduka</span>
        </h1>
        <p
            class=" text-md md:text-lg text-center mt-2 flex justify-center flex-wrap md:max-w-[70%] text-patungan-grey font-medium">
            Pakebareng adalah layanan untuk mengurangi beban biaya langganan premium pada platform tertentu. Temukan partner
            untuk menghemat pengeluaranmu!</p>

        <div
            class="flex flex-col items-stretch justify-center w-full gap-3 mt-8 md:flex-row md:items-center md:gap-6 md:mt-16 md:w-auto">
            <a href="#Products"
                class="flex items-center justify-center rounded-full h-12 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange">
                <span class="text-base font-bold leading-5 text-white md:text-lg">Lihat Layanan</span>
                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}"
                    class="flex w-5 md:w-6 shrink-0" alt="icon">
            </a>

            <a href="#How-It-Works"
                class="flex items-center justify-center rounded-full h-12 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-white border border-patungan-border">
                <span class="text-base font-bold leading-5 md:text-lg">Lihat Cara Pesan</span>
            </a>
        </div>
    </header>

    <img loading="lazy" src="{{ asset('assets/images/photos/orang-pakebareng.svg') }}" alt="tes"
        class="md:w-[80%] md:mx-auto">


    <section id="Stats" class="flex justify-center w-full bg-patungan-black">
        <div class="w-full max-w-[1280px] px-6 py-10 md:px-16 md:py-[42px]">
            <div class="grid grid-cols-2 gap-6 md:flex md:items-center md:justify-center md:gap-8">
                <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
                    <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">
                        2.209+</p>
                    <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total User
                    </p>
                </div>

                <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
                    class="hidden w-6 md:flex shrink-0" alt="icon">

                <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
                    <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">
                        100+</p>
                    <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Happy
                        Client</p>
                </div>

                <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
                    class="hidden w-6 md:flex shrink-0" alt="icon">

                <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
                    <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">12
                    </p>
                    <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total
                        Services</p>
                </div>

                <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
                    class="hidden w-6 md:flex shrink-0" alt="icon">

                <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
                    <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">
                        4.920+</p>
                    <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total
                        Transactions</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================================================= --}}
    {{-- =================== SECTION PRODUK DIMULAI DI SINI =================== --}}
    {{-- ================================================================= --}}
    <section id="Products" class="relative w-full overflow-hidden bg-gray-50/50">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <img loading="lazy" src="{{ asset('assets/images/backgrounds/Ellipse-top.svg') }}"
                class="hidden md:block absolute top-0 -right-[220px] lg:-right-[337px] z-0" alt="eclipse bg">
            <img loading="lazy" src="{{ asset('assets/images/backgrounds/Ellipse-bottom.svg') }}"
                class="hidden md:block absolute bottom-0 -left-[180px] lg:-left-[283px] z-0" alt="eclipse bg">
        </div>

        <div
            class="relative z-10 flex flex-col w-full max-w-[1280px] mx-auto gap-8 px-4 sm:px-6 md:px-10 lg:px-16 py-12 md:py-[100px]">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center md:gap-8">
                <div class="flex flex-col gap-3 md:gap-5">
                    <h2 class="text-sm font-bold md:text-xl text-patungan-red">Our Services</h2>
                    <p class="text-2xl font-bold leading-tight font-Grifter sm:text-3xl md:text-4xl">
                        Beragam Account bisa kamu nikmati 🥳
                    </p>
                </div>

                <div class="w-full md:w-auto">
                    <div class="relative">
                        <input type="text" id="search-input" placeholder="Cari produk..."
                            class="w-full pl-12 pr-4 transition-all duration-300 border rounded-full md:w-80 h-14 border-patungan-border focus:ring-2 focus:ring-patungan-orange focus:border-patungan-orange" />
                        <svg class="absolute w-6 h-6 text-gray-400 -translate-y-1/2 left-4 top-1/2" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8 mt-6">
                @forelse ($newProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div id="empty-state" class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16">
                        <div class="flex justify-center mb-6">
                            <div class="relative w-24 h-24">
                                <div class="absolute inset-0 bg-gray-200 rounded-full animate-ping"></div>
                                <div
                                    class="relative flex items-center justify-center w-full h-full bg-gray-200 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="w-10 h-10 text-gray-400">
                                        <circle cx="11" cy="11" r="8" />
                                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                    </svg>

                                </div>
                            </div>
                        </div>
                        <h3 class="font-bold text-xl text-gray-400">Produk tidak ditemukan</h3>
                        <p class="text-gray-400 mt-2">Coba gunakan kata kunci lain untuk menemukan produk yang Anda cari.
                        </p>
                    </div>
                @endforelse
            </div>



            <div class="mt-4 text-center">
                <button id="load-more-btn"
                    class="flex items-center justify-center gap-3 mx-auto transition-all duration-300 rounded-full bg-patungan-orange/10 h-14 px-9 hover:bg-patungan-orange/20">
                    <span class="font-bold text-patungan-green">Lihat Semua</span>
                    <svg id="loading-spinner" class="hidden w-5 h-5 mr-3 -ml-1 animate-spin text-patungan-green"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <img id="load-more-icon" src="{{ asset('assets/images/icons/arrow-right-orange.svg') }}"
                        class="w-6" alt="icon">
                </button>
            </div>
        </div>
    </section>
    {{-- =============================================================== --}}
    {{-- =================== SECTION PRODUK SELESAI DI SINI =================== --}}
    {{-- =============================================================== --}}


    <section id="How-It-Works"
        class="flex flex-col md:flex-row py-12 md:py-[100px] w-full max-w-[1280px] mx-auto px-6 md:px-16 gap-6 md:justify-between">
        <div class="relative flex w-full">
            <div class="flex flex-col w-full md:max-w-[510px] gap-6 md:gap-[54px] h-fit md:sticky md:top-20">
                <div class="flex flex-col gap-6 md:gap-8 md:mt-20">
                    <div class="flex flex-col gap-3 md:gap-5">
                        <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">How it
                            Works</h2>
                        <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
                            Prosesnya Mudah & Cepat
                        </p>
                    </div>
                    <p class="text-base font-medium md:text-lg text-patungan-grey">
                        Kami menyediakan layanan akun sharing resmi dengan proses sederhana, aman, dan cepat. Cukup pilih
                        layanan yang kamu inginkan, lakukan pembayaran, dan akun akan segera diproses oleh tim kami.
                    </p>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6">
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Data pribadi aman
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Pembayaran via
                                QRIS</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Akun Resmi &
                                Legal</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Customer Support
                                24/7</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Harga lebih hemat
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="w-4 md:w-[18px] flex shrink-0" alt="icon">
                            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Proses cepat
                                tanpa ribet</p>
                        </div>
                    </div>
                </div>

                <a href="{{ url('/#Products') }}"
                    class="flex items-center rounded-full h-11 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange justify-center">
                    <span class="text-base font-bold leading-5 text-white md:text-lg">Pesan Sekarang</span>
                    <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}"
                        class="flex w-5 md:w-6 shrink-0" alt="icon">
                </a>
            </div>
        </div>

        <div class="flex flex-col w-full md:max-w-[560px] gap-6 md:gap-8">
            {{-- STEP 1 --}}
            <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
                <div class="flex flex-col gap-4 p-5 md:gap-6 md:p-6">
                    <div class="flex items-center gap-3 md:gap-4">
                        <span
                            class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">1</span>
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Pilih Layanan</p>
                    </div>
                    <p class="text-base font-medium md:text-lg md:leading-8 text-patungan-grey">
                        Tentukan layanan premium yang ingin kamu gunakan, seperti Netflix, Spotify, Disney+, atau layanan
                        lain yang tersedia. Semua layanan adalah akun sharing resmi dengan harga lebih hemat.
                    </p>
                </div>
                <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
                    <img loading="lazy" src="{{ asset('assets/images/thumbnails/select-product.png') }}"
                        class="object-cover object-top w-full h-full" alt="icon">
                </div>
            </div>

            {{-- STEP 2 --}}
            <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
                <div class="flex flex-col gap-4 p-5 md:gap-6 md:p-6">
                    <div class="flex items-center gap-3 md:gap-4">
                        <span
                            class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">2</span>
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Bayar via QRIS
                        </p>
                    </div>
                    <p class="text-base font-medium md:text-lg md:leading-8 text-patungan-grey">
                        Setelah memilih layanan, lakukan pembayaran menggunakan QRIS. Cukup scan satu kode saja dengan
                        aplikasi bank atau e-wallet favoritmu.
                    </p>
                </div>
                <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
                    <img loading="lazy" src="{{ asset('assets/images/thumbnails/payment-process.png') }}"
                        class="object-cover object-top w-full h-full" alt="icon">
                </div>
            </div>

            {{-- STEP 3 --}}
            <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
                <div class="flex flex-col gap-4 p-5 md:gap-6 md:p-6">
                    <div class="flex items-center gap-3 md:gap-4">
                        <span
                            class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">3</span>
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Akun Diproses</p>
                    </div>
                    <p class="text-base font-medium md:text-lg md:leading-8 text-patungan-grey">
                        Setelah pembayaran berhasil, tim kami akan memproses akses akun sharing kamu. Detail login atau
                        instruksi penggunaan akan dikirim melalui chat atau email.
                    </p>
                </div>
                <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
                    <img loading="lazy" src="{{ asset('assets/images/thumbnails/join-group.png') }}"
                        class="object-cover object-top w-full h-full" alt="icon">
                </div>
            </div>
        </div>
    </section>


    <section id="Payment-Method" class="bg-[linear-gradient(69.16deg,#FFFFFF_0.82%,rgba(255,255,255,0)_52.97%)]">
        <div class="flex flex-col w-full max-w-[1580px] mx-auto px-6 md:px-16 py-12 md:py-[100px]">

            <div class="flex flex-col-reverse items-center gap-10 md:flex-row md:items-center md:gap-16">
                {{-- LEFT: COPY QRIS --}}
                <div class="w-full md:w-1/2 flex flex-col gap-4 md:gap-6 text-center md:text-left">
                    <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">
                        Metode Pembayaran
                    </h2>
                    <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
                        Bayar Mudah via QRIS
                    </p>

                    {{-- paragraf pendek biar nggak “kosong” --}}
                    <p class="text-base font-medium md:text-lg text-patungan-grey max-w-xl mx-auto md:mx-0">
                        Semua transaksi di Pakebareng cukup dengan satu QRIS saja.
                        Scan sekali, bisa bayar pakai berbagai bank maupun e-wallet favoritmu.
                    </p>

                    <ul class="mt-3 md:mt-4 space-y-4 md:space-y-5">
                        <li class="flex items-start justify-center md:justify-start gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="mt-[3px] w-4 md:w-[18px] shrink-0" alt="icon">
                            <span class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">
                                Satu kode untuk semua bank &amp; e-wallet
                            </span>
                        </li>
                        <li class="flex items-start justify-center md:justify-start gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="mt-[3px] w-4 md:w-[18px] shrink-0" alt="icon">
                            <span class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">
                                Scan QRIS, bayar dalam hitungan detik
                            </span>
                        </li>
                        <li class="flex items-start justify-center md:justify-start gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}"
                                class="mt-[3px] w-4 md:w-[18px] shrink-0" alt="icon">
                            <span class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">
                                Support berbagai aplikasi keuangan
                            </span>
                        </li>
                    </ul>
                </div>

                {{-- RIGHT: QRIS --}}
                <div class="w-full md:w-1/2 flex justify-center md:justify-end">
                    <img loading="lazy" src="{{ asset('assets/images/thumbnails/qris-payments.svg') }}"
                        class="w-[300px] sm:w-[600px] md:w-[760px] lg:w-[900px] xl:w-[1100px] h-auto"
                        alt="QRIS Pakebareng">
                </div>
            </div>
        </div>
    </section>


    <section id="Happy-Customer"
        class="py-12 md:py-[100px] bg-[linear-gradient(180deg,rgba(255,255,255,0.5)_50%,rgba(243,239,245,0)_100%)]">

        {{-- Heading (boxed) --}}
        <div class="flex flex-col gap-4 md:gap-5 text-center px-6 md:px-16 max-w-[1280px] mx-auto">
            <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">
                Pelanggan Bahagia
            </h2>
            <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
                Cerita dari mereka yang sudah menggunakan layanan kami
            </p>
        </div>

        @php
            $items = [
                [
                    'name' => 'Nabila Reyna',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-1.png',
                    'text' =>
                        'Patungan akun di sini terpercaya, gak nyesel! Netflix dan Disney+ lancar jaya, harga terjangkau pula!',
                ],
                [
                    'name' => 'Bapak Budi',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-2.png',
                    'text' =>
                        'Hemat banget patungan akun di sini! Nonton Netflix dan Spotify jadi lebih terjangkau. Proses cepat dan tanpa ribet!',
                ],
                [
                    'name' => 'Ibu Budi',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-3.png',
                    'text' =>
                        'Layanan patungan akun terbaik! Bisa langganan Netflix dan Disney+ jadi lebih murah. Proses mudah dan aman, rekomendasi banget!',
                ],
                [
                    'name' => 'Murayiki Bazz',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-4.png',
                    'text' =>
                        'Website ini bikin langganan lebih ringan di kantong. Langsung bisa akses Disney+, Netflix, dan lainnya. Top deh!',
                ],
                [
                    'name' => 'Bimore Atreidess',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-5.png',
                    'text' =>
                        'Layanan top! Dulu nonton Netflix mahal, sekarang lebih hemat dengan patungan akun. Proses gampang dan cepat!',
                ],
                [
                    'name' => 'Unil Utami',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-6.png',
                    'text' =>
                        'Bisa nikmatin Spotify dan Disney+ murah banget! Patungan di sini bikin semua jadi mudah dan terpercaya.',
                ],
                [
                    'name' => 'Allison Suzu',
                    'subtitle' => 'Netflix Subscription',
                    'photo' => 'photo-7.png',
                    'text' =>
                        'Solusi buat yang mau langganan akun premium murah. Proses cepat dan aman, Netflix dan Disney+ lancar!',
                ],
            ];
        @endphp

        <div id="Card-Slider" class="relative flex flex-col gap-8 md:gap-10 mt-6 md:mt-[30px] overflow-hidden">

            <div id="Top-Slider" class="overflow-hidden">
                <div class="flex gap-4 pl-2 track w-max md:gap-6 animate-marquee-x md:pl-6">
                    @foreach ([1, 2] as $dup)
                        <div class="flex gap-4 set w-max md:gap-6"
                            @if ($dup === 2) aria-hidden="true" @endif>
                            @foreach ($items as $it)
                                <div
                                    class="card flex flex-col w-[260px] sm:w-[300px] md:w-[322px] h-full shrink-0
                          rounded-2xl md:rounded-3xl p-5 md:p-6 gap-5 md:gap-6 bg-white">
                                    <div class="flex items-center gap-3">
                                        <div class="flex overflow-hidden rounded-full w-14 h-14 md:w-16 md:h-16 shrink-0">
                                            <img loading="lazy" src="{{ asset('assets/images/photos/' . $it['photo']) }}"
                                                class="object-cover w-full h-full" alt="{{ $it['name'] }}">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-base md:text-lg leading-[22px]">
                                                {{ $it['name'] }}
                                            </p>
                                            <p class="text-sm font-semibold leading-5 md:text-base text-patungan-grey">
                                                {{ $it['subtitle'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <hr class="border-patungan-border">
                                    <div class="flex flex-col justify-between h-full gap-5 md:gap-6">
                                        <p class="font-semibold leading-7 md:leading-[28px]">“{{ $it['text'] }}”</p>
                                        <div class="flex items-center gap-[2px]">
                                            @for ($i = 0; $i < 5; $i++)
                                                <img loading="lazy" src="{{ asset('assets/images/icons/Star.svg') }}"
                                                    class="w-5 md:w-6" alt="star">
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- BOTTOM SLIDER (arah berlawanan / geser ke kanan) --}}
            <div id="Bottom-Slider" class="overflow-hidden">
                <div class="flex gap-4 pr-2 track w-max md:gap-6 animate-marquee-x-rtl md:pr-6">
                    @foreach ([1, 2] as $dup)
                        <div class="flex gap-4 set w-max md:gap-6"
                            @if ($dup === 2) aria-hidden="true" @endif>
                            @foreach ($items as $it)
                                <div
                                    class="card flex flex-col w-[260px] sm:w-[300px] md:w-[322px] h-full shrink-0
                          rounded-2xl md:rounded-3xl p-5 md:p-6 gap-5 md:gap-6 bg-white">
                                    <div class="flex items-center gap-3">
                                        <div class="flex overflow-hidden rounded-full w-14 h-14 md:w-16 md:h-16 shrink-0">
                                            <img loading="lazy" src="{{ asset('assets/images/photos/' . $it['photo']) }}"
                                                class="object-cover w-full h-full" alt="{{ $it['name'] }}">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-base md:text-lg leading-[22px]">
                                                {{ $it['name'] }}
                                            </p>
                                            <p class="text-sm font-semibold leading-5 md:text-base text-patungan-grey">
                                                {{ $it['subtitle'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <hr class="border-patungan-border">
                                    <div class="flex flex-col justify-between h-full gap-5 md:gap-6">
                                        <p class="font-semibold leading-7 md:leading-[28px]">“{{ $it['text'] }}”</p>
                                        <div class="flex items-center gap-[2px]">
                                            @for ($i = 0; $i < 5; $i++)
                                                <img loading="lazy" src="{{ asset('assets/images/icons/Star.svg') }}"
                                                    class="w-5 md:w-6" alt="star">
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Foreground CTA (full-bleed + center) --}}
            <div id="Foreground"
                class="pointer-events-none z-10 absolute bottom-0 left-1/2 -translate-x-1/2 w-[100vw]
             md:left-0 md:translate-x-0 md:w-full
             h-40 md:h-[457px] flex items-end justify-center
             bg-[linear-gradient(180deg,rgba(245,243,246,0)_0%,#F5F3F6_100%)]">
                <a href="{{ url('/#Products') }}"
                    class="pointer-events-auto flex items-center rounded-full h-11 md:h-[60px] w-full max-w-xs md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange justify-center mb-4 md:mb-0">
                    <span class="text-base font-bold leading-5 text-white md:text-lg">Pesan Sekarang</span>
                    <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}"
                        class="w-5 md:w-6" alt="icon">
                </a>
            </div>
        </div>
    </section>

    <section id="FAQ"
        class="py-12 md:py-[100px] bg-[linear-gradient(270deg,rgba(255,255,255,0.5)_50%,rgba(243,239,245,0)_100%)]">
        <div class="content flex flex-col w-full max-w-[1580px] mx-auto gap-8 md:gap-8 px-6 md:px-16">
            <div class="flex flex-col gap-4 px-0 text-center md:gap-5 md:px-16">
                <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
                    Pertanyaan Umum tentang Layanan Kami
                </p>
            </div>

            <div class="flex flex-col gap-4 md:flex-row md:gap-6">
                {{-- LEFT --}}
                <div id="Left-Cards" class="flex flex-col flex-1 gap-4 md:gap-6">
                    {{-- FAQ 1 --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">1</p>

                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Kapan periode langganan saya di Pakebareng mulai aktif?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>

                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Untuk layanan akun sharing, langganan biasanya aktif setelah pembayaran Anda
                                    terverifikasi oleh tim kami. Estimasi aktivasi ada di deskripsi layanan, dan
                                    Anda juga akan menerima informasi detail melalui chat atau email setelah
                                    pesanan diproses.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 3 --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">3</p>
                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Metode pembayaran apa saja yang bisa digunakan?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>
                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Saat ini pembayaran bisa dilakukan melalui QRIS yang mendukung berbagai bank dan
                                    e-wallet populer. Detail dan instruksi pembayaran akan muncul secara otomatis
                                    saat Anda melakukan checkout di website.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 5 --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">5</p>
                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Bagaimana jika terjadi kendala saat proses pembayaran?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>
                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Jika pembayaran Anda gagal atau tidak terkonfirmasi, silakan simpan bukti transaksi
                                    dan hubungi tim support kami melalui kontak yang tertera di website. Kami akan
                                    membantu cek status pembayaran dan memberikan solusi terbaik, seperti pengecekan ulang
                                    atau pengembalian dana jika diperlukan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div id="Right-Cards" class="flex flex-col flex-1 gap-4 md:gap-6">
                    {{-- FAQ 2 --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">2</p>
                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Bagaimana cara memperpanjang langganan akun sharing?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>
                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Untuk perpanjangan, Anda cukup melakukan pemesanan ulang sebelum masa langganan
                                    berakhir. Biasanya kami juga akan mengirimkan pengingat melalui chat atau email
                                    agar Anda tidak ketinggalan jadwal perpanjangan.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 4 --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">4</p>
                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Apa yang harus dilakukan jika ada masalah dengan akun langganan?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>
                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Jika Anda tidak bisa login, akses tiba-tiba hilang, atau menemukan kendala lain,
                                    segera hubungi tim support kami. Sertakan detail kendala (screenshot jika ada),
                                    nama layanan, serta email/akun yang digunakan agar proses pengecekan bisa lebih cepat.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 6 – patungan masih coming soon --}}
                    <div class="flex flex-col gap-4 p-6 bg-white faq-card rounded-2xl md:rounded-3xl md:p-8">
                        <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">6</p>
                        <div class="flex flex-col transition-all duration-300 accordion group">
                            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
                                <input type="checkbox" class="hidden" checked>
                                <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                                    Apakah fitur patungan akun sudah tersedia di Pakebareng?
                                </h3>
                                <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                                    class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                                    alt="icon">
                            </label>
                            <div
                                class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
                                <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                                    Saat ini Pakebareng berfokus pada layanan akun sharing yang sudah bisa langsung Anda
                                    gunakan. Fitur patungan akun masih dalam tahap persiapan dan akan diumumkan secara resmi
                                    ketika siap diluncurkan. Pantau terus informasi terbaru di website dan media sosial
                                    kami.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <x-footer />

    <div id="fake-order-container" class="fixed bottom-6 right-6 z-[9999] flex flex-col-reverse gap-3"></div>
@endsection

@push('after-scripts')
    <script src="{{ asset('js/accordion.js') }}"></script>
    <script src="{{ asset('js/fake-order.js') }}"></script>
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Opsi untuk animasi ketik
            var options = {
                strings: [
                    'Streaming,',
                    'Education,',
                    'Music,'
                ],
                typeSpeed: 60, // Kecepatan mengetik
                backSpeed: 40, // Kecepatan menghapus
                backDelay: 2000, // Waktu jeda setelah selesai mengetik
                startDelay: 500, // Waktu jeda sebelum mulai
                loop: true, // Ulangi animasi terus menerus
                smartBackspace: true, // Hanya hapus teks yang berbeda
                showCursor: true,
                cursorChar: '|',
            };

            // Inisialisasi Typed.js pada elemen dengan id="typed-text"
            var typed = new Typed('#typed-text', options);
        });
    </script>
    {{-- SCRIPT UNTUK FITUR PRODUK --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- State Management ---
            let currentPage = 1;
            let lastPage = {
                {
                    $newProducts - > lastPage()
                }
            };

            let isLoading = false;
            let currentSearchTerm = '';
            let debounceTimeout;

            // --- Element References ---
            const grid = document.getElementById('product-grid');
            const loadMoreBtn = document.getElementById('load-more-btn');
            const spinner = document.getElementById('loading-spinner');
            const loadMoreIcon = document.getElementById('load-more-icon');
            const searchInput = document.getElementById('search-input');
            const emptyState = document.getElementById('empty-state');

            // Safety guard kalau elemen tidak ada
            if (!grid || !loadMoreBtn || !spinner || !loadMoreIcon || !searchInput || !emptyState) return;

            // --- Fetch Products ---
            const fetchProducts = async (page = 1, searchTerm = '', append = false) => {
                try {
                    isLoading = true;
                    spinner.classList.remove('hidden');
                    loadMoreIcon.classList.add('hidden');
                    loadMoreBtn.disabled = true;

                    if (!append) {
                        grid.innerHTML = `
          <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-patungan-orange mx-auto"></div>
          </div>`;
                    }

                    const url =
                        `{{ route('api.products') }}?page=${page}&search=${encodeURIComponent(searchTerm)}`;
                    const response = await fetch(url);
                    const data = await response.json(); // ✅ baru boleh akses data

                    // console.log untuk debugging (opsional)
                    // console.log('data.total:', data.total);
                    // console.log('emptyState has hidden?', emptyState.classList.contains('hidden'));

                    // --- Empty state duluan ---
                    if (!data || data.total === 0) {
                        grid.innerHTML = '';
                        emptyState.classList.remove('hidden'); // ✅ tampilkan
                        loadMoreBtn.style.display = 'none';
                        return; // stop render berikutnya
                    } else {
                        emptyState.classList.add('hidden'); // ✅ sembunyikan bila ada data
                    }

                    // --- Render data ---
                    if (append) {
                        grid.insertAdjacentHTML('beforeend', data.html);
                    } else {
                        grid.innerHTML = data.html;
                    }

                    currentPage = page;
                    lastPage = data.last_page ?? lastPage;

                    // --- Atur tombol "Lihat Semua" ---
                    if (currentPage >= lastPage) {
                        loadMoreBtn.style.display = 'none';
                    } else {
                        loadMoreBtn.style.display = 'flex';
                    }
                } catch (error) {
                    console.error('Gagal memuat produk:', error);
                    grid.innerHTML = `
        <div class="col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16 text-red-500">
          Terjadi kesalahan saat memuat produk.
        </div>`;
                    emptyState.classList.add('hidden');
                    loadMoreBtn.style.display = 'none';
                } finally {
                    isLoading = false;
                    spinner.classList.add('hidden');
                    loadMoreIcon.classList.remove('hidden');
                    loadMoreBtn.disabled = false;
                }
            };

            // --- Tombol "Lihat Semua" ---
            loadMoreBtn.addEventListener('click', () => {
                if (!isLoading && currentPage < lastPage) {
                    fetchProducts(currentPage + 1, currentSearchTerm, true);
                }
            });

            // --- Pencarian (debounce) ---
            searchInput.addEventListener('input', (e) => {
                clearTimeout(debounceTimeout);
                const searchTerm = e.target.value.trim();

                debounceTimeout = setTimeout(() => {
                    currentSearchTerm = searchTerm;
                    fetchProducts(1, currentSearchTerm, false);
                }, 500);
            });

            // --- Initial state untuk tombol ---
            if (currentPage >= lastPage) {
                loadMoreBtn.style.display = 'none';
            } else {
                loadMoreBtn.style.display = 'flex';
            }
        });
    </script>
@endpush
