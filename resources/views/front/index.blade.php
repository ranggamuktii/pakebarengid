@extends('layouts.master')

@section('content')
<x-navbar />
<header class="flex flex-col items-center w-full max-w-[1280px] mx-auto px-6 pb-12 pt-28 md:px-16 md:pb-[50px] md:pt-[25px] relative">

  <img loading="lazy" src="{{asset('assets/images/icons/canva.webp') }}" alt="canva" class="w-[20px] absolute left-6 top-[124px] md:w-[60px] md:left-[84px] md:top-[127px] 2xl:left-[200px]" />
  <img loading="lazy" src="{{asset('assets/images/icons/claude.webp') }}" alt="claude" class="w-[20px] absolute left-16 top-[177px] md:w-[60px] md:left-[200px] md:top-[300px] 2xl:left-[300px]" />
  <img loading="lazy" src="{{asset('assets/images/icons/netflix.webp') }}" alt="netflix" class="w-[20px] absolute left-6 top-[266px] md:w-[60px] md:left-[60px] md:top-[580px] 2xl:left-[80px]" />
  <img loading="lazy" src="{{asset('assets/images/icons/chatgpt.webp') }}" alt="chatgpt" class="w-[20px] absolute right-8 top-[112px] md:w-[60px] md:right-[100px] md:top-[133px] 2xl:right-[200px]" />
  <img loading="lazy" src="{{asset('assets/images/icons/perplexity.webp') }}" alt="perplexity" class="w-[20px] absolute right-[75px] top-[190px] md:w-[60px] md:right-[150px] md:top-[368px] 2xl:right-[300px]" />
  <img loading="lazy" src="{{asset('assets/images/icons/capcut.webp') }}" alt="capcut" class="w-[20px] absolute right-[51px] top-[261px] md:w-[60px] md:right-[50px] md:top-[543px] 2xl:right-[100px]" />


  <h1 class="font-Grifter text-3xl sm:text-4xl md:text-6xl text-center mt-6 md:mt-[42px] flex justify-center flex-wrap max-w-[10800px] leading-tight md:leading-18">
    <span class="!block">Nikmatin Layanan</span>

    <span id="slider-container" class="!block relative overflow-hidden text-nowrap md:ml-6 z-10 h-[1.2em]">
      <span id="slider" class="absolute flex transition-all duration-500 z-10">
        <span class="bg-clip-text text-transparent bg-patungan-orange whitespace-nowrap">Streaming,</span>
        <span class="bg-clip-text text-transparent bg-patungan-orange whitespace-nowrap">Education,</span>
        <span class="bg-clip-text text-transparent bg-patungan-orange whitespace-nowrap">Music,</span>
      </span>
    </span>

    <span class="!block w-full"> Hemat Biaya, Tanpa Berduka</span>
  </h1>
  <p class=" text-md md:text-lg text-center mt-2 flex justify-center flex-wrap md:max-w-[50%] text-patungan-grey font-medium">Pakebareng adalah layanan untuk mengurangi beban biaya langganan premium pada platform tertentu. Temukan partner untuk menghemat pengeluaranmu!</p>

  <div class="flex flex-col md:flex-row items-stretch md:items-center justify-center gap-3 md:gap-6 mt-8 md:mt-16 w-full md:w-auto">
    <a href="#Products"
      class="flex items-center justify-center rounded-full h-12 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange">
      <span class="font-bold text-base md:text-lg leading-5 text-white">Lihat Layanan</span>
      <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}" class="w-5 md:w-6 flex shrink-0" alt="icon">
    </a>

    <a href="#How-It-Works"
      class="flex items-center justify-center rounded-full h-12 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-white border border-patungan-border">
      <span class="font-bold text-base md:text-lg leading-5">Lihat Cara Pesan</span>
    </a>
  </div>
</header>

<img loading="lazy" src="{{asset('assets/images/photos/orang-pakebareng.svg') }}" alt="tes" class="md:w-[80%] md:mx-auto">


