<div class="space-y-6 p-6">
    {{-- Informasi Pelanggan --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-user-circle" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Informasi Pelanggan</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Nama Lengkap</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->user->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->user->email }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">No. WhatsApp</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">+62{{ ltrim($record->phone ?? '', '0') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Daftar</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->user->created_at->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    {{-- Informasi Pesanan --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-shopping-bag" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Informasi Pesanan</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">ID Pesanan</p>
                <p class="text-sm font-bold text-primary-600 dark:text-primary-400">{{ $record->booking_trx_id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Status Pembayaran</p>
                @php
                $paymentStatus = $record->is_paid ? 'paid' : ($record->qris_expires_at?->isPast() ? 'expired' : 'pending');
                $statusColors = [
                'paid' => 'bg-success-100 text-success-700 dark:bg-success-500/10 dark:text-success-400',
                'pending' => 'bg-warning-100 text-warning-700 dark:bg-warning-500/10 dark:text-warning-400',
                'expired' => 'bg-danger-100 text-danger-700 dark:bg-danger-500/10 dark:text-danger-400',
                ];
                $statusLabels = ['paid' => 'Paid', 'pending' => 'Pending', 'expired' => 'Expired'];
                @endphp
                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded {{ $statusColors[$paymentStatus] }}">
                    {{ $statusLabels[$paymentStatus] }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Status Pengiriman</p>
                @php
                $sentColors = [
                'sent' => 'bg-success-100 text-success-700 dark:bg-success-500/10 dark:text-success-400',
                'pending' => 'bg-warning-100 text-warning-700 dark:bg-warning-500/10 dark:text-warning-400',
                ];
                $sentLabels = ['sent' => 'Terkirim', 'pending' => 'Belum Dikirim'];
                @endphp
                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded {{ $sentColors[$record->sent_status] }}">
                    {{ $sentLabels[$record->sent_status] }}
                </span>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Booking</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->created_at->format('d F Y H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Bayar</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->paid_at ? $record->paid_at->format('d F Y H:i') : '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Dikirim</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->sent_at ? $record->sent_at->format('d F Y H:i') : '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Informasi Produk --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-cube" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Informasi Produk</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3">
            <div class="flex items-start gap-4">
                <img src="{{ asset('storage/' . $record->product->photo) }}"
                    alt="{{ $record->product->name }}"
                    class="w-24 h-24 rounded object-cover">
                <div class="flex-1">
                    <h4 class="text-base font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $record->product->name }}</h4>
                    <div class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3">
                        {!! Str::limit($record->product->about, 150) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Periode Sewa --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-calendar-days" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Periode Sewa</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Mulai</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->created_at->format('d F Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Selesai</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->created_at->copy()->addDays($record->duration)->format('d F Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Durasi Sewa</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->duration }} hari</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Sisa Waktu</p>
                @php
                $remainingDays = max(0, now()->diffInDays($record->created_at->copy()->addDays($record->duration), false));
                $timeColor = $remainingDays > 7 ? 'text-success-600 dark:text-success-400' : ($remainingDays > 3 ? 'text-warning-600 dark:text-warning-400' : 'text-danger-600 dark:text-danger-400');
                @endphp
                <p class="text-sm font-medium {{ $timeColor }}">{{ $remainingDays }} hari</p>
            </div>
        </div>
    </div>

    {{-- Rincian Harga --}}
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-currency-dollar" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Rincian Harga</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3">
            <div class="flex justify-between items-center mb-2">
                <p class="text-sm text-gray-600 dark:text-gray-400">Harga per Hari</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Rp {{ number_format($record->price, 0, ',', '.') }}</p>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-gray-200 dark:border-gray-700">
                <p class="text-base font-bold text-gray-900 dark:text-gray-100">Total Harga</p>
                <p class="text-lg font-bold text-success-600 dark:text-success-400">Rp {{ number_format($record->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Kredensial Akun --}}
    @if($record->is_paid)
    <div class="rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-300 dark:border-gray-600">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-key" class="h-5 w-5 text-gray-500 dark:text-gray-400" />
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Kredensial Akun</h3>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Informasi login untuk pelanggan</p>
        </div>
        <div class="bg-white dark:bg-gray-900 px-4 py-3 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Email Akun</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->product->account_email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Password</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->product->account_password ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Maks. Perangkat</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->product->max_devices ?? '-' }} perangkat</p>
            </div>
            @if($record->product->additional_notes)
            <div class="col-span-2">
                <p class="text-xs text-gray-500 dark:text-gray-400">Catatan</p>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $record->product->additional_notes }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>