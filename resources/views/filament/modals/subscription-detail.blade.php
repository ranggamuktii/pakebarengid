<div class="p-6">
    {{-- Customer Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Informasi Pelanggan</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
            <div>
                <label class="text-xs font-medium text-gray-500">Nama Lengkap</label>
                <div class="flex items-center mt-1">
                    <p class="text-sm font-medium text-gray-900">{{ $record->user->name ?? $record->name }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $record->user->name ?? $record->name }}')" class="ml-2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Email</label>
                <div class="flex items-center mt-1">
                    <p class="text-sm font-medium text-gray-900">{{ $record->user->email ?? $record->email }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $record->user->email ?? $record->email }}')" class="ml-2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">No. WhatsApp</label>
                <div class="flex items-center mt-1">
                    <p class="text-sm font-medium text-gray-900">{{ $record->phone }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $record->phone }}')" class="ml-2 text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Daftar</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->user?->created_at?->format('d F Y H:i') ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Booking Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Informasi Pesanan</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
            <div class="col-span-2">
                <label class="text-xs font-medium text-gray-500">ID Pesanan</label>
                <div class="flex items-center mt-1 p-2 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="text-sm font-bold text-gray-900">{{ $record->booking_trx_id }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $record->booking_trx_id }}')" class="ml-2 text-yellow-600 hover:text-yellow-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Status Pembayaran</label>
                <div class="mt-1">
                    @if($record->is_paid)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Paid
                    </span>
                    @elseif($record->qris_expires_at && $record->qris_expires_at->isPast())
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        Expired
                    </span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending
                    </span>
                    @endif
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Status Pengiriman</label>
                <div class="mt-1">
                    @if($record->sent_status === 'sent')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Terkirim
                    </span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Belum Dikirim
                    </span>
                    @endif
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Booking</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->created_at->format('d F Y H:i') }}</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Pembayaran</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->paid_at?->format('d F Y H:i') ?? '-' }}</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Dikirim</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->sent_at?->format('d F Y H:i') ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Product Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Informasi Produk</h3>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg">
            @if($record->product->photo)
            <div class="mb-4">
                <img src="{{ Storage::disk('public')->url($record->product->photo) }}" alt="{{ $record->product->name }}" class="w-full h-48 object-cover rounded-lg">
            </div>
            @endif
            <div class="space-y-3">
                <div>
                    <label class="text-xs font-medium text-gray-500">Nama Produk</label>
                    <p class="mt-1 text-lg font-bold text-gray-900">{{ $record->product->name }}</p>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500">Deskripsi</label>
                    <div class="mt-1 text-sm text-gray-700 prose prose-sm max-w-none">
                        {!! Str::limit($record->product->about, 200) !!}
                    </div>
                </div>
                <div>
                    <label class="text-xs font-medium text-gray-500">Harga per Hari</label>
                    <p class="mt-1 text-sm font-medium text-gray-900">Rp {{ number_format($record->price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Rental Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Informasi Sewa</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Mulai</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->created_at->format('d F Y') }}</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Tanggal Selesai</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->created_at->addDays($record->duration)->format('d F Y') }}</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Durasi Sewa</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->duration }} hari</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Sisa Waktu</label>
                @php
                $endDate = $record->created_at->addDays($record->duration);
                $remainingDays = now()->diffInDays($endDate, false);
                $colorClass = $remainingDays > 7 ? 'text-green-600' : ($remainingDays >= 3 ? 'text-yellow-600' : 'text-red-600');
                @endphp
                <p class="mt-1 text-sm font-bold {{ $colorClass }}">
                    {{ $remainingDays > 0 ? $remainingDays : 0 }} hari
                </p>
            </div>
        </div>
    </div>

    {{-- Pricing Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Rincian Harga</h3>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg space-y-3">
            <div class="flex justify-between">
                <label class="text-sm text-gray-600">Subtotal</label>
                <p class="text-sm font-medium text-gray-900">Rp {{ number_format($record->price * $record->duration, 0, ',', '.') }}</p>
            </div>
            @if($record->discount_amount > 0)
            <div class="flex justify-between">
                <label class="text-sm text-gray-600">Diskon</label>
                <p class="text-sm font-medium text-green-600">- Rp {{ number_format($record->discount_amount, 0, ',', '.') }}</p>
            </div>
            @endif
            <div class="pt-3 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <label class="text-base font-semibold text-gray-900">Total Harga</label>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($record->total_amount, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Information --}}
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Informasi Pembayaran</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
            <div>
                <label class="text-xs font-medium text-gray-500">Metode Pembayaran</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $record->payment_method ?? '-')) }}</p>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Issuer</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ strtoupper($record->issuer ?? '-') }}</p>
            </div>
        </div>
    </div>

    {{-- Account Credentials (Only if paid) --}}
    @if($record->is_paid && $record->product)
    <div class="mb-6">
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Kredensial Akun</h3>
        </div>
        <div class="grid grid-cols-2 gap-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div>
                <label class="text-xs font-medium text-gray-500">Email Akun</label>
                <div class="flex items-center mt-1">
                    <p class="text-sm font-medium text-gray-900">{{ $record->product->account_email ?? '-' }}</p>
                    @if($record->product->account_email)
                    <button onclick="navigator.clipboard.writeText('{{ $record->product->account_email }}')" class="ml-2 text-blue-600 hover:text-blue-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                    @endif
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Password Akun</label>
                <div class="flex items-center mt-1">
                    <p class="text-sm font-medium text-gray-900" id="password-{{ $record->id }}" style="display: none;">{{ $record->product->account_password ?? '-' }}</p>
                    <p class="text-sm font-medium text-gray-900" id="password-hidden-{{ $record->id }}">••••••••</p>
                    <button onclick="togglePassword({{ $record->id }})" class="ml-2 text-gray-600 hover:text-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                    @if($record->product->account_password)
                    <button onclick="navigator.clipboard.writeText('{{ $record->product->account_password }}')" class="ml-2 text-blue-600 hover:text-blue-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                    @endif
                </div>
            </div>
            <div>
                <label class="text-xs font-medium text-gray-500">Maks. Perangkat</label>
                <p class="mt-1 text-sm font-medium text-gray-900">{{ $record->product->max_devices ?? 1 }} perangkat</p>
            </div>
            @if($record->product->additional_notes)
            <div class="col-span-2">
                <label class="text-xs font-medium text-gray-500">Catatan Tambahan</label>
                <p class="mt-1 text-sm text-gray-700">{{ $record->product->additional_notes }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Activity Timeline --}}
    <div>
        <div class="flex items-center mb-3">
            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900">Riwayat Aktivitas</h3>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg">
            <div class="flow-root">
                <ul class="-mb-8">
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-900">Pesanan Dibuat</p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                        <time datetime="{{ $record->created_at }}">{{ $record->created_at->format('d M Y H:i') }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    @if($record->is_paid)
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-900">Pembayaran Diterima</p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                        <time datetime="{{ $record->paid_at }}">{{ $record->paid_at->format('d M Y H:i') }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endif

                    @if($record->sent_status === 'sent')
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-purple-500 flex items-center justify-center ring-8 ring-white">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-900">Akun Dikirim</p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                        <time datetime="{{ $record->sent_at }}">{{ $record->sent_at->format('d M Y H:i') }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endif

                    <li>
                        <div class="relative pb-0">
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-yellow-500 flex items-center justify-center ring-8 ring-white">
                                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-900">Sewa Berakhir</p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                        <time datetime="{{ $record->created_at->addDays($record->duration) }}">{{ $record->created_at->addDays($record->duration)->format('d M Y') }}</time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(id) {
        const passwordField = document.getElementById('password-' + id);
        const hiddenField = document.getElementById('password-hidden-' + id);
        if (passwordField.style.display === 'none') {
            passwordField.style.display = 'inline';
            hiddenField.style.display = 'none';
        } else {
            passwordField.style.display = 'none';
            hiddenField.style.display = 'inline';
        }
    }
</script>