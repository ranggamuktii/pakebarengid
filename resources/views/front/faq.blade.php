@extends('layouts.master')

@php
$pageTitle = 'FAQ - Pertanyaan Seputar Akun Sharing & Patungan Premium | Pakebareng';
$pageDescription = 'Temukan jawaban untuk pertanyaan seputar akun sharing, patungan Netflix, Spotify, YouTube Premium. Panduan lengkap cara beli, garansi, keamanan, dan legalitas akun premium murah di Pakebareng.';
@endphp

@section('content')
<x-navbar />

<main class="flex flex-col w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 mt-12 mb-16">
    {{-- Header --}}
    <div class="text-center space-y-4">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900">
            Frequently Asked Questions
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Pertanyaan yang sering ditanyakan seputar akun sharing dan patungan premium di Pakebareng
        </p>
    </div>

    {{-- FAQ Sections --}}
    <div class="space-y-6">
        {{-- Tentang Pakebareng --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-patungan-primary to-green-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">Tentang Pakebareng</h2>
            </div>
            <div class="p-6 space-y-4">
                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Apa itu Pakebareng?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Pakebareng adalah platform akun sharing dan patungan premium terpercaya di Indonesia. Kami menyediakan layanan berlangganan Netflix, Spotify, YouTube Premium, Disney+, Canva Pro, dan berbagai akun premium lainnya dengan harga lebih murah hingga 70% dari harga normal melalui sistem patungan yang aman dan legal.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Apakah Pakebareng legal dan aman?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Ya, Pakebareng 100% legal dan aman. Kami menggunakan sistem family plan dan group subscription yang diperbolehkan oleh penyedia layanan. Semua akun dibeli resmi dan ditangani oleh tim profesional. Data pribadi Anda aman dan tidak akan dibagikan ke pihak lain.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Bagaimana cara kerja sistem patungan?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Sistem patungan bekerja dengan membagi biaya langganan premium dengan beberapa pengguna lain. Misalnya, paket family Netflix untuk 4 orang, biayanya dibagi 4 sehingga masing-masing hanya bayar 25% dari harga normal. Anda tetap mendapat akses penuh ke semua fitur premium tanpa batasan.
                    </p>
                </details>
            </div>
        </div>

        {{-- Pembelian & Pembayaran --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">Pembelian & Pembayaran</h2>
            </div>
            <div class="p-6 space-y-4">
                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Bagaimana cara membeli akun premium di Pakebareng?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Cara membeli sangat mudah: 1) Pilih produk yang diinginkan (Netflix, Spotify, dll), 2) Pilih paket dan durasi berlangganan, 3) Isi data diri dan email, 4) Pilih metode pembayaran, 5) Selesaikan pembayaran, 6) Akun akan dikirim ke email Anda dalam 1-24 jam.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Metode pembayaran apa saja yang tersedia?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Kami menerima berbagai metode pembayaran: Transfer Bank (BCA, Mandiri, BRI, BNI), E-wallet (OVO, GoPay, DANA, ShopeePay), QRIS, dan Virtual Account. Semua pembayaran aman melalui payment gateway Midtrans yang terpercaya.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Apakah bisa beli tanpa kartu kredit?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Tentu! Anda TIDAK perlu kartu kredit untuk berlangganan di Pakebareng. Semua metode pembayaran kami (transfer bank, e-wallet, QRIS) tidak memerlukan kartu kredit. Sangat cocok untuk pelajar, mahasiswa, atau siapa saja yang tidak memiliki kartu kredit.
                    </p>
                </details>
            </div>
        </div>

        {{-- Produk & Layanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">Produk & Layanan</h2>
            </div>
            <div class="p-6 space-y-4">
                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Produk apa saja yang tersedia?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Kami menyediakan Netflix, Spotify Premium, YouTube Premium, Disney+ Hotstar, Viu Premium, Canva Pro, Grammarly Premium, Microsoft 365, Google Drive Unlimited, ChatGPT Plus, Zoom Pro, VPN Premium, dan banyak lagi. Semua produk premium dengan harga murah dan bergaransi.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Berapa harga Netflix murah di Pakebareng?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Harga Netflix di Pakebareng sangat terjangkau, mulai dari Rp 25.000/bulan untuk paket sharing. Hemat hingga 70% dibanding langganan langsung. Semua paket Netflix anti hold, support 4K UHD, dan bisa digunakan di TV, HP, laptop.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Apakah ada garansi jika akun bermasalah?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Ya, kami memberikan garansi 100% selama masa aktif berlangganan. Jika akun bermasalah (tidak bisa login, kena hold, dll), kami akan replace akun baru GRATIS atau refund sesuai kebijakan. Customer support kami siap membantu 24/7 via WhatsApp.
                    </p>
                </details>
            </div>
        </div>

        {{-- Teknis & Support --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">Teknis & Support</h2>
            </div>
            <div class="p-6 space-y-4">
                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Berapa lama akun dikirim setelah pembayaran?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Akun akan dikirim ke email Anda dalam waktu maksimal 1-24 jam setelah pembayaran terkonfirmasi. Untuk pembelian di jam kerja (09.00-21.00 WIB), biasanya akun dikirim dalam 1-3 jam. Anda bisa cek status pesanan di dashboard atau halaman tracking booking.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Bagaimana jika lupa password atau email akun?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Jangan khawatir! Login ke dashboard Pakebareng Anda, pilih menu "Langganan Saya", di sana semua detail akun premium Anda tersimpan (email, password, profile). Jika masih kesulitan, hubungi customer support kami via WhatsApp dan kami akan bantu reset akun Anda.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Apakah bisa dipakai di semua device (HP, TV, Laptop)?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Ya, semua akun premium kami support multi-device. Anda bisa menggunakan di HP Android/iOS, Smart TV, laptop Windows/Mac, tablet, dll. Untuk streaming (Netflix, Disney+), umumnya bisa 1-2 device simultaneous tergantung paket yang dipilih. Detailnya ada di deskripsi produk.
                    </p>
                </details>

                <details class="group">
                    <summary class="cursor-pointer list-none flex justify-between items-center font-semibold text-gray-900 hover:text-patungan-primary transition-colors">
                        <span>Bagaimana cara perpanjang langganan?</span>
                        <span class="transition group-open:rotate-180">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        Perpanjangan sangat mudah! Login ke dashboard, pilih langganan yang mau diperpanjang, klik "Perpanjang", pilih durasi, bayar, selesai. Sistem akan otomatis extend masa aktif akun Anda. Kami juga akan kirim reminder H-3 dan H-1 sebelum masa aktif habis via email dan WhatsApp.
                    </p>
                </details>
            </div>
        </div>
    </div>

    {{-- CTA --}}
    <div class="bg-gradient-to-r from-patungan-primary to-green-600 rounded-2xl p-8 text-center text-white">
        <h2 class="text-2xl md:text-3xl font-bold mb-4">
            Masih Ada Pertanyaan?
        </h2>
        <p class="text-lg mb-6 opacity-90">
            Tim customer support kami siap membantu Anda 24/7
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center justify-center px-8 py-3 bg-white text-patungan-primary font-semibold rounded-xl hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                </svg>
                WhatsApp Support
            </a>
            <a href="{{ url('/products') }}" class="inline-flex items-center justify-center px-8 py-3 bg-transparent border-2 border-white text-white font-semibold rounded-xl hover:bg-white hover:text-patungan-primary transition-colors">
                Lihat Semua Produk
            </a>
        </div>
    </div>
</main>

<x-footer />

@endsection

@push('after-scripts')
{{-- FAQ Schema for Rich Snippets in Google Search --}}
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [{
            "@type": "Question",
            "name": "Apa itu Pakebareng?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Pakebareng adalah platform akun sharing dan patungan premium terpercaya di Indonesia. Kami menyediakan layanan berlangganan Netflix, Spotify, YouTube Premium, Disney+, Canva Pro, dan berbagai akun premium lainnya dengan harga lebih murah hingga 70% dari harga normal melalui sistem patungan yang aman dan legal."
            }
        }, {
            "@type": "Question",
            "name": "Apakah Pakebareng legal dan aman?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, Pakebareng 100% legal dan aman. Kami menggunakan sistem family plan dan group subscription yang diperbolehkan oleh penyedia layanan. Semua akun dibeli resmi dan ditangani oleh tim profesional. Data pribadi Anda aman dan tidak akan dibagikan ke pihak lain."
            }
        }, {
            "@type": "Question",
            "name": "Bagaimana cara kerja sistem patungan?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Sistem patungan bekerja dengan membagi biaya langganan premium dengan beberapa pengguna lain. Misalnya, paket family Netflix untuk 4 orang, biayanya dibagi 4 sehingga masing-masing hanya bayar 25% dari harga normal. Anda tetap mendapat akses penuh ke semua fitur premium tanpa batasan."
            }
        }, {
            "@type": "Question",
            "name": "Bagaimana cara membeli akun premium di Pakebareng?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Cara membeli sangat mudah: 1) Pilih produk yang diinginkan (Netflix, Spotify, dll), 2) Pilih paket dan durasi berlangganan, 3) Isi data diri dan email, 4) Pilih metode pembayaran, 5) Selesaikan pembayaran, 6) Akun akan dikirim ke email Anda dalam 1-24 jam."
            }
        }, {
            "@type": "Question",
            "name": "Apakah bisa beli tanpa kartu kredit?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tentu! Anda TIDAK perlu kartu kredit untuk berlangganan di Pakebareng. Semua metode pembayaran kami (transfer bank, e-wallet, QRIS) tidak memerlukan kartu kredit. Sangat cocok untuk pelajar, mahasiswa, atau siapa saja yang tidak memiliki kartu kredit."
            }
        }, {
            "@type": "Question",
            "name": "Berapa harga Netflix murah di Pakebareng?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Harga Netflix di Pakebareng sangat terjangkau, mulai dari Rp 25.000/bulan untuk paket sharing. Hemat hingga 70% dibanding langganan langsung. Semua paket Netflix anti hold, support 4K UHD, dan bisa digunakan di TV, HP, laptop."
            }
        }, {
            "@type": "Question",
            "name": "Apakah ada garansi jika akun bermasalah?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, kami memberikan garansi 100% selama masa aktif berlangganan. Jika akun bermasalah (tidak bisa login, kena hold, dll), kami akan replace akun baru GRATIS atau refund sesuai kebijakan. Customer support kami siap membantu 24/7 via WhatsApp."
            }
        }, {
            "@type": "Question",
            "name": "Berapa lama akun dikirim setelah pembayaran?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Akun akan dikirim ke email Anda dalam waktu maksimal 1-24 jam setelah pembayaran terkonfirmasi. Untuk pembelian di jam kerja (09.00-21.00 WIB), biasanya akun dikirim dalam 1-3 jam."
            }
        }, {
            "@type": "Question",
            "name": "Apakah bisa dipakai di semua device (HP, TV, Laptop)?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, semua akun premium kami support multi-device. Anda bisa menggunakan di HP Android/iOS, Smart TV, laptop Windows/Mac, tablet, dll. Untuk streaming (Netflix, Disney+), umumnya bisa 1-2 device simultaneous tergantung paket yang dipilih."
            }
        }]
    }
</script>
@endpush