<section id="Stats" class="w-full flex justify-center bg-patungan-black">
  <div class="w-full max-w-[1280px] px-6 py-10 md:px-16 md:py-[42px]">
    <div class="grid grid-cols-2 gap-6 md:flex md:items-center md:justify-center md:gap-8">
      <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
        <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">2.209+</p>
        <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total User</p>
      </div>

      <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
        class="hidden md:flex w-6 shrink-0" alt="icon">

      <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
        <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">9/10</p>
        <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Happy Client</p>
      </div>

      <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
        class="hidden md:flex w-6 shrink-0" alt="icon">

      <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
        <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">12</p>
        <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total Services</p>
      </div>

      <img loading="lazy" src="{{ asset('assets/images/icons/star-divider-white.svg') }}"
        class="hidden md:flex w-6 shrink-0" alt="icon">

      <div class="flex flex-col w-full md:w-[222px] gap-[6px] text-center">
        <p class="font-Grifter font-bold text-4xl leading-[42px] md:text-[42px] md:leading-[44px] text-white">4.920+</p>
        <p class="font-medium text-base leading-5 md:text-xl md:leading-[25px] text-patungan-violet">Total Transactions</p>
      </div>
    </div>
  </div>
</section>

{{-- ================================================================= --}}
{{-- =================== SECTION PRODUK DIMULAI DI SINI =================== --}}
{{-- ================================================================= --}}
<section id="Products" class="relative w-full overflow-hidden bg-gray-50/50">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <img loading="lazy" src="{{ asset('assets/images/backgrounds/Ellipse-top.svg') }}" class="hidden md:block absolute top-0 -right-[220px] lg:-right-[337px] z-0" alt="eclipse bg">
        <img loading="lazy" src="{{ asset('assets/images/backgrounds/Ellipse-bottom.svg') }}" class="hidden md:block absolute bottom-0 -left-[180px] lg:-left-[283px] z-0" alt="eclipse bg">
    </div>

    <div class="relative z-10 flex flex-col w-full max-w-[1280px] mx-auto gap-8 px-4 sm:px-6 md:px-10 lg:px-16 py-12 md:py-[100px]">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-8">
            <div class="flex flex-col gap-3 md:gap-5">
                <h2 class="font-bold text-sm md:text-xl text-patungan-red">Our Services</h2>
                <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight">
                    Beragam Account bisa kamu nikmati 🥳
                </p>
            </div>

            <div class="w-full md:w-auto">
                <div class="relative">
                    <input type="text" id="search-input" placeholder="Cari produk..." class="w-full md:w-80 h-14 pl-12 pr-4 rounded-full border border-patungan-border focus:ring-2 focus:ring-patungan-orange focus:border-patungan-orange transition-all duration-300" />
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-8">
            {{-- Produk akan dirender oleh JavaScript di sini --}}
        </div>

        <div id="empty-state" class="hidden col-span-1 sm:col-span-2 lg:col-span-3 text-center py-16">
            <div class="flex justify-center mb-6">
                <div class="relative w-24 h-24">
                    <div class="absolute inset-0 bg-patungan-orange/10 rounded-full animate-ping"></div>
                    <div class="relative flex items-center justify-center w-full h-full bg-patungan-orange/20 rounded-full">
                        <svg class="w-10 h-10 text-patungan-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <h3 class="font-bold text-xl text-gray-700">Produk tidak ditemukan</h3>
            <p class="text-gray-500 mt-2">Coba gunakan kata kunci lain untuk menemukan produk yang Anda cari.</p>
        </div>


        <div class="mt-4 text-center">
            <button id="load-more-btn" class="flex items-center mx-auto rounded-full bg-patungan-orange/10 h-14 px-9 gap-3 justify-center transition-all duration-300 hover:bg-patungan-orange/20">
                <span class="font-bold text-patungan-green">Lihat Semua</span>
                <svg id="loading-spinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-patungan-green hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <img id="load-more-icon" src="{{ asset('assets/images/icons/arrow-right-orange.svg') }}" class="w-6" alt="icon">
            </button>
        </div>
    </div>
