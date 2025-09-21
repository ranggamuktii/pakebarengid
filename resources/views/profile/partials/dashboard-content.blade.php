{{-- resources/views/profile/partials/dashboard-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}


<div class="space-y-8">
    {{-- Enhanced welcome header with better typography --}}
    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
        <div class="relative">
            <h1 class="text-3xl font-bold font-Grifter mb-2">Selamat Datang Kembali!</h1>
            <p class="text-patungan-green-100 text-lg">Kelola akun dan langganan Anda dengan mudah</p>
        </div>
    </div>

    {{-- Enhanced account summary with better cards and icons --}}
    <section aria-labelledby="account-summary">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 bg-patungan-green/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h2 id="account-summary" class="text-2xl font-bold text-patungan-black font-Grifter">Ringkasan Akun</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="group bg-white rounded-3xl border border-patungan-border p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-patungan-green/20 to-patungan-green/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-patungan-grey font-medium">Saldo</p>
                        <p class="text-2xl font-bold text-patungan-black font-Grifter">Rp 0</p>
                    </div>
                </div>
                <div class="w-full bg-patungan-bg-grey rounded-full h-2">
                    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 h-2 rounded-full w-0"></div>
                </div>
            </div>

            <div class="group bg-white rounded-3xl border border-patungan-border p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-patungan-yellow/20 to-patungan-yellow/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-patungan-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26" stroke-width="2" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-patungan-grey font-medium">Poin</p>
                        <p class="text-2xl font-bold text-patungan-black font-Grifter">0</p>
                    </div>
                </div>
                <div class="w-full bg-patungan-bg-grey rounded-full h-2">
                    <div class="bg-gradient-to-r from-patungan-yellow to-patungan-yellow/80 h-2 rounded-full w-0"></div>
                </div>
            </div>

            <div class="group bg-white rounded-3xl border border-patungan-border p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-patungan-violet/20 to-patungan-violet/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-patungan-violet" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-patungan-grey font-medium">Pesanan</p>
                        <p class="text-2xl font-bold text-patungan-black font-Grifter">0</p>
                    </div>
                </div>
                <div class="w-full bg-patungan-bg-grey rounded-full h-2">
                    <div class="bg-gradient-to-r from-patungan-violet to-patungan-violet/80 h-2 rounded-full w-0"></div>
                </div>
            </div>

            <div class="group bg-white rounded-3xl border border-patungan-border p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-patungan-green/20 to-patungan-green/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-patungan-grey font-medium">Status</p>
                        <p class="text-2xl font-bold text-patungan-green font-Grifter">Aktif</p>
                    </div>
                </div>
                <div class="w-full bg-patungan-bg-grey rounded-full h-2">
                    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 h-2 rounded-full w-full"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Enhanced statistics section with better layout --}}
    <section aria-labelledby="stats">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 bg-patungan-violet/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-patungan-violet" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h2 id="stats" class="text-2xl font-bold text-patungan-black font-Grifter">Statistik</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl border border-patungan-border p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-patungan-green/20 to-patungan-green/10 rounded-3xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-patungan-black mb-2 font-Grifter">Pertumbuhan</h3>
                    <p class="text-patungan-grey text-sm">Analisis pertumbuhan akun Anda</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-patungan-border p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-patungan-yellow/20 to-patungan-yellow/10 rounded-3xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-patungan-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="12" cy="12" r="10" stroke-width="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-patungan-black mb-2 font-Grifter">Aktivitas</h3>
                    <p class="text-patungan-grey text-sm">Ringkasan aktivitas harian</p>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-patungan-border p-8 hover:shadow-lg transition-all duration-300 group">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-patungan-violet/20 to-patungan-violet/10 rounded-3xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-patungan-violet" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-patungan-black mb-2 font-Grifter">Pendapatan</h3>
                    <p class="text-patungan-grey text-sm">Laporan pendapatan bulanan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Enhanced recent activities with better table design --}}
    <section aria-labelledby="recent">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 bg-patungan-green/10 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 id="recent" class="text-2xl font-bold text-patungan-black font-Grifter">Aktivitas Terbaru</h2>
        </div>

        <div class="bg-white rounded-3xl border border-patungan-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gradient-to-r from-patungan-bg-grey to-patungan-bg-grey/50">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-patungan-black text-sm">Tanggal</th>
                            <th class="px-6 py-4 text-left font-bold text-patungan-black text-sm">Deskripsi</th>
                            <th class="px-6 py-4 text-left font-bold text-patungan-black text-sm">Status</th>
                            <th class="px-6 py-4 text-right font-bold text-patungan-black text-sm">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t border-patungan-border hover:bg-patungan-bg-grey/30 transition-colors duration-200">
                            <td class="px-6 py-6 text-patungan-grey">—</td>
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-patungan-grey/10 rounded-2xl flex items-center justify-center">
                                        <svg class="w-5 h-5 text-patungan-grey" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6-4h6m-6 8h6" />
                                        </svg>
                                    </div>
                                    <span class="text-patungan-grey font-medium">Belum ada aktivitas</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <span class="inline-flex items-center rounded-full bg-patungan-grey/10 px-3 py-1 text-xs font-semibold text-patungan-grey">
                                    Menunggu
                                </span>
                            </td>
                            <td class="px-6 py-6 text-right text-patungan-grey font-medium">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>