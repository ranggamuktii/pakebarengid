@extends('layouts.master')

@php
$pageTitle = 'FAQ - Pertanyaan Seputar Akun Sharing Premium | Pakebareng';
$pageDescription = 'Temukan jawaban untuk pertanyaan seputar akun sharing, akun sharing Netflix, Spotify, YouTube Premium. Panduan lengkap cara beli, garansi, keamanan, dan legalitas akun premium murah di Pakebareng.';
@endphp

@section('content')
<x-navbar />

{{-- Header --}}
<section class="bg-green-600 text-white py-20 -mt-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-32 h-32 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-40 h-40 bg-white rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-block bg-white text-green-600 px-5 py-2.5 rounded-full mb-6 shadow-lg transform transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-xl cursor-default">
                <span class="font-semibold text-sm tracking-wide">💬 FAQ</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-5 leading-tight transform transition-all duration-300 ease-in-out hover:scale-[1.02]">
                Frequently Asked Questions
            </h1>
            <p class="text-lg md:text-xl text-green-50 leading-relaxed">
                Temukan jawaban untuk pertanyaan seputar akun sharing premium di Pakebareng
            </p>
        </div>
    </div>
</section>

{{-- FAQ Sections --}}
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4 max-w-5xl">

        {{-- Tentang Pakebareng --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Tentang Pakebareng
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apa itu Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Pakebareng adalah platform pembelian akun premium terpercaya di Indonesia. Kami menyediakan akun premium pribadi untuk Netflix, Spotify, YouTube Premium, Disney+, Canva Pro, CapCut, ChatGPT, Zoom, Drakor.id, Alight Motion, Picsart, dan berbagai layanan premium lainnya dengan harga terjangkau. Setiap akun adalah untuk penggunaan pribadi Anda sendiri, bukan sistem patungan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah Pakebareng legal dan aman?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, Pakebareng 100% legal dan aman. Semua akun dibeli secara resmi dan ditangani oleh tim profesional. Anda mendapatkan akun premium pribadi untuk penggunaan sendiri. Data pribadi Anda aman dan tidak akan dibagikan ke pihak lain.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara kerja pembelian di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Di Pakebareng, Anda membeli akun premium pribadi untuk diri sendiri, bukan sistem patungan. Prosesnya sangat mudah:<br><br>
                            1. Pilih produk yang Anda inginkan<br>
                            2. Pilih durasi pembelian<br>
                            3. Bayar via QRIS<br>
                            4. Akun dikirim ke WhatsApp/Email Anda<br>
                            5. Langsung bisa digunakan untuk kebutuhan pribadi Anda
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apa keuntungan menggunakan Pakebareng dibanding platform lain?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Keuntungan menggunakan Pakebareng:<br><br>
                            • Harga lebih terjangkau dibanding beli langsung<br>
                            • Customer support 24/7 via WhatsApp<br>
                            • Garansi 100% selama masa aktif<br>
                            • Pembayaran mudah via QRIS tanpa kartu kredit<br>
                            • Akun dikirim cepat maksimal 24 jam<br>
                            • Proses pembelian cepat tanpa perlu daftar akun<br>
                            • Semua akun dijamin original dan legal
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah saya perlu mendaftar akun di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            TIDAK perlu! Ini adalah salah satu keunggulan Pakebareng. Anda bisa langsung melakukan pembelian tanpa harus mendaftar akun terlebih dahulu. Cukup pilih produk, bayar via QRIS, dan akun premium akan langsung dikirim ke WhatsApp atau email Anda. Proses cepat dan praktis!
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Pembelian & Pembayaran --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Pembelian & Pembayaran
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara membeli akun premium di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Cara membeli sangat mudah:<br><br>
                            1. Pilih produk yang diinginkan (Netflix, Spotify, dll)<br>
                            2. Pilih durasi pembelian<br>
                            3. Isi data diri, email, dan nomor WhatsApp<br>
                            4. Bayar via QRIS<br>
                            5. Akun akan dikirim ke WhatsApp/Email Anda dalam 1-24 jam<br><br>
                            Tidak perlu mendaftar akun, langsung checkout dan bayar!
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Metode pembayaran apa saja yang tersedia?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Pembayaran di Pakebareng hanya melalui QRIS. Dengan satu kode QRIS, Anda bisa bayar menggunakan berbagai aplikasi seperti:<br><br>
                            • E-wallet: GoPay, OVO, DANA, ShopeePay, LinkAja<br>
                            • Mobile Banking: BCA Mobile, Livin by Mandiri, BRImo, dll<br>
                            • Aplikasi lainnya yang support QRIS<br><br>
                            Sangat mudah, cepat, dan aman!
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah bisa beli tanpa kartu kredit?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tentu! Anda TIDAK perlu kartu kredit untuk membeli di Pakebareng. Pembayaran via QRIS bisa menggunakan e-wallet atau mobile banking yang Anda miliki. Sangat cocok untuk pelajar, mahasiswa, atau siapa saja yang tidak memiliki kartu kredit.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Berapa lama proses verifikasi pembayaran?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Pembayaran via QRIS biasanya terverifikasi otomatis dalam hitungan detik hingga beberapa menit setelah Anda scan dan bayar. Sistem kami akan langsung mendeteksi pembayaran yang masuk dan mulai memproses pesanan Anda.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah ada biaya tambahan atau biaya tersembunyi?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tidak ada biaya tersembunyi. Harga yang tertera di website adalah harga final yang harus Anda bayar. Tidak ada biaya admin, biaya pengiriman, atau biaya tambahan lainnya. Kami berkomitmen untuk transparansi harga kepada pelanggan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah bisa request refund atau pengembalian dana?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Refund hanya bisa diproses dalam kondisi tertentu, seperti akun tidak dikirim dalam 24 jam, akun tidak bisa digunakan sama sekali, atau kesalahan teknis dari pihak kami. Refund tidak berlaku untuk kesalahan input data dari customer atau perubahan pikiran setelah akun dikirim. Hubungi CS untuk proses refund.
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Produk & Layanan --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Produk & Layanan
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Produk apa saja yang tersedia?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Produk yang tersedia di Pakebareng:<br><br>
                            • Netflix<br>
                            • Spotify Premium<br>
                            • YouTube Premium<br>
                            • Disney+ Hotstar<br>
                            • Canva Pro<br>
                            • ChatGPT Plus<br>
                            • Zoom Meet<br>
                            • CapCut Pro<br>
                            • Drakor.id<br>
                            • Alight Motion<br>
                            • Picsart<br><br>
                            Semua produk premium original dengan harga terjangkau dan bergaransi.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah ada garansi jika akun bermasalah?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, kami memberikan garansi 100% selama masa aktif. Jika akun bermasalah selama masa aktif, caranya:<br><br>
                            1. Screenshot halaman profil akun yang bermasalah<br>
                            2. Kirim screenshot ke email admin kami<br>
                            3. Jelaskan masalah yang terjadi<br>
                            4. Tim kami akan merespon dan mengganti akun maksimal 24 jam<br><br>
                            Garansi 100% selama masa aktif!
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah tersedia paket bundling atau diskon khusus?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya! Kami sering menyediakan paket bundling (misal Netflix + Spotify), diskon untuk durasi langganan lebih lama (3 bulan, 6 bulan, 12 bulan), dan voucher promo khusus untuk member baru atau event tertentu. Follow Instagram dan subscribe newsletter kami untuk update promo terbaru.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara menggunakan kode voucher atau kupon diskon?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Saat checkout, akan ada kolom "Kode Voucher" atau "Kode Promo". Masukkan kode voucher yang Anda miliki, klik "Terapkan", dan diskon akan otomatis dipotong dari total pembayaran. Pastikan kode voucher masih aktif dan sesuai dengan ketentuan yang berlaku.
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Teknis & Support --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Teknis & Support
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Kapan periode langganan saya di Pakebareng mulai aktif?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Periode pembelian dimulai sejak akun dikirimkan ke WhatsApp/Email Anda. Informasi detail tanggal mulai dan berakhirnya akan tertera dalam pesan pengiriman akun yang kami kirimkan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Berapa lama akun dikirim setelah pembayaran?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Setelah pembayaran terverifikasi, akun akan dikirim ke WhatsApp dan Email Anda dalam waktu maksimal 1x24 jam. Untuk pemesanan di jam kerja, biasanya akun dikirim lebih cepat, sekitar 1-6 jam saja.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana jika lupa password atau email akun?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika lupa password akun premium yang Anda beli, coba cek terlebih dahulu di halaman profil akun tersebut (biasanya ada menu pengaturan/settings). Jika masih bermasalah, hubungi customer support kami via WhatsApp atau email dengan data pembelian Anda.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara melaporkan akun yang bermasalah?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika akun bermasalah, hubungi customer support kami dengan langkah berikut:<br><br>
                            1. Screenshot halaman profil akun yang bermasalah<br>
                            2. Kirim screenshot ke email admin kami<br>
                            3. Sertakan deskripsi masalah yang dialami<br>
                            4. Sertakan screenshot error jika ada<br><br>
                            Tim kami akan segera membantu pengecekan dan solusi maksimal 24 jam.
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Keamanan & Privasi --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Keamanan & Privasi
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah data pribadi saya aman di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Sangat aman. Semua data pribadi Anda (email, nomor HP, data pembayaran) dienkripsi dan disimpan di server yang aman. Kami tidak akan membagikan data Anda ke pihak ketiga tanpa izin. Pembayaran via QRIS menggunakan sistem yang aman dan terpercaya.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah akun sharing aman dari hack atau pencurian?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Akun yang kami berikan sangat aman. Untuk keamanan maksimal, JANGAN PERNAH ganti password atau ubah data akun yang kami berikan. Jangan share kredensial akun ke orang lain. Jika ada aktivitas mencurigakan, segera hubungi CS kami.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah Pakebareng menyimpan data pembayaran saya?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            TIDAK. Pembayaran via QRIS diproses langsung oleh sistem payment yang aman. Pakebareng tidak pernah menyimpan atau memiliki akses ke data pembayaran Anda. Semua transaksi dienkripsi dengan standar keamanan tinggi.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana jika ada yang menggunakan akun saya tanpa izin?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika ada aktivitas mencurigakan pada akun premium yang Anda beli, segera hubungi customer support kami via WhatsApp atau email dengan data pembelian Anda. Kami akan membantu mengamankan akun Anda dan melakukan investigasi.
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Legalitas & Kebijakan --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Legalitas & Kebijakan
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah pembelian akun premium di Pakebareng legal?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, 100% legal. Semua akun premium yang kami jual dibeli secara resmi dari penyedia layanan. Kami adalah platform pembelian akun premium terpercaya yang beroperasi sesuai hukum yang berlaku di Indonesia.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah Pakebareng terdaftar resmi dan legal?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, Pakebareng adalah platform legal yang beroperasi sesuai hukum yang berlaku di Indonesia. Kami menyediakan layanan intermediary untuk memfasilitasi akun sharing yang diperbolehkan oleh penyedia layanan premium. Semua transaksi tercatat dan transparan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apa konsekuensi jika melanggar ketentuan penggunaan?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika Anda melanggar terms of service Pakebareng (seperti: ganti password akun, jual ulang akun, share ke pihak ketiga, aktivitas ilegal), kami berhak menonaktifkan akun tanpa refund. Untuk pelanggaran berat, kami juga bisa melakukan tindakan hukum sesuai peraturan yang berlaku.
                        </p>
                    </div>
                </details>
            </div>
        </div>

    </div>
</section>

{{-- CTA --}}
<section class="bg-gradient-to-b from-white to-gray-50 py-20">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Masih Ada Pertanyaan?
            </h2>
            <p class="text-gray-600 text-lg mb-10">
                Tim customer support kami siap membantu Anda 24/7
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#" class="group inline-flex items-center px-8 py-4 bg-green-600 text-white font-semibold rounded-xl shadow-md transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-lg hover:bg-green-700">
                    <svg class="w-5 h-5 mr-2 transform transition-transform duration-300 ease-in-out group-hover:rotate-12" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                    <span>WhatsApp Support</span>
                </a>
                <a href="#" class="group inline-flex items-center px-8 py-4 bg-white text-green-600 font-semibold rounded-xl border-2 border-green-600 shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md hover:bg-green-50">
                    <span>Lihat Semua Produk</span>
                    <svg class="w-5 h-5 ml-2 transform transition-transform duration-300 ease-in-out group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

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
                "text": "Pakebareng adalah platform pembelian akun premium terpercaya di Indonesia. Kami menyediakan akun premium pribadi untuk Netflix, Spotify, YouTube Premium, Disney+, Canva Pro, CapCut, ChatGPT, Zoom, Drakor.id, Alight Motion, Picsart, dan berbagai layanan premium lainnya dengan harga terjangkau. Setiap akun adalah untuk penggunaan pribadi Anda sendiri, bukan sistem patungan."
            }
        }, {
            "@type": "Question",
            "name": "Apakah Pakebareng legal dan aman?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, Pakebareng 100% legal dan aman. Semua akun dibeli secara resmi dan ditangani oleh tim profesional. Anda mendapatkan akun premium pribadi untuk penggunaan sendiri. Data pribadi Anda aman dan tidak akan dibagikan ke pihak lain."
            }
        }, {
            "@type": "Question",
            "name": "Bagaimana cara membeli akun premium di Pakebareng?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Cara membeli sangat mudah: 1) Pilih produk yang diinginkan, 2) Pilih durasi pembelian, 3) Isi data diri, email, dan nomor WhatsApp, 4) Bayar via QRIS, 5) Akun akan dikirim ke WhatsApp/Email Anda dalam 1-24 jam. Tidak perlu mendaftar akun, langsung checkout dan bayar!"
            }
        }, {
            "@type": "Question",
            "name": "Metode pembayaran apa saja yang tersedia?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Pembayaran di Pakebareng hanya melalui QRIS. Dengan satu kode QRIS, Anda bisa bayar menggunakan berbagai aplikasi seperti GoPay, OVO, DANA, ShopeePay, LinkAja, BCA Mobile, Livin by Mandiri, BRImo, dan aplikasi lainnya yang support QRIS. Sangat mudah, cepat, dan aman!"
            }
        }, {
            "@type": "Question",
            "name": "Apakah bisa beli tanpa kartu kredit?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tentu! Anda TIDAK perlu kartu kredit untuk membeli di Pakebareng. Pembayaran via QRIS bisa menggunakan e-wallet atau mobile banking yang Anda miliki. Sangat cocok untuk pelajar, mahasiswa, atau siapa saja yang tidak memiliki kartu kredit."
            }
        }, {
            "@type": "Question",
            "name": "Produk apa saja yang tersedia?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Produk yang tersedia di Pakebareng: Netflix, Spotify Premium, YouTube Premium, Disney+ Hotstar, Canva Pro, ChatGPT Plus, Zoom Meet, CapCut Pro, Drakor.id, Alight Motion, dan Picsart. Semua produk premium original dengan harga terjangkau dan bergaransi."
            }
        }, {
            "@type": "Question",
            "name": "Apakah ada garansi jika akun bermasalah?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, kami memberikan garansi 100% selama masa aktif. Jika akun bermasalah, screenshot halaman profil akun dan kirim ke email admin kami beserta penjelasan masalahnya. Tim kami akan merespon dan mengganti akun maksimal 24 jam."
            }
        }, {
            "@type": "Question",
            "name": "Berapa lama akun dikirim setelah pembayaran?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Setelah pembayaran terverifikasi, akun akan dikirim ke WhatsApp dan Email Anda dalam waktu maksimal 1x24 jam. Untuk pemesanan di jam kerja, biasanya akun dikirim lebih cepat, sekitar 1-6 jam saja."
            }
        }, {
            "@type": "Question",
            "name": "Apakah perlu mendaftar akun untuk membeli?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "TIDAK perlu! Ini adalah salah satu keunggulan Pakebareng. Anda bisa langsung melakukan pembelian tanpa harus mendaftar akun terlebih dahulu. Cukup pilih produk, bayar via QRIS, dan akun premium akan langsung dikirim ke WhatsApp atau email Anda. Proses cepat dan praktis!"
            }
        }]
    }
</script>
@endpush