</section>
{{-- =============================================================== --}}
{{-- =================== SECTION PRODUK SELESAI DI SINI =================== --}}
{{-- =============================================================== --}}


<section id="How-It-Works" class="flex flex-col md:flex-row py-12 md:py-[100px] w-full max-w-[1280px] mx-auto px-6 md:px-16 gap-6 md:justify-between">
  <div class="relative flex w-full">
    <div class="flex flex-col w-full md:max-w-[510px] gap-6 md:gap-[54px] h-fit md:sticky md:top-20">
      <div class="flex flex-col gap-6 md:gap-8 md:mt-20">
        <div class="flex flex-col gap-3 md:gap-5">
          <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">How it Works</h2>
          <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
            Prosesnya Mudah & Cepat
          </p>
        </div>
        <p class="font-medium text-base md:text-lg text-patungan-grey">
          Kami berkomitmen memberikan layanan terbaik dan pengalaman menarik bagi setiap pelanggan setia kami.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Data pribadi aman</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">beragam pembayaran</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Akun Resmi & legal</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">24/7 Customer services</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Lebih hemat 50%</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Dan masih banyak lainnya</p>
          </div>
        </div>
      </div>

      <a href="#" class="flex items-center rounded-full h-11 md:h-[60px] w-full md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange justify-center">
        <span class="font-bold text-base md:text-lg leading-5 text-white">Pesan Sekarang</span>
        <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}" class="w-5 md:w-6 flex shrink-0" alt="icon">
      </a>
    </div>
  </div>

  <div class="flex flex-col w-full md:max-w-[560px] gap-6 md:gap-8">
    <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
      <div class="flex flex-col gap-4 md:gap-6 p-5 md:p-6">
        <div class="flex items-center gap-3 md:gap-4">
          <span class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">1</span>
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Select Product</p>
        </div>
        <p class="font-medium text-base md:text-lg md:leading-8 text-patungan-grey">
          Pilih layanan langganan yang ingin Anda patungi. Kami menyediakan berbagai pilihan seperti Netflix, Spotify, dan Disney+ dengan harga terjangkau
        </p>
      </div>
      <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
        <img loading="lazy" src="{{ asset('assets/images/thumbnails/select-product.png') }}" class="w-full h-full object-cover object-top" alt="icon">
      </div>
    </div>

    <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
      <div class="flex flex-col gap-4 md:gap-6 p-5 md:p-6">
        <div class="flex items-center gap-3 md:gap-4">
          <span class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">2</span>
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Payment Procces</p>
        </div>
        <p class="font-medium text-base md:text-lg md:leading-8 text-patungan-grey">
          Lakukan pembayaran sesuai nominal yang ditentukan. Anda bisa bergabung dengan grup patungan bersama teman atau pengguna lain.
        </p>
      </div>
      <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
        <img loading="lazy" src="{{ asset('assets/images/thumbnails/payment-process.png') }}" class="w-full h-full object-cover object-top" alt="icon">
      </div>
    </div>

    <div class="card flex flex-col w-full rounded-[24px] md:rounded-[32px] bg-white overflow-hidden">
      <div class="flex flex-col gap-4 md:gap-6 p-5 md:p-6">
        <div class="flex items-center gap-3 md:gap-4">
          <span class="flex w-10 md:w-11 shrink-0 rounded-[100px] h-12 md:h-[56px] bg-patungan-orange/10 justify-center items-center font-bold text-2xl md:text-[32px] leading-[40px] text-patungan-green">3</span>
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-6 md:leading-[25px]">Join Group</p>
        </div>
        <p class="font-medium text-base md:text-lg md:leading-8 text-patungan-grey">
          Setelah pembayaran, Anda akan dimasukkan ke dalam grup patungan sesuai layanan yang dipilih. Nikmati akses layanan bersama dengan biaya lebih hemat.
        </p>
      </div>
      <div class="flex w-full h-40 md:h-[232px] overflow-hidden">
        <img loading="lazy" src="{{ asset('assets/images/thumbnails/join-group.png') }}" class="w-full h-full object-cover object-top" alt="icon">
      </div>
    </div>
  </div>
