@extends('layouts.master')

@php
$pageTitle = 'FAQ - Pertanyaan Seputar Rental Peralatan Audio & Video | Pakebareng';
$pageDescription = 'Temukan jawaban untuk pertanyaan seputar penyewaan kamera, lensa, microphone, lighting, gimbal, dan peralatan audio video lainnya di Pakebareng. Panduan lengkap cara sewa, garansi, keamanan, dan legalitas layanan rental gear.';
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
                Temukan jawaban untuk pertanyaan seputar penyewaan kamera dan peralatan audio video di Pakebareng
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
                            Pakebareng adalah platform penyewaan peralatan audio & video di Indonesia. Kami menyediakan layanan rental kamera, lensa, microphone, lighting, gimbal, dan berbagai gear produksi lainnya dengan harga terjangkau. Semua peralatan disiapkan dalam kondisi layak pakai untuk kebutuhan dokumentasi, produksi konten, hingga acara profesional.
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
                            Ya, Pakebareng 100% legal dan aman. Kami beroperasi sebagai penyedia jasa penyewaan peralatan yang tercatat dan mematuhi regulasi yang berlaku. Data pribadi Anda kami kelola dengan aman dan tidak dibagikan ke pihak lain tanpa persetujuan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara kerja penyewaan di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Di Pakebareng, Anda menyewa peralatan untuk kebutuhan Anda, bukan membeli putus. Prosesnya sangat mudah:<br><br>
                            1. Pilih peralatan yang ingin disewa (kamera, lensa, audio, lighting, dll.)<br>
                            2. Pilih durasi sewa (harian, mingguan, atau sesuai paket yang tersedia)<br>
                            3. Lengkapi data pemesanan dan bayar via QRIS<br>
                            4. Tim kami menyiapkan peralatan sesuai jadwal pengambilan/pengiriman<br>
                            5. Setelah selesai masa sewa, kembalikan peralatan sesuai ketentuan
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apa keuntungan menggunakan Pakebareng dibanding sewa di tempat lain?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Keuntungan menggunakan Pakebareng:<br><br>
                            • Harga sewa transparan dan kompetitif<br>
                            • Variasi peralatan lengkap untuk berbagai kebutuhan produksi<br>
                            • Customer support siap membantu via WhatsApp<br>
                            • Proses pemesanan dan pembayaran via QRIS yang mudah<br>
                            • Jadwal sewa fleksibel (harian hingga jangka lebih panjang, mengikuti paket yang tersedia)<br>
                            • Peralatan dirawat secara berkala sehingga siap pakai saat Anda ambil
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
                            Tidak wajib. Anda dapat melakukan pemesanan penyewaan peralatan tanpa harus membuat akun terlebih dahulu. Cukup pilih produk, isi data pemesanan, bayar via QRIS, dan detail pemesanan akan dikirim ke WhatsApp atau email Anda.
                        </p>
                    </div>
                </details>
            </div>
        </div>

        {{-- Pemesanan & Pembayaran --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Pembelian & Pembayaran
                </h2>
            </div>

            <div class="space-y-4">
                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara menyewa peralatan di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Cara menyewa sangat mudah:<br><br>
                            1. Pilih peralatan yang diinginkan (kamera, lensa, audio, lighting, dll.)<br>
                            2. Pilih durasi sewa atau paket yang tersedia<br>
                            3. Isi data diri, email, dan nomor WhatsApp<br>
                            4. Bayar via QRIS<br>
                            5. Tim kami akan mengonfirmasi jadwal pengambilan/pengembalian atau pengiriman peralatan<br><br>
                            Tidak wajib mendaftar akun; Anda bisa langsung checkout dan bayar.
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
                            Pembayaran di Pakebareng dilakukan melalui QRIS. Dengan satu kode QRIS, Anda bisa bayar menggunakan berbagai aplikasi seperti:<br><br>
                            • E-wallet: GoPay, OVO, DANA, ShopeePay, LinkAja<br>
                            • Mobile Banking: BCA Mobile, Livin by Mandiri, BRImo, dll<br>
                            • Aplikasi lainnya yang support QRIS<br><br>
                            Sangat mudah, cepat, dan aman!
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah bisa bayar tanpa kartu kredit?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Tentu! Anda tidak perlu kartu kredit untuk menyewa di Pakebareng. Pembayaran via QRIS bisa menggunakan e-wallet atau mobile banking yang Anda miliki. Sangat cocok untuk pelajar, mahasiswa, content creator, atau siapa saja yang tidak memiliki kartu kredit.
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
                        <span class="pr-4">Peralatan apa saja yang tersedia?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Beberapa kategori peralatan yang tersedia di Pakebareng:<br><br>
                            • Kamera mirrorless & DSLR<br>
                            • Lensa berbagai focal length<br>
                            • Microphone (clip on, shotgun, podcast, dll.)<br>
                            • Lighting (continuous light, LED panel, ring light, dll.)<br>
                            • Gimbal & stabilizer<br>
                            • Aksesoris pendukung produksi lainnya (tripod, monopod, dll.)<br><br>
                            Ketersediaan peralatan dapat berbeda di tiap periode, silakan cek halaman produk untuk detail terbaru.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah ada garansi jika peralatan bermasalah?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Kami berupaya memastikan peralatan dalam kondisi layak pakai saat diserahkan. Jika peralatan bermasalah saat awal masa sewa, langkahnya:<br><br>
                            1. Dokumentasikan masalah (foto/video) segera setelah peralatan diterima<br>
                            2. Kirim dokumentasi tersebut ke admin kami beserta penjelasan masalahnya<br>
                            3. Tim kami akan melakukan pengecekan dan menawarkan solusi terbaik seperti penggantian unit (jika tersedia) atau penyesuaian biaya sewa sesuai kebijakan yang berlaku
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
                            Ya! Kami sering menyediakan paket bundling penyewaan peralatan (misalnya kamera + lensa + microphone), diskon untuk durasi sewa lebih lama (paket harian ke mingguan atau bulanan), dan voucher promo khusus untuk pelanggan baru atau event tertentu. Follow Instagram dan subscribe newsletter kami untuk update promo terbaru.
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
                        <span class="pr-4">Kapan periode sewa saya di Pakebareng mulai aktif?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Periode sewa biasanya dimulai pada saat peralatan diambil atau dikirim sesuai jadwal yang disepakati. Informasi detail tanggal mulai dan berakhirnya masa sewa akan tercantum dalam ringkasan pemesanan yang kami kirimkan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Berapa lama proses setelah pembayaran?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Setelah pembayaran terverifikasi, tim kami akan memproses pemesanan Anda. Untuk pemesanan di jam kerja, konfirmasi jadwal pengambilan/pengembalian atau pengiriman peralatan biasanya dikirim dalam waktu 1–6 jam, dan maksimal 1x24 jam.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Apakah saya mendapat bantuan teknis penggunaan peralatan?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika Anda membutuhkan panduan dasar penggunaan peralatan (misal cara menyalakan, mengganti mode, atau memasang aksesoris), Anda dapat menghubungi customer support kami. Kami akan berusaha memberikan panduan singkat melalui chat atau referensi materi yang relevan.
                        </p>
                    </div>
                </details>

                <details class="group bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm transform transition-all duration-300 ease-in-out hover:scale-[1.02] hover:shadow-md">
                    <summary class="px-6 py-5 cursor-pointer font-semibold text-gray-900 transition-all duration-300 ease-in-out hover:bg-green-50 flex justify-between items-center list-none">
                        <span class="pr-4">Bagaimana cara melaporkan peralatan yang bermasalah?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika peralatan bermasalah saat digunakan, segera hubungi customer support kami dengan langkah berikut:<br><br>
                            1. Dokumentasikan kendala (foto/video) dan catat waktu kejadian<br>
                            2. Kirim dokumentasi ke admin kami melalui WhatsApp/email<br>
                            3. Sertakan deskripsi masalah dan jenis peralatan yang disewa<br><br>
                            Tim kami akan membantu pengecekan dan memberikan solusi maksimal 24 jam sesuai kebijakan yang berlaku.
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
                        <span class="pr-4">Apakah data dan transaksi saya aman di Pakebareng?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Kami menggunakan sistem pembayaran QRIS dan infrastruktur yang aman untuk melindungi data dan transaksi Anda. Data pribadi tidak dibagikan ke pihak ketiga tanpa persetujuan, dan kami menganjurkan Anda untuk tidak membagikan bukti pembayaran atau data sensitif ke pihak lain yang tidak berkepentingan.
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
                        <span class="pr-4">Bagaimana jika ada penyalahgunaan data pemesanan saya?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Jika Anda menduga ada penyalahgunaan data pemesanan atau komunikasi yang mengatasnamakan Pakebareng, segera hubungi customer support resmi kami. Kami akan membantu melakukan verifikasi dan tindakan lanjutan bila diperlukan.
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
                        <span class="pr-4">Apakah layanan rental peralatan di Pakebareng legal?</span>
                        <svg class="w-5 h-5 text-green-600 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </summary>
                    <div class="px-6 py-5 bg-gray-50 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed">
                            Ya, 100% legal. Layanan rental peralatan yang kami jalankan mengikuti ketentuan hukum yang berlaku di Indonesia. Kami menyediakan jasa penyewaan peralatan untuk kebutuhan dokumentasi dan produksi konten secara sah.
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
                            Pakebareng adalah platform yang beroperasi secara legal di Indonesia. Kami menyediakan layanan penyewaan peralatan dan mencatat transaksi secara transparan sesuai ketentuan yang berlaku.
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
                "text": "Pakebareng adalah platform penyewaan peralatan audio & video di Indonesia. Kami menyediakan layanan rental kamera, lensa, microphone, lighting, gimbal, dan berbagai gear produksi lainnya dengan harga terjangkau untuk kebutuhan dokumentasi dan produksi konten."
            }
        }, {
            "@type": "Question",
            "name": "Apakah Pakebareng legal dan aman?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Ya, Pakebareng 100% legal dan aman. Kami beroperasi sebagai penyedia jasa penyewaan peralatan yang mematuhi regulasi yang berlaku. Data pribadi pelanggan dikelola dengan aman dan tidak dibagikan ke pihak ketiga tanpa persetujuan."
            }
        }, {
            "@type": "Question",
            "name": "Bagaimana cara menyewa peralatan di Pakebareng?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Cara menyewa sangat mudah: 1) Pilih peralatan yang diinginkan, 2) Pilih durasi sewa atau paket yang tersedia, 3) Isi data diri, email, dan nomor WhatsApp, 4) Bayar via QRIS, 5) Tim kami mengonfirmasi jadwal pengambilan/pengembalian atau pengiriman peralatan sesuai ketentuan."
            }
        }, {
            "@type": "Question",
            "name": "Metode pembayaran apa saja yang tersedia?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Pembayaran di Pakebareng dilakukan melalui QRIS. Dengan satu kode QRIS, Anda bisa membayar menggunakan berbagai aplikasi seperti GoPay, OVO, DANA, ShopeePay, LinkAja, BCA Mobile, Livin by Mandiri, BRImo, dan aplikasi lain yang mendukung QRIS. Sangat mudah, cepat, dan aman."
            }
        }, {
            "@type": "Question",
            "name": "Apakah bisa bayar tanpa kartu kredit?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tentu! Anda tidak perlu kartu kredit untuk menyewa di Pakebareng. Pembayaran via QRIS bisa menggunakan e-wallet atau mobile banking yang Anda miliki, sehingga tetap praktis meski tanpa kartu kredit."
            }
        }, {
            "@type": "Question",
            "name": "Peralatan apa saja yang tersedia?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Peralatan yang tersedia di Pakebareng meliputi berbagai kategori seperti kamera mirrorless & DSLR, lensa dengan berbagai focal length, microphone (clip on, shotgun, podcast, dll.), lighting (continuous light, LED panel, ring light, dll.), gimbal & stabilizer, serta aksesoris pendukung produksi lainnya. Ketersediaan peralatan dapat berubah mengikuti stok yang ada."
            }
        }, {
            "@type": "Question",
            "name": "Apakah ada garansi jika peralatan bermasalah?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Jika peralatan bermasalah saat awal masa sewa, pelanggan dapat menghubungi tim Pakebareng dengan melampirkan foto atau video kendala yang terjadi. Tim kami akan melakukan pengecekan dan memberikan solusi sesuai kebijakan, seperti penggantian unit (jika tersedia) atau penyesuaian biaya sewa."
            }
        }, {
            "@type": "Question",
            "name": "Berapa lama proses setelah pembayaran?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Setelah pembayaran terverifikasi, tim Pakebareng akan memproses pemesanan dan mengonfirmasi jadwal pengambilan/pengembalian atau pengiriman peralatan. Untuk pemesanan di jam kerja, konfirmasi biasanya dikirim dalam waktu 16 jam dan maksimal 124 jam."
            }
        }, {
            "@type": "Question",
            "name": "Apakah perlu mendaftar akun untuk menyewa?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Tidak wajib. Pelanggan dapat melakukan pemesanan penyewaan peralatan tanpa harus membuat akun terlebih dahulu. Cukup pilih produk, isi data pemesanan, bayar via QRIS, dan detail pemesanan akan dikirim ke WhatsApp atau email yang didaftarkan."
            }
        }]
    }
</script>
@endpush