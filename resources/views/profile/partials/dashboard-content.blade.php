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