</section>

<section id="Payment-Method" class="bg-[linear-gradient(69.16deg,#FFFFFF_0.82%,rgba(255,255,255,0)_52.97%)]">
  <div class="Content flex flex-col w-full max-w-[1280px] mx-auto gap-8 md:gap-9 px-6 md:px-16 py-12 md:py-[100px]">
    <div class="flex flex-col items-center text-center">
      <div class="flex flex-col gap-4 md:gap-5">
        <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">Payment Methods</h2>
        <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">Beragam Metode pembayaran</p>

        <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-3 md:gap-6">
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Bank Transfer</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Virtual Account</p>
          </div>
          <div class="flex items-center gap-2">
            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-4 md:w-[18px] flex shrink-0" alt="icon">
            <p class="font-medium text-base md:text-lg leading-[22px] text-patungan-grey">Digital Wallet</p>
          </div>
        </div>
      </div>
    </div>

    <div class="w-full max-w-[1000px] mx-auto overflow-hidden">
      <img loading="lazy"
        src="{{ asset('assets/images/thumbnails/supported-payments.png') }}"
        class="w-full h-auto object-contain object-center"
        alt="Supported payment methods">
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
  ['name' => 'Nabila Reyna', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-1.png', 'text' => 'Patungan akun di sini terpercaya, gak nyesel! Netflix dan Disney+ lancar jaya, harga terjangkau pula!'],
  ['name' => 'Bapak Budi', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-2.png', 'text' => 'Hemat banget patungan akun di sini! Nonton Netflix dan Spotify jadi lebih terjangkau. Proses cepat dan tanpa ribet!'],
  ['name' => 'Ibu Budi', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-3.png', 'text' => 'Layanan patungan akun terbaik! Bisa langganan Netflix dan Disney+ jadi lebih murah. Proses mudah dan aman, rekomendasi banget!'],
  ['name' => 'Murayiki Bazz', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-4.png', 'text' => 'Website ini bikin langganan lebih ringan di kantong. Langsung bisa akses Disney+, Netflix, dan lainnya. Top deh!'],
  ['name' => 'Bimore Atreidess', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-5.png', 'text' => 'Layanan top! Dulu nonton Netflix mahal, sekarang lebih hemat dengan patungan akun. Proses gampang dan cepat!'],
  ['name' => 'Unil Utami', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-6.png', 'text' => 'Bisa nikmatin Spotify dan Disney+ murah banget! Patungan di sini bikin semua jadi mudah dan terpercaya.'],
  ['name' => 'Allison Suzu', 'subtitle' => 'Netflix Subscription', 'photo' => 'photo-7.png', 'text' => 'Solusi buat yang mau langganan akun premium murah. Proses cepat dan aman, Netflix dan Disney+ lancar!'],
  ];
  @endphp

  <div id="Card-Slider"
   class="relative flex flex-col gap-8 md:gap-10 mt-6 md:mt-[30px] overflow-hidden">

    <div id="Top-Slider" class="overflow-hidden">
      <div class="track flex w-max gap-4 md:gap-6 animate-marquee-x pl-2 md:pl-6">
        @foreach ([1,2] as $dup)
        <div class="set flex w-max gap-4 md:gap-6" @if($dup===2) aria-hidden="true" @endif>
          @foreach ($items as $it)
          <div class="card flex flex-col w-[260px] sm:w-[300px] md:w-[322px] h-full shrink-0
                          rounded-2xl md:rounded-3xl p-5 md:p-6 gap-5 md:gap-6 bg-white">
            <div class="flex items-center gap-3">
              <div class="flex w-14 h-14 md:w-16 md:h-16 rounded-full overflow-hidden shrink-0">
                <img loading="lazy" src="{{ asset('assets/images/photos/'.$it['photo']) }}" class="w-full h-full object-cover" alt="{{ $it['name'] }}">
              </div>
              <div>
                <p class="font-semibold text-base md:text-lg leading-[22px]">{{ $it['name'] }}</p>
                <p class="font-semibold text-sm md:text-base leading-5 text-patungan-grey">{{ $it['subtitle'] }}</p>
              </div>
            </div>
            <hr class="border-patungan-border">
            <div class="flex flex-col gap-5 md:gap-6 justify-between h-full">
              <p class="font-semibold leading-7 md:leading-[28px]">“{{ $it['text'] }}”</p>
              <div class="flex items-center gap-[2px]">
                @for ($i=0; $i<5; $i++)
                  <img loading="lazy" src="{{ asset('assets/images/icons/Star.svg') }}" class="w-5 md:w-6" alt="star">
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
      <div class="track flex w-max gap-4 md:gap-6 animate-marquee-x-rtl pr-2 md:pr-6">
        @foreach ([1,2] as $dup)
        <div class="set flex w-max gap-4 md:gap-6" @if($dup===2) aria-hidden="true" @endif>
          @foreach ($items as $it)
          <div class="card flex flex-col w-[260px] sm:w-[300px] md:w-[322px] h-full shrink-0
                          rounded-2xl md:rounded-3xl p-5 md:p-6 gap-5 md:gap-6 bg-white">
            <div class="flex items-center gap-3">
              <div class="flex w-14 h-14 md:w-16 md:h-16 rounded-full overflow-hidden shrink-0">
                <img loading="lazy" src="{{ asset('assets/images/photos/'.$it['photo']) }}" class="w-full h-full object-cover" alt="{{ $it['name'] }}">
              </div>
              <div>
                <p class="font-semibold text-base md:text-lg leading-[22px]">{{ $it['name'] }}</p>
                <p class="font-semibold text-sm md:text-base leading-5 text-patungan-grey">{{ $it['subtitle'] }}</p>
              </div>
            </div>
            <hr class="border-patungan-border">
            <div class="flex flex-col gap-5 md:gap-6 justify-between h-full">
              <p class="font-semibold leading-7 md:leading-[28px]">“{{ $it['text'] }}”</p>
              <div class="flex items-center gap-[2px]">
                @for ($i=0; $i<5; $i++)
                  <img loading="lazy" src="{{ asset('assets/images/icons/Star.svg') }}" class="w-5 md:w-6" alt="star">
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
      <a href="#"
        class="pointer-events-auto flex items-center rounded-full h-11 md:h-[60px] w-full max-w-xs md:w-fit px-6 md:px-9 gap-[6px] bg-patungan-orange justify-center mb-4 md:mb-0">
        <span class="font-bold text-base md:text-lg leading-5 text-white">Pesan Sekarang</span>
        <img loading="lazy" src="{{ asset('assets/images/icons/arrow-right-white.svg') }}" class="w-5 md:w-6" alt="icon">
      </a>
    </div>
  </div>
</section>




<section id="FAQ"
  class="py-12 md:py-[100px] bg-[linear-gradient(270deg,rgba(255,255,255,0.5)_50%,rgba(243,239,245,0)_100%)]">
  <div class="content flex flex-col w-full max-w-[1280px] mx-auto gap-8 md:gap-8 px-6 md:px-16">
    <div class="flex flex-col gap-4 md:gap-5 text-center px-0 md:px-16">
      <h2 class="font-bold text-sm md:text-xl leading-[22px] md:leading-[25px] text-patungan-red">
        Pertanyaan yang Sering Diajukan
      </h2>
      <p class="font-Grifter font-bold text-2xl sm:text-3xl md:text-4xl leading-tight md:leading-[37px]">
        Pertanyaan Umum tentang Layanan Kami
      </p>
    </div>

    <div class="flex flex-col md:flex-row gap-4 md:gap-6">
      <div id="Left-Cards" class="flex-1 flex flex-col gap-4 md:gap-6">
        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">1</p>

          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Kapan periode langganan di Patungan mulai aktif?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>

            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>

        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">3</p>
          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Metode pembayaran apa saja yang tersedia di Patungan?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>
            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>

        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">5</p>
          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Bagaimana jika ada kendala saat proses pembayaran?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>
            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div id="Right-Cards" class="flex-1 flex flex-col gap-4 md:gap-6">
        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">2</p>
          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Bagaimana cara memperpanjang langganan di Patungan?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>
            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>

        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">4</p>
          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Apa yang harus dilakukan jika ada masalah dengan akun langganan?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>
            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>

        <div class="faq-card flex flex-col rounded-2xl md:rounded-3xl p-6 md:p-8 gap-4 bg-white">
          <p class="font-Grifter font-bold text-xl md:text-2xl leading-[22px] md:leading-[25px]">6</p>
          <div class="accordion group flex flex-col transition-all duration-300">
            <label class="flex items-center gap-4 justify-between min-h-[38px] cursor-pointer">
              <input type="checkbox" class="hidden" checked>
              <h3 class="font-Grifter text-base md:text-lg leading-[22px] md:leading-[25px] break-words">
                Bagaimana cara memperpanjang langganan di Patungan?
              </h3>
              <img loading="lazy" src="{{ asset('assets/images/icons/arrow-head-down-black.svg') }}"
                class="w-5 md:w-6 flex shrink-0 group-has-[:checked]:-rotate-180 transition-all duration-300"
                alt="icon">
            </label>
            <div class="mt-3 md:mt-4 overflow-hidden max-h-0 group-has-[:checked]:max-h-[600px] transition-[max-height] duration-300">
              <p class="font-semibold text-sm md:text-base leading-[22px] md:leading-[25px]">
                Langganan Anda akan aktif segera setelah pembayaran berhasil diproses. Anda akan menerima email konfirmasi berisi detailnya.
              </p>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
</section>



<img loading="lazy" src="{{asset('assets/images/photos/footer-image.svg') }}" alt="footer image" class="md:w-[50%] mx-auto md:-mb-6 w-[80%] -mb-3">
<footer class="py-12 md:py-[52px] bg-[linear-gradient(277.6deg,#FFFFFF_0.22%,#F5F3F6_21.18%)]">
  <div class="w-full max-w-[1280px] mx-auto px-6 md:px-[52px] flex flex-col items-center gap-6 md:gap-8">

    <a href="#" class="inline-flex">
      <img loading="lazy" src="{{asset('assets/images/logos/logo.svg') }}" class="h-9 md:h-10" alt="Pakebareng.id logo">
    </a>

    <ul class="flex flex-wrap items-center justify-center gap-4 md:gap-6 text-sm md:text-base font-medium">
      <li><a href="#" class="text-patungan-grey hover:text-patungan-black transition-all duration-300">Beranda</a></li>
      <li><a href="#" class="text-patungan-grey hover:text-patungan-black transition-all duration-300">Tentang Kami</a></li>
      <li><a href="#" class="text-patungan-grey hover:text-patungan-black transition-all duration-300">Produk</a></li>
      <li><a href="#" class="text-patungan-grey hover:text-patungan-black transition-all duration-300">Testimoni</a></li>
      <li><a href="#" class="text-patungan-grey hover:text-patungan-black transition-all duration-300">FAQ</a></li>
    </ul>

    <div class="flex items-center justify-center gap-4 md:gap-5">
      <a href="#" aria-label="Instagram" class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-patungan-border/30 flex items-center justify-center">
        <img loading="lazy" src="{{ asset('assets/images/icons/instagram.svg') }}" class="w-5 md:w-6" alt="instagram icon">
      </a>
      <a href="#" aria-label="WhatsApp" class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-patungan-border/30 flex items-center justify-center">
        <img loading="lazy" src="{{ asset('assets/images/icons/whatsapp.svg') }}" class="w-5 md:w-6" alt="whatsapp icon">
      </a>
      <a href="#" aria-label="Tiktok" class="w-9 h-9 md:w-10 md:h-10 rounded-full border border-patungan-border/30 flex items-center justify-center">
        <img loading="lazy" src="{{ asset('assets/images/icons/tiktok.svg') }}" class="w-5 md:w-6" alt="tiktok icon">
      </a>
    </div>

    <p class="max-w-[740px] text-center font-medium leading-[25px] text-patungan-grey">
      Pakebareng adalah layanan untuk mengurangi beban biaya langganan premium pada
      platform tertentu. Temukan partner untuk menghemat pengeluaranmu!
    </p>

    <p class="text-center font-medium leading-5 text-patungan-grey">
      ©2025 Pakebareng.id
    </p>
  </div>
</footer>


@endsection

@push('after-scripts')
<script src="{{ asset('js/accordion.js') }}"></script>
<script>
  const texts = document.querySelectorAll('#slider span');
  const sliderContainer = document.getElementById('slider-container');
  const slider = document.getElementById('slider');
  let currentIndex = 0;

  function updateSlider() {
    const currentText = texts[currentIndex];
    const containerWidth = currentText.offsetWidth;

    // Smoothly update the container's width
    sliderContainer.style.transition = 'width 300ms';
    sliderContainer.style.width = containerWidth + 'px';

    // Calculate the correct offset based on each text width
    let offset = 0;
    for (let i = 0; i < currentIndex; i++) {
      offset += texts[i].offsetWidth;
    }

    // Slide the text horizontally to the correct position
    slider.style.transform = `translateX(-${offset}px)`;

    // Move to the next text after 1s
    currentIndex = (currentIndex + 1) % texts.length;
  }

  // Set initial width and position on page load
  function setInitialWidth() {
    const firstText = texts[0];
    sliderContainer.style.width = firstText.offsetWidth + 'px';
  }

  // Ensure the width is correct when the page loads
  window.addEventListener('load', () => {
    setInitialWidth();
    // Start the slider interval after setting initial width
    setInterval(updateSlider, 2000);
  });
</script>

{{-- SCRIPT UNTUK FITUR PRODUK --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let allProducts = @json($newProducts->items()); 
        let currentPage = 1;
        let lastPage = {{ $newProducts->lastPage() }};
        let isLoading = false;

        // --- Element References ---
        const grid = document.getElementById('product-grid');
        const loadMoreBtn = document.getElementById('load-more-btn');
        const spinner = document.getElementById('loading-spinner');
        const loadMoreIcon = document.getElementById('load-more-icon');
        const searchInput = document.getElementById('search-input');
        const emptyState = document.getElementById('empty-state');
        
        // --- Helper Functions ---
        
        // Fungsi untuk merender satu kartu produk
        const createProductCard = (product) => {
            const priceFormatted = new Intl.NumberFormat('id-ID').format(product.price_per_person);
            const thumbnailUrl = product.thumbnail ? `/storage/${product.thumbnail}` : 'https://via.placeholder.com/400x180';
            const photoUrl = product.photo ? `/storage/${product.photo}` : 'https://via.placeholder.com/62x62';
            const detailUrl = `{{ url('/details') }}/${product.slug}`;

            return `
            <a href="${detailUrl}" class="product-card group flex flex-col rounded-[32px] overflow-hidden bg-white shadow-sm border border-transparent hover:border-patungan-orange transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="w-full h-44 flex-shrink-0 overflow-hidden">
                    <img loading="lazy" src="${thumbnailUrl}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="thumbnail">
                </div>
                <div class="flex flex-col p-6 gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-[62px] h-[62px] flex-shrink-0 rounded-xl overflow-hidden p-1 bg-gray-100">
                            <img loading="lazy" src="${photoUrl}" class="w-full h-full object-contain" alt="icon">
                        </div>
                        <div>
                            <p class="font-bold text-xl leading-[25px]">${product.name}</p>
                            <div class="flex items-center gap-1 mt-1">
                                <img loading="lazy" src="{{ asset('assets/images/icons/Star.svg') }}" class="w-6" alt="star">
                                <p class="font-bold text-lg">4.9</p>
                                <p class="font-semibold text-sm text-gray-500">(2k+)</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col rounded-2xl border border-gray-200 p-4 gap-4">
                        <div class="flex items-center justify-between">
                            <p class="font-extrabold text-2xl text-patungan-green">Rp ${priceFormatted}</p>
                            <div class="flex items-center rounded-lg py-1 px-3 gap-1 bg-patungan-red/10">
                                <img loading="lazy" src="{{ asset('assets/images/icons/clock-red.svg') }}" class="w-5" alt="clock">
                                <p class="font-bold text-sm text-patungan-red">${product.duration} Bulan</p>
                            </div>
                        </div>
                        <hr class="border-gray-200/60">
                        <div class="flex items-center gap-2">
                            <img loading="lazy" src="{{ asset('assets/images/icons/verify-green.svg') }}" class="w-[18px]" alt="verify">
                            <p class="font-medium text-base text-gray-600">Garansi Akun</p>
                        </div>
                    </div>
                </div>
            </a>
            `;
        };

        // Fungsi untuk merender semua produk ke dalam grid
        const renderProducts = (products) => {
            if (products.length === 0) {
                grid.innerHTML = '';
                emptyState.style.display = 'block';
            } else {
                emptyState.style.display = 'none';
                grid.innerHTML = products.map(createProductCard).join('');
            }
        };

        // --- Event Listeners ---

        // Event listener untuk tombol "Lihat Semua"
        loadMoreBtn.addEventListener('click', async () => {
            if (isLoading || currentPage >= lastPage) return;

            isLoading = true;
            spinner.classList.remove('hidden');
            loadMoreIcon.classList.add('hidden');
            loadMoreBtn.disabled = true;

            currentPage++;

            try {
                const response = await fetch(`{{ route('api.products') }}?page=${currentPage}`);
                const data = await response.json();
                
                allProducts.push(...data.data);
                lastPage = data.last_page;
                // Hanya render produk terbaru jika tidak sedang mencari
                if (!searchInput.value) {
                    renderProducts(allProducts);
                }

                if (currentPage >= lastPage) {
                    loadMoreBtn.style.display = 'none';
                }
            } catch (error) {
                console.error('Gagal memuat produk:', error);
                currentPage--; // Kembalikan page jika gagal
            } finally {
                isLoading = false;
                spinner.classList.add('hidden');
                loadMoreIcon.classList.remove('hidden');
                loadMoreBtn.disabled = false;
            }
        });

        // Event listener untuk input pencarian
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            if (searchTerm) {
                loadMoreBtn.style.display = 'none'; // Sembunyikan tombol saat mencari
                const filteredProducts = allProducts.filter(product => 
                    product.name.toLowerCase().includes(searchTerm)
                );
                renderProducts(filteredProducts);
            } else {
                // Tampilkan kembali tombol jika search kosong & masih ada data
                if (currentPage < lastPage) {
                    loadMoreBtn.style.display = 'flex';
                }
                renderProducts(allProducts);
            }
        });

        // --- Initial Render ---
        renderProducts(allProducts);
        if (currentPage >= lastPage) {
            loadMoreBtn.style.display = 'none';
        }
    });
</script>
@endpush