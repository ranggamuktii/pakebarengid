@extends('layouts.master')

@section('content')

<x-navbar />
<main class="flex flex-col w-full max-w-[1280px] mx-auto px-16 gap-9 mt-16">
    <div class="flex flex-col gap-6">
        <div class="flex items-center gap-2">
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey last:text-patungan-black">Home</p>
            <p class="font-semibold leading-5 text-patungan-grey">></p>
            <p class="font-semibold text-lg leading-[22px] text-patungan-grey last:text-patungan-black">{{ $product->name }}</p>
        </div>
        <h1 class="font-Grifter font-bold text-[32px] leading-[33px]">Product Details</h1>
    </div>
    <div class="flex gap-9 mb-20">
        <div id="Details-Content" class="flex flex-col w-full max-w-[670px] shrink-0 gap-9">
            <div class="flex flex-col rounded-[32px] bg-white overflow-hidden">
                <div class="flex w-full h-[200px] overflow-hidden">
                    <img src="{{Storage::url($product->thumbnail) }}" class="w-full h-full object-cover" alt="thumbnails">
                </div>
                <div class="flex flex-col p-8 gap-6">
                    <div class="flex justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-[62px] h-[62px] flex shrink-0 rounded-xl overflow-hidden">
                                <img src="{{Storage::url($product->photo) }}" class="w-full h-full object-contain object-center" alt="icon">
                            </div>
                            <div>
                                <h2 class="font-bold text-xl leading-[25px]">{{ $product->name }}</h2>
                                <div class="flex items-center gap-[2px] mt-[2px]">
                                    <img src="{{asset('assets/images/icons/Star.svg') }}" class="w-6 flex shrink-0" alt="icon">
                                    <p class="font-bold text-lg leading-[22px]">4.9</p>
                                    <p class="font-semibold leading-[20px] text-patungan-grey">(2120 Reviews)</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col rounded-3xl border border-patungan-border p-4 gap-4">
                            @php
                            $minDetail = isset($packages) ? $packages->flatMap->details->where('is_active', true)->sortBy('price')->first() : null;
                            @endphp
                            @if($minDetail)
                            <div class="flex items-center justify-between space-x-6">
                                <p class="font-bold text-xl leading-[30px]">
                                    Rp {{ number_format($minDetail->price,0,',','.') }}
                                    <span class="font-semibold text-lg leading-[22px] text-patungan-grey">
                                        {{-- asumsi paket paling murah patungan/private tidak dibedakan di sini --}}
                                        /mulai
                                    </span>
                                </p>
                                {{-- badge durasi contoh: --}}
                                <div class="flex items-center rounded-lg p-2 gap-1 bg-patungan-red/10">
                                    <img src="{{ asset('assets/images/icons/clock-red.svg') }}" class="w-6" alt="icon">
                                    <p class="font-bold leading-5 text-patungan-red">
                                        {{ $minDetail->duration_value }} {{ $minDetail->duration_unit }}
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <hr class="border-patungan-border">
                    @if(($product->packages ?? collect())->isNotEmpty())
                    @php
                    $packages = $product->packages ?? collect();

                    // id varian termurah per paket yg popular (buat badge)
                    $popularCheapestIds = $packages
                    ->filter(fn($p) => !empty($p->is_popular))
                    ->mapWithKeys(function ($p) {
                    $cheapest = optional($p->details)->sortBy('price')->first();
                    return [$p->id => $cheapest?->id];
                    });

                    // Flatten semua varian beserta konteks paketnya
                    $allVariants = $packages->flatMap(function ($p) use ($popularCheapestIds) {
                    return ($p->details ?? collect())->map(function ($d) use ($p, $popularCheapestIds) {
                    return (object)[
                    'det' => $d,
                    'pkg' => $p,
                    'isPopular' => !empty($p->is_popular),
                    'isPopularCheapest' => !empty($p->is_popular)
                    && isset($popularCheapestIds[$p->id])
                    && $popularCheapestIds[$p->id] === $d->id,
                    ];
                    });
                    })
                    // Opsional: urutkan global by price agar rapi
                    ->sortBy(fn($row) => $row->det->price)
                    ->values();
                    @endphp

                    <form id="PackageForm" method="GET" action="{{ route('front.booking', $product->slug) }}" class="flex flex-col gap-4">
                        {{-- Grid semua varian nyatu --}}
                        <div class="grid sm:grid-cols-2 lg:grid-cols-2 gap-3">
                            @foreach ($allVariants as $row)
                            @php
                            $det = $row->det;
                            $pkg = $row->pkg;
                            @endphp
                            <label
                                class="group relative flex items-center justify-between rounded-2xl border p-4 cursor-pointer
                       transition-transform duration-150 ease-out
                       border-patungan-border bg-white hover:scale-[1.015]
                       hover:shadow-lg hover:ring-1 hover:ring-patungan-green/30"
                                data-price="{{ $det->price }}"
                                data-duration-value="{{ $det->duration_value }}"
                                data-duration-unit="{{ $det->duration_unit }}"
                                data-capacity="{{ $product->capacity ?? 1 }}">
                                {{-- Popular badge di varian termurah paket popular --}}
                                @if($row->isPopularCheapest)
                                <span class="absolute -top-2 -left-0 z-[1] inline-flex items-center gap-1 text-[10px] font-bold
             px-4 py-[2px] rounded-tl-2xl rounded-br-2xl rounded-tr-lg bg-red-200 text-red-500
             ring-1 ring-red-300 shadow-sm">
                                    🔥 Popular
                                </span>

                                @endif

                                <div class=" pr-3">
                                    <!-- <p class="font-medium">{{ $pkg->name }} @if($pkg->seats) ({{ $pkg->seats }}U) @endif</p> -->
                                    <p class="font-medium">{{ $pkg->name }}</p>
                                    <p class="text-patungan-grey text-sm">
                                        {{ $det->duration_value }} {{ $det->duration_unit }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold">Rp {{ number_format($det->price, 0, ',', '.') }}</p>
                                    <input type="radio" name="package_detail_id" value="{{ $det->id }}" class="sr-only">
                                </div>

                                {{-- Outline saat dipilih --}}
                                <span class="pointer-events-none absolute inset-0 rounded-2xl ring-2 ring-transparent
                             group-has-[:checked]:ring-patungan-green/60 group-has-[:checked]:shadow-md"></span>
                            </label>
                            @endforeach
                        </div>


                        {{-- Tombol submit tersembunyi (kalau mau trigger dari CTA luar) --}}
                        <button type="submit" class="hidden" id="PackageSubmit">Submit</button>
                    </form>
                    @endif

                    <div class="flex flex-col gap-3">
                        <h2 class="font-bold text-xl leading-[25px]">About {{ $product->name }}</h2>
                        <p class="font-semibold text-lg leading-[32px] text-patungan-grey">{{ $product->about }}</p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <h2 class="font-bold text-xl leading-[25px]">{{ $product->name }} Feature’s</h2>
                        <div class="flex flex-col gap-4">

                            @foreach ($product->keypoints as $k)
                            <div class="flex items-center gap-2">
                                <img src="{{asset('assets/images/icons/verify-green.svg') }}" class="w-6 flex shrink-0" alt="icon">
                                <p class="font-semibold text-lg leading-[22px] text-patungan-grey">{{ $k->name }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <hr class="border-patungan-border">
                    <div class="flex items-center gap-3">
                        <img src="{{asset('assets/images/photos/Profiles.png') }}" class="h-9 flex shrink-0" alt="icon">
                        <p class="font-semibold leading-5">5219+ <span class="text-patungan-grey">Users Has Joined 🔥</span> </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col rounded-[32px] p-8 gap-6 bg-white">
                <div class="flex items-center rounded-full bg-patungan-bg-grey">
                    <label class="tab-link flex justify-center items-center w-full rounded-full border border-transparent py-4 px-8 text-patungan-grey transition-all duration-300 has-[:checked]:bg-patungan-orange/10 has-[:checked]:text-patungan-green has-[:checked]:border-patungan-orange/10" data-target-tab="#How-It-Works-Tab">
                        <span class="font-bold text-lg leading-[22px]">How it Works</span>
                        <input type="radio" name="tab" class="hidden" checked>
                    </label>
                    <label class="tab-link flex justify-center items-center w-full rounded-full border border-transparent py-4 px-8 text-patungan-grey transition-all duration-300  has-[:checked]:bg-patungan-orange/10 has-[:checked]:text-patungan-green has-[:checked]:border-patungan-orange/10" data-target-tab="#Reviews-Tab">
                        <span class="font-bold text-lg leading-[22px]">Reviews</span>
                        <input type="radio" name="tab" class="hidden">
                    </label>
                </div>
                <hr class="border-patungan-border">
                <div class="flex">
                    <div id="How-It-Works-Tab" class="tab-content flex flex-col gap-5">
                        <ol class="font-semibold text-lg leading-9 text-patungan-grey list-decimal pl-5">
                            <li>Ipsum creates an account and purchases a Premium Package on Netflix</li>
                            <li>In 1 account, Ipsum created 4 profiles</li>
                            <li>Profiles are customized with each member's name</li>
                            <li>Profiles are equipped with different PIN</li>
                            <li>Accounts are shared with ONLY 4 members in 1 group</li>
                        </ol>
                        <div class="flex items-center rounded-xl p-4 gap-3 bg-patungan-red/10">
                            <img src="{{asset('assets/images/icons/notification-box-red.svg') }}" class="w-[52px] h-[52px] flex shrink-0" alt="icon">
                            <p class="font-semibold leading-[25px] text-patungan-red">The balance will be refunded if the required number of people is not met within the specified time.</p>
                        </div>
                    </div>
                    <div id="Reviews-Tab" class="tab-content flex flex-col gap-5">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Odio laudantium officiis vitae veritatis dolorem atque in ipsum eius doloribus nulla illo est tempora quos, nobis ea quis consectetur incidunt maxime. Voluptatibus quod a rerum aut dolorem, illo ipsam provident dolore nemo laudantium fugiat, suscipit accusantium, et fugit natus eligendi corrupti?
                    </div>
                </div>
            </div>
        </div>



        <div id="Price-Details" class="flex flex-col w-full h-fit rounded-[32px] p-8 gap-8 bg-white overflow-hidden">
            <h2 class="font-bold text-xl leading-[25px]">Price Details</h2>
            <div class="flex flex-col rounded-3xl border border-patungan-border p-6 gap-6">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Original Price</p>
                    <p class="font-bold text-xl leading-[25px]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Harga Patungan</p>
                    <p class="font-bold text-xl leading-[25px]">Rp {{ number_format($product->price_per_person, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Durasi</p>
                    <p class="font-bold text-xl leading-[25px]">{{ $product->duration }} Bulan</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Group Capacity</p>
                    <p class="font-bold text-xl leading-[25px]">{{ $product->capacity }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">PPN 11%</p>
                    <p class="font-bold text-xl leading-[25px]">Rp {{ number_format($totalPpn, 0, ',', '.') }}</p>
                </div>
                <hr class="border-patungan-border">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-lg leading-[22px] text-patungan-grey">Total Price</p>
                    <p class="font-bold text-xl leading-[25px] text-patungan-red">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
                </div>
            </div>
            <a href="{{ route('front.booking', $product->slug) }}" class="flex items-center rounded-full h-[60px] px-9 w-full gap-[6px] bg-patungan-orange justify-center">
                <span class="font-bold text-lg leading-5 text-white">Pesan Sekarang</span>
            </a>
        </div>
    </div>
</main>

@endsection

@push('after-scripts')
<script src="{{ asset('js/nav-tab.js') }}"></script>
<script>
    (function() {
        const priceBox = document.querySelector('#Price-Details');
        if (!priceBox) return;

        const fmt = new Intl.NumberFormat('id-ID');

        const elOriginal = priceBox.querySelector('[data-field="original"]');
        const elPatungan = priceBox.querySelector('[data-field="patungan"]');
        const elDurasi = priceBox.querySelector('[data-field="durasi"]');
        const elCapacity = priceBox.querySelector('[data-field="capacity"]'); // dipakai jika mau update kapasitas
        const elPPN = priceBox.querySelector('[data-field="ppn"]');
        const elTotal = priceBox.querySelector('[data-field="total"]');

        // Fallback selector jika belum diberi data-field → gunakan urutan default panel kamu
        const getOr = (el, fallback) => el || fallback;
        const rows = priceBox.querySelectorAll('.rounded-3xl > div.flex.items-center.justify-between');

        const FIELDS = {
            original: getOr(elOriginal, rows[0]?.querySelector('p:last-child')),
            patungan: getOr(elPatungan, rows[1]?.querySelector('p:last-child')),
            durasi: getOr(elDurasi, rows[2]?.querySelector('p:last-child')),
            capacity: getOr(elCapacity, rows[3]?.querySelector('p:last-child')),
            ppn: getOr(elPPN, rows[4]?.querySelector('p:last-child')),
            total: getOr(elTotal, rows[6]?.querySelector('p:last-child'))
        };

        // Update panel price details
        function updatePricePanel({
            price,
            durVal,
            durUnit,
            capacity
        }) {
            const ppn = Math.round(price * 0.11);
            const total = price + ppn;

            if (FIELDS.original) FIELDS.original.textContent = 'Rp ' + fmt.format(price);
            if (FIELDS.patungan) FIELDS.patungan.textContent = 'Rp ' + fmt.format(price);
            if (FIELDS.durasi) FIELDS.durasi.textContent = `${durVal} ${durUnit}`;
            if (FIELDS.capacity && capacity) FIELDS.capacity.textContent = capacity;
            if (FIELDS.ppn) FIELDS.ppn.textContent = 'Rp ' + fmt.format(ppn);
            if (FIELDS.total) FIELDS.total.textContent = 'Rp ' + fmt.format(total);
        }

        // Interaksi pada kartu varian
        document.querySelectorAll('label[data-price]').forEach(lbl => {
            lbl.addEventListener('click', () => {
                const price = parseInt(lbl.dataset.price || '0', 10);
                const durVal = lbl.dataset.durationValue || '';
                const durUnit = lbl.dataset.durationUnit || '';
                const cap = parseInt(lbl.dataset.capacity || '0', 10);

                const radio = lbl.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;

                updatePricePanel({
                    price,
                    durVal,
                    durUnit,
                    capacity: cap
                });
            });

            // Hover shadow hijau halus via JS class (opsional; sudah ada di CSS class)
            lbl.addEventListener('mouseenter', () => lbl.classList.add('shadow-lg'));
            lbl.addEventListener('mouseleave', () => lbl.classList.remove('shadow-lg'));
        });

        // Jika ingin tombol "Pesan Sekarang" di panel kanan memaksa submit pilihan paket:
        const cta = document.querySelector('#Price-Details a[href*="booking"]');
        const form = document.querySelector('#PackageForm');
        if (cta && form) {
            cta.addEventListener('click', (e) => {
                // Cek ada varian yang dipilih
                const picked = form.querySelector('input[name="package_detail_id"]:checked');
                if (picked) {
                    // biarkan template kamu yang handle GET ke route booking pakai querystring ?package_detail_id=...
                    e.preventDefault();
                    const url = new URL(cta.getAttribute('href'), window.location.origin);
                    url.searchParams.set('package_detail_id', picked.value);
                    window.location.href = url.toString();
                }
            });
        }
    })();
</script>
@endpush