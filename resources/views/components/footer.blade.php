<div class="w-full">
    <img loading="lazy" src="{{ asset('assets/images/photos/footer-image.svg') }}" alt="footer image"
        class="md:w-[50%] mx-auto md:-mb-6 w-[80%] -mb-3">

    <footer class="bg-[linear-gradient(277.6deg,#FFFFFF_0.22%,#F5F3F6_21.18%)]">
        <div class="w-full max-w-[1280px] mx-auto px-6 md:px-16">

            {{-- Main Footer Content --}}
            <div class="py-12 md:py-16">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-12">

                    {{-- Left Section: Brand & Description --}}
                    <div class="md:col-span-5 flex flex-col gap-5 md:gap-6">
                        <a href="{{ route('front.index') }}" class="inline-flex">
                            <img loading="lazy" src="{{ asset('assets/images/logos/logo.svg') }}"
                                class="h-10 md:h-12" alt="Pakebareng.id logo">
                        </a>
                        <p class="text-base leading-relaxed text-patungan-grey max-w-md">
                            Pakebareng adalah layanan sewa peralatan audio & video seperti kamera, lensa, microphone,
                            lighting, gimbal, dan gear produksi lainnya. Bantu kebutuhan produksi konten dan dokumentasi
                            kamu dengan peralatan yang terawat dan harga yang tetap ramah di kantong.
                        </p>

                        {{-- Social Media --}}
                        <div class="flex flex-col gap-3">
                            <h3 class="font-semibold text-sm md:text-base text-patungan-black">Ikuti Kami</h3>
                            <div class="flex items-center gap-3">
                                <a href="https://www.instagram.com/pakebareng.id" target="_blank" rel="noopener noreferrer"
                                    aria-label="Instagram"
                                    class="group flex items-center justify-center rounded-full w-10 h-10 md:w-11 md:h-11 
                                          border-2 border-patungan-border/30 hover:border-patungan-orange 
                                          hover:bg-patungan-orange transition-all duration-300">
                                    <img loading="lazy" src="{{ asset('assets/images/icons/instagram.svg') }}"
                                        class="w-5 md:w-6 group-hover:brightness-0 group-hover:invert transition-all duration-300"
                                        alt="Instagram">
                                </a>
                                <a href="https://wa.me/6285117309055" target="_blank" rel="noopener noreferrer"
                                    aria-label="WhatsApp"
                                    class="group flex items-center justify-center rounded-full w-10 h-10 md:w-11 md:h-11 
                                          border-2 border-patungan-border/30 hover:border-patungan-orange 
                                          hover:bg-patungan-orange transition-all duration-300">
                                    <img loading="lazy" src="{{ asset('assets/images/icons/whatsapp.svg') }}"
                                        class="w-5 md:w-6 group-hover:brightness-0 group-hover:invert transition-all duration-300"
                                        alt="WhatsApp">
                                </a>
                                <a href="https://www.tiktok.com/@pakebareng.id" target="_blank" rel="noopener noreferrer"
                                    aria-label="TikTok"
                                    class="group flex items-center justify-center rounded-full w-10 h-10 md:w-11 md:h-11 
                                          border-2 border-patungan-border/30 hover:border-patungan-orange 
                                          hover:bg-patungan-orange transition-all duration-300">
                                    <img loading="lazy" src="{{ asset('assets/images/icons/tiktok.svg') }}"
                                        class="w-5 md:w-6 group-hover:brightness-0 group-hover:invert transition-all duration-300"
                                        alt="TikTok">
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Center Section: Quick Links --}}
                    <div class="md:col-span-3 flex flex-col gap-4 md:gap-5">
                        <h3 class="font-bold text-base md:text-lg text-patungan-black">Menu</h3>
                        <ul class="flex flex-col gap-3">
                            <li>
                                <a href="{{ route('front.index') }}"
                                    class="text-patungan-grey hover:text-patungan-orange transition-colors duration-300 
                                          flex items-center gap-2 group">
                                    <span class="w-0 group-hover:w-2 h-0.5 bg-patungan-orange transition-all duration-300"></span>
                                    <span class="font-medium">Beranda</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.index') }}"
                                    class="text-patungan-grey hover:text-patungan-orange transition-colors duration-300 
                                          flex items-center gap-2 group">
                                    <span class="w-0 group-hover:w-2 h-0.5 bg-patungan-orange transition-all duration-300"></span>
                                    <span class="font-medium">Produk</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.faq') }}"
                                    class="text-patungan-grey hover:text-patungan-orange transition-colors duration-300 
                                          flex items-center gap-2 group">
                                    <span class="w-0 group-hover:w-2 h-0.5 bg-patungan-orange transition-all duration-300"></span>
                                    <span class="font-medium">FAQ</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.terms') }}"
                                    class="text-patungan-grey hover:text-patungan-orange transition-colors duration-300 
                                          flex items-center gap-2 group">
                                    <span class="w-0 group-hover:w-2 h-0.5 bg-patungan-orange transition-all duration-300"></span>
                                    <span class="font-medium">Syarat & Ketentuan</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('front.privacy') }}"
                                    class="text-patungan-grey hover:text-patungan-orange transition-colors duration-300 
                                          flex items-center gap-2 group">
                                    <span class="w-0 group-hover:w-2 h-0.5 bg-patungan-orange transition-all duration-300"></span>
                                    <span class="font-medium">Kebijakan Privasi</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Right Section: Contact Info --}}
                    <div class="md:col-span-4 flex flex-col gap-4 md:gap-5">
                        <h3 class="font-bold text-base md:text-lg text-patungan-black">Hubungi Kami</h3>
                        <div class="flex flex-col gap-4">
                            {{-- WhatsApp --}}
                            <a href="https://wa.me/6285117309055" target="_blank" rel="noopener noreferrer"
                                class="group flex items-start gap-3 p-3 rounded-xl border border-patungan-border/30 
                                      hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                                <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-green-50 
                                            group-hover:bg-patungan-orange/10 transition-colors duration-300">
                                    <img loading="lazy" src="{{ asset('assets/images/icons/whatsapp.svg') }}"
                                        class="w-5 h-5" alt="WhatsApp">
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-medium text-patungan-grey">WhatsApp</span>
                                    <span class="font-semibold text-sm md:text-base text-patungan-black 
                                                 group-hover:text-patungan-orange transition-colors duration-300">
                                        +62 851-1730-9055
                                    </span>
                                </div>
                            </a>

                            {{-- Email --}}
                            <a href="mailto:pakebareng.id@gmail.com"
                                class="group flex items-start gap-3 p-3 rounded-xl border border-patungan-border/30 
                                      hover:border-patungan-orange hover:bg-patungan-orange/5 transition-all duration-300">
                                <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-orange-50 
                                            group-hover:bg-patungan-orange/10 transition-colors duration-300">
                                    <svg class="w-5 h-5 text-patungan-orange" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-xs font-medium text-patungan-grey">Email</span>
                                    <span class="font-semibold text-sm md:text-base text-patungan-black 
                                                 group-hover:text-patungan-orange transition-colors duration-300 break-all">
                                        pakebareng.id@gmail.com
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-patungan-border/30 py-6">
                <div class="text-center">
                    <p class="text-sm md:text-base font-medium text-patungan-grey">
                        © 2025 Pakebareng. All Rights Reserved.
                    </p>
                </div>
            </div>

        </div>
    </footer>
</div>