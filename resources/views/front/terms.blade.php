@extends('layouts.master')

@php
$pageTitle = 'Syarat dan Ketentuan - Rental Peralatan Audio & Video | Pakebareng';
$pageDescription = 'Syarat dan ketentuan penggunaan layanan Pakebareng sebagai platform penyewaan peralatan audio & video seperti kamera, lensa, microphone, lighting, dan gear produksi lainnya.';
$keywords = 'syarat ketentuan, terms and conditions, pakebareng, rental kamera, sewa peralatan audio video, kebijakan layanan';
@endphp

@section('content')
<x-navbar />

<section class="py-12 md:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">
        <!-- Header -->
        <div class="text-center mb-12 md:mb-16">
            <h1 class="font-Grifter font-bold text-3xl md:text-5xl mb-4">
                Syarat dan Ketentuan
            </h1>
            <p class="text-lg text-patungan-grey max-w-2xl mx-auto">
                Harap baca dengan seksama sebelum menggunakan layanan Pakebareng
            </p>
            <p class="text-sm text-patungan-grey mt-2">
                Terakhir diperbarui: {{ date('d F Y') }}
            </p>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-3xl p-6 md:p-10 shadow-sm">
            <div class="prose prose-lg max-w-none">

                <!-- 1. Pendahuluan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        1. Pendahuluan
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Selamat datang di Pakebareng.id. Dengan mengakses dan menggunakan layanan kami, Anda menyetujui
                        untuk terikat dengan syarat dan ketentuan berikut. Jika Anda tidak setuju dengan syarat dan ketentuan
                        ini, mohon untuk tidak menggunakan layanan kami.
                    </p>
                    <p class="text-patungan-grey leading-relaxed">
                        Pakebareng adalah platform penyewaan peralatan audio & video yang legal dan resmi. Kami menyediakan
                        layanan sewa kamera, lensa, microphone, lighting, gimbal, dan berbagai gear produksi lainnya dengan
                        proses yang mudah dan harga yang transparan.
                    </p>
                </div>

                <!-- 2. Definisi -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        2. Definisi
                    </h2>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li><strong>"Layanan"</strong> mengacu pada semua produk dan jasa penyewaan peralatan yang ditawarkan oleh Pakebareng.id</li>
                        <li><strong>"Pengguna"</strong> adalah setiap individu atau entitas yang menggunakan layanan kami</li>
                        <li><strong>"Peralatan"</strong> adalah seluruh barang yang dapat disewa melalui platform Pakebareng, termasuk namun tidak terbatas pada kamera, lensa, microphone, lighting, dan aksesoris pendukung</li>
                        <li><strong>"Produk"</strong> adalah paket penyewaan peralatan yang tersedia di platform Pakebareng</li>
                    </ul>
                </div>

                <!-- 3. Ketentuan Penggunaan Layanan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        3. Ketentuan Penggunaan Layanan
                    </h2>
                    <div class="space-y-4 text-patungan-grey">
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">3.1 Kelayakan Pengguna</h3>
                            <p class="leading-relaxed">
                                Dengan menggunakan layanan kami, Anda menyatakan bahwa Anda berusia minimal 18 tahun atau
                                telah mendapat izin dari orang tua/wali untuk menggunakan layanan ini.
                            </p>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">3.2 Akun Pengguna</h3>
                            <ul class="list-disc pl-6 space-y-2">
                                <li>Anda bertanggung jawab untuk menjaga kerahasiaan informasi akun Anda</li>
                                <li>Anda bertanggung jawab atas semua aktivitas yang terjadi di akun Anda</li>
                                <li>Informasi yang Anda berikan harus akurat dan terkini</li>
                                <li>Kami berhak menangguhkan atau menghapus akun yang melanggar ketentuan</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">3.3 Penggunaan yang Dilarang</h3>
                            <p class="leading-relaxed mb-2">Pengguna dilarang untuk:</p>
                            <ul class="list-disc pl-6 space-y-2">
                                <li>Menyalahgunakan layanan untuk tujuan ilegal atau penipuan</li>
                                <li>Berbagi akses akun kepada pihak ketiga tanpa izin</li>
                                <li>Menggunakan layanan untuk aktivitas yang merugikan pihak lain</li>
                                <li>Mencoba mengakses sistem atau data yang tidak diizinkan</li>
                                <li>Mengganggu atau merusak infrastruktur layanan kami</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- 4. Pemesanan dan Pembayaran -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        4. Pemesanan dan Pembayaran
                    </h2>
                    <div class="space-y-4 text-patungan-grey">
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.1 Harga dan Pembayaran</h3>
                            <ul class="list-disc pl-6 space-y-2">
                                <li>Semua harga tercantum dalam Rupiah (IDR) dan sudah termasuk pajak jika berlaku</li>
                                <li>Pembayaran dilakukan melalui metode yang tersedia (QRIS, Transfer Bank, E-wallet)</li>
                                <li>Pembayaran harus diselesaikan sesuai dengan batas waktu yang ditentukan</li>
                                <li>Kami berhak mengubah harga sewaktu-waktu tanpa pemberitahuan sebelumnya</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.2 Konfirmasi Pemesanan</h3>
                            <p class="leading-relaxed">
                                Setelah pembayaran berhasil diverifikasi, Anda akan menerima konfirmasi melalui email atau
                                WhatsApp. Detail pemesanan, jadwal pengambilan/pengembalian, serta informasi penggunaan
                                peralatan akan diberikan sesuai dengan estimasi waktu yang tercantum pada produk.
                            </p>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.3 Kebijakan Pengembalian Dana</h3>
                            <ul class="list-disc pl-6 space-y-2">
                                <li>Pengembalian dana hanya dapat dilakukan jika layanan tidak dapat digunakan karena kesalahan kami</li>
                                <li>Permintaan pengembalian dana harus diajukan maksimal 3x24 jam setelah pembelian</li>
                                <li>Bukti valid harus disertakan dalam pengajuan pengembalian dana</li>
                                <li>Proses pengembalian dana membutuhkan waktu 7-14 hari kerja</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- 5. Layanan Rental Peralatan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        5. Layanan Rental Peralatan
                    </h2>
                    <div class="space-y-4 text-patungan-grey">
                        <p class="leading-relaxed">
                            Layanan rental peralatan yang kami sediakan adalah layanan resmi dan legal. Setiap peralatan yang
                            disewakan dirawat secara berkala dan diupayakan agar selalu dalam kondisi layak pakai.
                        </p>
                        <ul class="list-disc pl-6 space-y-2">
                            <li>Peralatan tidak boleh digunakan untuk aktivitas yang melanggar hukum</li>
                            <li>Pengguna wajib menggunakan peralatan secara wajar sesuai fungsi dan petunjuk penggunaan</li>
                            <li>Kami tidak bertanggung jawab atas kerusakan yang timbul akibat kelalaian atau kesalahan penggunaan oleh penyewa</li>
                            <li>Masa sewa mengikuti paket yang dipilih saat pemesanan</li>
                            <li>Perpanjangan masa sewa harus diajukan sebelum masa sewa berakhir dan bergantung pada ketersediaan peralatan</li>
                        </ul>
                    </div>
                </div>

                <!-- 6. Privasi dan Keamanan Data -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        6. Privasi dan Keamanan Data
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami sangat menghargai privasi Anda. Penggunaan data pribadi Anda diatur dalam
                        <a href="{{ route('front.privacy') }}" class="text-patungan-orange hover:underline font-semibold">Kebijakan Privasi</a>
                        kami. Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi
                        sesuai dengan kebijakan tersebut.
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li>Data pribadi Anda akan dijaga kerahasiaannya</li>
                        <li>Kami menggunakan enkripsi untuk melindungi data sensitif</li>
                        <li>Data Anda tidak akan dijual atau dibagikan kepada pihak ketiga tanpa izin</li>
                    </ul>
                </div>

                <!-- 7. Garansi dan Dukungan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        7. Garansi dan Dukungan Pelanggan
                    </h2>
                    <div class="space-y-4 text-patungan-grey">
                        <p class="leading-relaxed">
                            Kami menyediakan garansi dan dukungan pelanggan untuk memastikan kepuasan Anda:
                        </p>
                        <ul class="list-disc pl-6 space-y-2">
                            <li>Garansi penggantian jika terjadi masalah teknis dari pihak kami</li>
                            <li>Customer support tersedia melalui WhatsApp dan email</li>
                            <li>Respon maksimal 1x24 jam di hari kerja</li>
                            <li>Panduan penggunaan tersedia untuk setiap produk</li>
                        </ul>
                    </div>
                </div>

                <!-- 8. Pembatasan Tanggung Jawab -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        8. Pembatasan Tanggung Jawab
                    </h2>
                    <div class="space-y-4 text-patungan-grey">
                        <p class="leading-relaxed">
                            Pakebareng tidak bertanggung jawab atas:
                        </p>
                        <ul class="list-disc pl-6 space-y-2">
                            <li>Kerugian yang timbul akibat kesalahan penggunaan oleh pengguna</li>
                            <li>Gangguan layanan yang disebabkan oleh pihak ketiga atau platform penyedia</li>
                            <li>Perubahan kebijakan dari platform penyedia layanan</li>
                            <li>Force majeure atau kejadian di luar kendali kami</li>
                            <li>Kerugian tidak langsung, insidental, atau konsekuensial</li>
                        </ul>
                    </div>
                </div>

                <!-- 9. Perubahan Layanan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        9. Perubahan Layanan dan Ketentuan
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami berhak untuk mengubah, memodifikasi, atau menghentikan layanan (atau bagian dari layanan)
                        sewaktu-waktu dengan atau tanpa pemberitahuan. Kami juga berhak mengubah syarat dan ketentuan ini
                        kapan saja. Perubahan akan efektif segera setelah dipublikasikan di website kami.
                    </p>
                    <p class="text-patungan-grey leading-relaxed">
                        Penggunaan layanan yang berkelanjutan setelah perubahan berarti Anda menerima syarat dan ketentuan yang baru.
                    </p>
                </div>

                <!-- 10. Hukum yang Berlaku -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        10. Hukum yang Berlaku
                    </h2>
                    <p class="text-patungan-grey leading-relaxed">
                        Syarat dan ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Republik Indonesia.
                        Setiap perselisihan yang timbul akan diselesaikan melalui musyawarah terlebih dahulu. Jika tidak
                        tercapai kesepakatan, penyelesaian akan dilakukan melalui jalur hukum yang berlaku di Indonesia.
                    </p>
                </div>

                <!-- 11. Hubungi Kami -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        11. Hubungi Kami
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Jika Anda memiliki pertanyaan tentang Syarat dan Ketentuan ini, silakan hubungi kami melalui:
                    </p>
                    <div class="bg-gray-50 rounded-2xl p-6 space-y-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('assets/images/icons/whatsapp.svg') }}" class="w-6 h-6" alt="WhatsApp">
                            <div>
                                <p class="font-semibold text-patungan-black">WhatsApp</p>
                                <a href="https://wa.me/6285117309055" class="text-patungan-orange hover:underline">
                                    +62 851-1730-9055
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-patungan-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-patungan-black">Email</p>
                                <a href="mailto:pakebareng.id@gmail.com" class="text-patungan-orange hover:underline">
                                    pakebareng.id@gmail.com
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-12">
            <a href="{{ route('front.index') }}"
                class="hover-playful inline-flex items-center justify-center rounded-full h-14 px-9 gap-2 bg-patungan-orange">
                <span class="text-base font-bold text-white">Kembali ke Beranda</span>
                <img src="{{ asset('assets/images/icons/arrow-right-white.svg') }}" class="w-6" alt="icon">
            </a>
        </div>
    </div>
</section>

<x-footer />
@endsection