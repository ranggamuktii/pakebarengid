{{-- resources/views/profile/partials/subscriptions-content.blade.php --}}
{{-- Partial murni: TIDAK ada @extends / @section --}}

<div class="space-y-8">
    {{-- Enhanced header with subscription theme --}}
    <div class="bg-gradient-to-r from-patungan-green to-patungan-green/80 rounded-3xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full translate-y-12 -translate-x-12"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center">
                <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                    <path fill="currentColor" fill-rule="evenodd" d="M1.249 7.001a5.751 5.751 0 0 1 10.412-3.37l-.515.515A.5.5 0 0 0 11.5 5h2a.5.5 0 0 0 .5-.5v-2a.5.5 0 0 0-.854-.354l-.592.593A7.001 7.001 0 0 0 0 7a.625.625 0 1 0 1.25 0M7 2.875c.345 0 .625.28.625.625v.557a1.79 1.79 0 0 1 1.453 1.18a.625.625 0 1 1-1.178.416a.54.54 0 0 0-.511-.361h-.903a.416.416 0 0 0-.09.823l1.376.3a1.792 1.792 0 0 1-.147 3.528v.557a.625.625 0 1 1-1.25 0v-.557a1.79 1.79 0 0 1-1.453-1.18a.625.625 0 1 1 1.178-.416a.54.54 0 0 0 .511.361h.778a.542.542 0 0 0 .116-1.071L6.13 7.336a1.666 1.666 0 0 1 .245-3.29V3.5c0-.345.28-.625.625-.625M.309 11.962A.5.5 0 0 1 0 11.5v-2A.5.5 0 0 1 .5 9h2a.5.5 0 0 1 .354.854l-.515.514a5.751 5.751 0 0 0 10.412-3.37a.625.625 0 1 1 1.25.001a7.001 7.001 0 0 1-12.555 4.262l-.592.593a.5.5 0 0 1-.545.108" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold font-Grifter mb-2">Langganan Saya</h1>
                <p class="text-white/80 text-lg">Kelola semua langganan dan pembayaran Anda</p>
            </div>
        </div>
    </div>

    {{-- Enhanced subscriptions content with better cards --}}
    <div class="bg-white rounded-3xl border border-patungan-border shadow-sm overflow-hidden">
        @if(isset($subscriptions) && $subscriptions->count())
        <div class="p-8">
            <div class="space-y-6">
                @foreach($subscriptions as $s)
                <div class="group bg-gradient-to-r from-patungan-bg-grey/30 to-white rounded-2xl border border-patungan-border p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-patungan-green/20 to-patungan-green/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-7 h-7 text-patungan-green" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-patungan-black font-Grifter mb-1">{{ $s->product_name ?? 'Produk' }}</h3>
                                <div class="flex items-center gap-4 text-sm text-patungan-grey">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6-4h6m-6 8h6" />
                                        </svg>
                                        <span>TRX: {{ $s->booking_trx_id }}</span>
                                    </div>
                                    @if(!empty($s->duration))
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <circle cx="12" cy="12" r="10" stroke-width="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                                        </svg>
                                        <span>{{ $s->duration }} bulan</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-patungan-black font-Grifter mb-2">
                                Rp {{ number_format($s->total_amount, 0, ',', '.') }}
                            </p>
                            <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold {{ $s->is_paid ? 'bg-patungan-green/10 text-patungan-green' : 'bg-patungan-grey/10 text-patungan-grey' }}">
                                <div class="w-2 h-2 rounded-full {{ $s->is_paid ? 'bg-patungan-green' : 'bg-patungan-grey' }}"></div>
                                {{ $s->is_paid ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </div>
                    </div>

                    {{-- Tambahkan informasi grup dan pesan --}}
                    @if($s->group)
                    <div class="mt-4 pt-4 border-t border-patungan-border/50 text-sm space-y-1">
                        <p class="font-semibold text-patungan-black">
                            Grup: {{ $s->group->participant_count }}/{{ $s->group->max_capacity }} anggota
                        </p>
                        @php
                        $latestMessage = $s->group->groupMessages->first();
                        @endphp
                        <p class="text-patungan-grey">
                            Pesan terakhir:
                            @if($latestMessage)
                            "{{ \Illuminate\Support\Str::limit($latestMessage->message, 40) }}" – {{ $latestMessage->created_at->diffForHumans() }}
                            @else
                            Belum ada pesan
                            @endif
                        </p>
                        {{-- Ganti anchor dengan form POST ke check booking details --}}
                        <form method="POST" action="{{ route('front.check_booking_details') }}" class="inline">
                            @csrf
                            <input type="hidden" name="booking_trx_id" value="{{ $s->booking_trx_id }}">
                            <input type="hidden" name="phone" value="{{ $s->phone }}">
                            <button type="submit" class="text-patungan-green underline font-medium">
                                Lihat detail grup &amp; pesan
                            </button>
                        </form>
                    </div>
                    @endif
                </div>

                @if(!$loop->last)
                <div class="border-t border-patungan-border/50"></div>
                @endif
                @endforeach
            </div>

            {{-- Enhanced pagination --}}
            @if($subscriptions->hasPages())
            <div class="mt-8 pt-6 border-t border-patungan-border">
                <div class="flex justify-center">
                    {{ $subscriptions->appends(['tab' => 'subscriptions'])->links() }}
                </div>
            </div>
            @endif
        </div>
        @else
        {{-- Enhanced empty state --}}
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-patungan-grey/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-patungan-grey" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-patungan-black font-Grifter mb-2">Belum Ada Langganan</h3>
            <p class="text-patungan-grey mb-6 max-w-md mx-auto">Anda belum memiliki langganan aktif. Mulai berlangganan untuk menikmati layanan kami.</p>
            <button class="inline-flex items-center gap-2 bg-patungan-green text-white px-6 py-3 rounded-2xl font-semibold hover:bg-patungan-green/90 transition-colors duration-200">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Mulai Berlangganan
            </button>
        </div>
        @endif
    </div>
</div>