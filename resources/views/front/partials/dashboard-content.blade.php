{{-- resources/views/front/partials/dashboard-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}

<main class="w-full mx-auto px-4 md:px-16 mt-6">
    {{-- ======== RINGKASAN AKUN ======== --}}
    {{-- Ganti isi section ini dengan markup ringkasan akun milikmu (kalau sudah ada) --}}
    <section aria-labelledby="account-summary" class="mb-6">
        <h2 id="account-summary" class="text-xl font-semibold mb-3">Ringkasan Akun</h2>

        {{-- Contoh placeholder; aman untuk dihapus/diganti --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-gray-500">Saldo</p>
                <p class="text-2xl font-bold">Rp 0</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-gray-500">Poin</p>
                <p class="text-2xl font-bold">0</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-gray-500">Pesanan</p>
                <p class="text-2xl font-bold">0</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-gray-500">Status</p>
                <p class="text-2xl font-bold">Aktif</p>
            </div>
        </div>
    </section>

    {{-- ======== STATISTIK ======== --}}
    <section aria-labelledby="stats" class="mb-6">
        <h2 id="stats" class="text-xl font-semibold mb-3">Statistik</h2>

        {{-- Taruh komponen chart / cards statistikmu di sini --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-xl border border-gray-200 bg-white p-4 h-40 flex items-center justify-center">
                <span class="text-gray-400">[ Chart / Metric 1 ]</span>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 h-40 flex items-center justify-center">
                <span class="text-gray-400">[ Chart / Metric 2 ]</span>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 h-40 flex items-center justify-center">
                <span class="text-gray-400">[ Chart / Metric 3 ]</span>
            </div>
        </div>
    </section>

    {{-- ======== PESANAN / AKTIVITAS TERBARU ======== --}}
    <section aria-labelledby="recent" class="mb-10">
        <h2 id="recent" class="text-xl font-semibold mb-3">Aktivitas Terbaru</h2>

        {{-- Tabel/list aktivitas; ganti dengan punyamu --}}
        <div class="rounded-xl border border-gray-200 bg-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-gray-600">Tanggal</th>
                            <th class="px-4 py-3 font-semibold text-gray-600">Deskripsi</th>
                            <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-600 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">—</td>
                            <td class="px-4 py-3 text-gray-700">Belum ada aktivitas</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">
                                    —
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-gray-700">—</td>
                        </tr>
                        {{-- @foreach ($activities as $a)
                        <tr> ... </tr>
                        @endforeach --}}
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
