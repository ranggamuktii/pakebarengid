<div class="fi-modal-content space-y-4">
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-user-circle" class="h-5 w-5" />
                <span>Informasi Pelanggan</span>
            </div>
        </x-slot>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->user->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->user->email ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">No. WhatsApp</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">+62{{ ltrim($record->phone ?? '', '0') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Daftar</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->user->created_at?->format('d F Y H:i') ?? '-' }}</dd>
            </div>
        </dl>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-shopping-bag" class="h-5 w-5" />
                <span>Informasi Pesanan</span>
            </div>
        </x-slot>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ID Pesanan</dt>
                <dd class="mt-1 text-sm font-semibold text-primary-600 dark:text-primary-400">{{ $record->booking_trx_id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Pembayaran</dt>
                <dd class="mt-1">
                    @php
                    $paymentStatus = $record->is_paid ? 'paid' : ($record->qris_expires_at?->isPast() ? 'expired' : 'pending');
                    $statusColors = [
                    'paid' => 'success',
                    'pending' => 'warning',
                    'expired' => 'danger',
                    ];
                    $statusLabels = ['paid' => 'Paid', 'pending' => 'Pending', 'expired' => 'Expired'];
                    @endphp
                    <x-filament::badge :color="$statusColors[$paymentStatus]">
                        {{ $statusLabels[$paymentStatus] }}
                    </x-filament::badge>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status Pengiriman</dt>
                <dd class="mt-1">
                    @php
                    $sentColors = ['sent' => 'success', 'pending' => 'warning'];
                    $sentLabels = ['sent' => 'Terkirim', 'pending' => 'Belum Dikirim'];
                    @endphp
                    <x-filament::badge :color="$sentColors[$record->sent_status]">
                        {{ $sentLabels[$record->sent_status] }}
                    </x-filament::badge>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Booking</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->created_at->format('d F Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Bayar</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->paid_at?->format('d F Y H:i') ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Dikirim</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->sent_at?->format('d F Y H:i') ?? '-' }}</dd>
            </div>
        </dl>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-cube" class="h-5 w-5" />
                <span>Informasi Produk</span>
            </div>
        </x-slot>

        <div class="flex items-start gap-4">
            <img src="{{ asset('storage/' . $record->product->photo) }}"
                alt="{{ $record->product->name }}"
                class="w-20 h-20 rounded-lg object-cover">
            <div class="flex-1 space-y-2">
                <h4 class="text-base font-semibold text-gray-900 dark:text-white">{{ $record->product->name }}</h4>
                <div class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3">
                    {!! Str::limit($record->product->about, 150) !!}
                </div>
            </div>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-calendar-days" class="h-5 w-5" />
                <span>Periode Sewa</span>
            </div>
        </x-slot>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Mulai</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->created_at->format('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tanggal Selesai</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->created_at->copy()->addDays($record->duration)->format('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Durasi Sewa</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->duration }} hari</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sisa Waktu</dt>
                <dd class="mt-1">
                    @php
                    $remainingDays = max(0, now()->diffInDays($record->created_at->copy()->addDays($record->duration), false));
                    $timeColor = $remainingDays > 7 ? 'success' : ($remainingDays > 3 ? 'warning' : 'danger');
                    @endphp
                    <x-filament::badge :color="$timeColor">
                        {{ $remainingDays }} hari
                    </x-filament::badge>
                </dd>
            </div>
        </dl>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-currency-dollar" class="h-5 w-5" />
                <span>Rincian Harga</span>
            </div>
        </x-slot>

        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600 dark:text-gray-400">Harga per Hari</span>
                <span class="text-sm font-medium text-gray-900 dark:text-white">Rp {{ number_format($record->price, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-200 dark:border-gray-700">
                <span class="text-base font-semibold text-gray-900 dark:text-white">Total Harga</span>
                <span class="text-lg font-bold text-success-600 dark:text-success-400">Rp {{ number_format($record->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </x-filament::section>

    @if($record->is_paid)
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-key" class="h-5 w-5" />
                <span>Kredensial Akun</span>
            </div>
        </x-slot>

        <x-slot name="description">
            Informasi login untuk pelanggan
        </x-slot>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email Akun</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->product->account_email ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Password</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->product->account_password ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Maks. Perangkat</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->product->max_devices ?? '-' }} perangkat</dd>
            </div>
            @if($record->product->additional_notes)
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Catatan</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $record->product->additional_notes }}</dd>
            </div>
            @endif
        </dl>
    </x-filament::section>
    @endif
</div>