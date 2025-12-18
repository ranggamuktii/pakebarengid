@extends('layouts.master')

@php
$pageTitle = 'Kebijakan Privasi - Rental Peralatan Audio & Video | Pakebareng';
$pageDescription = 'Kebijakan privasi Pakebareng mengenai pengumpulan, penggunaan, dan perlindungan data pribadi pengguna layanan penyewaan kamera, lensa, microphone, lighting, dan peralatan audio video lainnya.';
$keywords = 'kebijakan privasi, privacy policy, pakebareng, perlindungan data, rental kamera, sewa peralatan audio video';
@endphp

@section('content')
<x-navbar />

<section class="py-12 md:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">
        <!-- Header -->
        <div class="text-center mb-12 md:mb-16">
            <h1 class="font-Grifter font-bold text-3xl md:text-5xl mb-4">
                Kebijakan Privasi
            </h1>
            <p class="text-lg text-patungan-grey max-w-2xl mx-auto">
                Kami menghargai privasi Anda dan berkomitmen melindungi data pribadi Anda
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
                        Pakebareng.id ("kami", "kita", atau "Pakebareng") menghormati privasi Anda dan berkomitmen
                        untuk melindungi data pribadi yang Anda berikan kepada kami. Kebijakan Privasi ini menjelaskan
                        bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi Anda.
                    </p>
                    <p class="text-patungan-grey leading-relaxed">
                        Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi sesuai
                        dengan kebijakan ini. Jika Anda tidak setuju dengan kebijakan ini, mohon untuk tidak menggunakan
                        layanan kami.
                    </p>
                </div>

                <!-- 2. Informasi yang Kami Kumpulkan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        2. Informasi yang Kami Kumpulkan
                    </h2>

                    <div class="space-y-4 text-patungan-grey">
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">2.1 Informasi yang Anda Berikan</h3>
                            <p class="leading-relaxed mb-2">Kami mengumpulkan informasi yang Anda berikan secara langsung, termasuk:</p>
                            <ul class="list-disc pl-6 space-y-2">
                                <li><strong>Data Pribadi:</strong> Nama lengkap, alamat email, nomor telepon/WhatsApp</li>
                                <li><strong>Informasi Akun:</strong> Username, password (terenkripsi), preferensi layanan</li>
                                <li><strong>Informasi Pembayaran:</strong> Data transaksi pembayaran (tanpa menyimpan detail kartu kredit)</li>
                                <li><strong>Komunikasi:</strong> Pesan, pertanyaan, atau feedback yang Anda kirimkan kepada kami</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">2.2 Informasi yang Dikumpulkan Secara Otomatis</h3>
                            <p class="leading-relaxed mb-2">Ketika Anda menggunakan layanan kami, kami secara otomatis mengumpulkan:</p>
                            <ul class="list-disc pl-6 space-y-2">
                                <li><strong>Data Penggunaan:</strong> Halaman yang dikunjungi, waktu akses, durasi kunjungan</li>
                                <li><strong>Data Perangkat:</strong> Jenis perangkat, sistem operasi, browser, alamat IP</li>
                                <li><strong>Cookies:</strong> Informasi yang disimpan melalui cookies untuk meningkatkan pengalaman pengguna</li>
                                <li><strong>Log Data:</strong> Aktivitas sistem dan pola penggunaan layanan</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- 3. Cara Kami Menggunakan Informasi -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        3. Cara Kami Menggunakan Informasi Anda
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Informasi yang kami kumpulkan digunakan untuk tujuan berikut:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li>Memproses dan mengelola pesanan penyewaan peralatan serta pembayaran Anda</li>
                        <li>Menyediakan akses ke layanan penyewaan peralatan yang Anda pesan</li>
                        <li>Mengirimkan notifikasi terkait pesanan, perpanjangan, atau pembaruan layanan</li>
                        <li>Memberikan dukungan pelanggan dan merespon pertanyaan Anda</li>
                        <li>Meningkatkan kualitas layanan dan pengalaman pengguna</li>
                        <li>Melakukan analisis untuk memahami preferensi pengguna</li>
                        <li>Mendeteksi, mencegah, dan mengatasi aktivitas penipuan atau pelanggaran</li>
                        <li>Mematuhi kewajiban hukum dan peraturan yang berlaku</li>
                        <li>Mengirimkan informasi promosi (dengan persetujuan Anda)</li>
                    </ul>
                </div>

                <!-- 4. Pembagian Informasi -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        4. Pembagian Informasi dengan Pihak Ketiga
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami tidak akan menjual, menyewakan, atau membagikan informasi pribadi Anda kepada pihak ketiga
                        untuk tujuan pemasaran mereka tanpa persetujuan eksplisit dari Anda. Namun, kami dapat membagikan
                        informasi dalam situasi berikut:
                    </p>
                    <div class="space-y-4 text-patungan-grey">
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.1 Penyedia Layanan</h3>
                            <p class="leading-relaxed">
                                Kami dapat berbagi informasi dengan penyedia layanan pihak ketiga yang membantu kami
                                mengoperasikan platform, seperti payment gateway (Midtrans), layanan hosting, dan analytics.
                            </p>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.2 Kewajiban Hukum</h3>
                            <p class="leading-relaxed">
                                Kami dapat mengungkapkan informasi jika diwajibkan oleh hukum, perintah pengadilan, atau
                                permintaan pemerintah yang sah.
                            </p>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">4.3 Perlindungan Hak</h3>
                            <p class="leading-relaxed">
                                Kami dapat mengungkapkan informasi untuk melindungi hak, properti, atau keselamatan
                                Pakebareng, pengguna kami, atau publik.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 5. Keamanan Data -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        5. Keamanan Data
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang sesuai untuk melindungi
                        informasi pribadi Anda dari akses tidak sah, kehilangan, atau penyalahgunaan:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li>Enkripsi data sensitif menggunakan SSL/TLS</li>
                        <li>Penyimpanan password dalam bentuk terenkripsi (hashing)</li>
                        <li>Pembatasan akses internal hanya untuk karyawan yang berwenang</li>
                        <li>Monitoring dan audit keamanan secara berkala</li>
                        <li>Backup data secara rutin untuk mencegah kehilangan data</li>
                    </ul>
                    <p class="text-patungan-grey leading-relaxed mt-4">
                        Meskipun kami berupaya keras melindungi data Anda, tidak ada metode transmisi atau penyimpanan
                        data yang 100% aman. Kami tidak dapat menjamin keamanan absolut dari informasi yang Anda berikan.
                    </p>
                </div>

                <!-- 6. Cookies dan Teknologi Pelacakan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        6. Cookies dan Teknologi Pelacakan
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami menggunakan cookies dan teknologi pelacakan serupa untuk meningkatkan pengalaman Anda:
                    </p>
                    <div class="space-y-4 text-patungan-grey">
                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">6.1 Jenis Cookies yang Kami Gunakan</h3>
                            <ul class="list-disc pl-6 space-y-2">
                                <li><strong>Cookies Esensial:</strong> Diperlukan untuk fungsi dasar website</li>
                                <li><strong>Cookies Fungsional:</strong> Mengingat preferensi dan pilihan Anda</li>
                                <li><strong>Cookies Analytics:</strong> Membantu kami memahami bagaimana pengguna berinteraksi dengan website</li>
                                <li><strong>Cookies Pemasaran:</strong> Digunakan untuk menampilkan iklan yang relevan</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="font-bold text-lg mb-2 text-patungan-black">6.2 Mengelola Cookies</h3>
                            <p class="leading-relaxed">
                                Anda dapat mengatur browser Anda untuk menolak cookies atau memberi tahu Anda ketika
                                cookies dikirim. Namun, beberapa fitur website mungkin tidak berfungsi dengan baik jika
                                cookies dinonaktifkan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 7. Hak-Hak Anda -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        7. Hak-Hak Anda
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Sebagai pengguna, Anda memiliki hak-hak berikut terkait data pribadi Anda:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li><strong>Hak Akses:</strong> Meminta salinan data pribadi yang kami simpan tentang Anda</li>
                        <li><strong>Hak Koreksi:</strong> Memperbarui atau memperbaiki informasi yang tidak akurat</li>
                        <li><strong>Hak Penghapusan:</strong> Meminta penghapusan data pribadi Anda dalam kondisi tertentu</li>
                        <li><strong>Hak Pembatasan:</strong> Membatasi pemrosesan data pribadi Anda</li>
                        <li><strong>Hak Portabilitas:</strong> Menerima data Anda dalam format yang dapat dibaca mesin</li>
                        <li><strong>Hak Keberatan:</strong> Menolak pemrosesan data untuk tujuan tertentu</li>
                        <li><strong>Hak Menarik Persetujuan:</strong> Menarik persetujuan yang telah Anda berikan sebelumnya</li>
                    </ul>
                    <p class="text-patungan-grey leading-relaxed mt-4">
                        Untuk menggunakan hak-hak ini, silakan hubungi kami melalui informasi kontak yang tersedia di
                        bagian bawah kebijakan ini.
                    </p>
                </div>

                <!-- 8. Penyimpanan Data -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        8. Penyimpanan dan Retensi Data
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami menyimpan informasi pribadi Anda hanya selama diperlukan untuk tujuan yang dijelaskan
                        dalam kebijakan ini atau sesuai dengan kewajiban hukum kami:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-patungan-grey">
                        <li>Data akun: Selama akun Anda aktif dan hingga 2 tahun setelah akun tidak aktif</li>
                        <li>Data transaksi: Minimal 5 tahun untuk keperluan perpajakan dan audit</li>
                        <li>Log data: Hingga 12 bulan untuk keperluan keamanan dan analisis</li>
                        <li>Data komunikasi: Hingga 3 tahun untuk referensi layanan pelanggan</li>
                    </ul>
                    <p class="text-patungan-grey leading-relaxed mt-4">
                        Setelah periode retensi berakhir, kami akan menghapus atau menganonimkan data pribadi Anda
                        secara aman.
                    </p>
                </div>

                <!-- 9. Privasi Anak-Anak -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        9. Privasi Anak-Anak
                    </h2>
                    <p class="text-patungan-grey leading-relaxed">
                        Layanan kami tidak ditujukan untuk anak-anak di bawah usia 18 tahun. Kami tidak secara sengaja
                        mengumpulkan informasi pribadi dari anak-anak. Jika Anda adalah orang tua atau wali dan mengetahui
                        bahwa anak Anda telah memberikan informasi pribadi kepada kami, silakan hubungi kami agar kami
                        dapat mengambil tindakan yang diperlukan.
                    </p>
                </div>

                <!-- 10. Perubahan Kebijakan -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        10. Perubahan Kebijakan Privasi
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu untuk mencerminkan perubahan
                        dalam praktik kami atau untuk alasan operasional, hukum, atau regulasi lainnya.
                    </p>
                    <p class="text-patungan-grey leading-relaxed">
                        Perubahan akan dipublikasikan di halaman ini dengan tanggal "Terakhir diperbarui" yang baru.
                        Kami mendorong Anda untuk meninjau kebijakan ini secara berkala. Penggunaan layanan yang
                        berkelanjutan setelah perubahan berarti Anda menerima kebijakan yang diperbarui.
                    </p>
                </div>

                <!-- 11. Transfer Data Internasional -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        11. Transfer Data Internasional
                    </h2>
                    <p class="text-patungan-grey leading-relaxed">
                        Data Anda mungkin ditransfer dan disimpan di server yang berlokasi di luar Indonesia. Kami
                        memastikan bahwa semua transfer data dilakukan sesuai dengan standar keamanan yang berlaku dan
                        dengan perlindungan yang memadai untuk data pribadi Anda.
                    </p>
                </div>

                <!-- 12. Hubungi Kami -->
                <div class="mb-8">
                    <h2 class="font-Grifter font-bold text-2xl md:text-3xl mb-4 text-patungan-black">
                        12. Hubungi Kami
                    </h2>
                    <p class="text-patungan-grey leading-relaxed mb-4">
                        Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait Kebijakan Privasi ini
                        atau praktik privasi kami, silakan hubungi kami melalui:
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
                    <p class="text-patungan-grey leading-relaxed mt-4 text-sm">
                        Kami akan merespon permintaan Anda dalam waktu maksimal 14 hari kerja.
                    </p>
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