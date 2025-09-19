@extends('layouts.master')

@section('content')

<x-navbar />
<main class="flex flex-col w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-8 mt-6 mb-16">
    {{-- Enhanced breadcrumb with better styling --}}
    <div class="flex flex-col gap-4">
        <nav class="flex items-center space-x-2 text-sm">
            <a href="#" class="text-gray-500 hover:text-gray-700 transition-colors">Home</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-gray-900 font-medium">{{ $product->name }}</span>
        </nav>
        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900">Product Details</h1>
    </div>

    {{-- Improved grid layout with better responsive design --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Enhanced left column with modern card design --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Modern hero card with improved styling --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-64 w-full overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                    <img src="{{ Storage::url($product->thumbnail) }}" 
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" 
                         alt="Product thumbnail">
                </div>

                <div class="p-6 lg:p-8 space-y-6">
                    {{-- Enhanced product header with better spacing --}}
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-white shadow-sm border border-gray-100 flex-shrink-0">
                            <img src="{{ Storage::url($product->photo) }}" 
                                 class="w-full h-full object-contain" 
                                 alt="Product icon">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-lg font-semibold text-gray-900">4.9</span>
                                </div>
                                <span class="text-gray-500">(2,120 Reviews)</span>
                            </div>
                        </div>
                    </div>

                    {{-- Added package selection below price section --}}
                    @if($product->packages->isNotEmpty())
                        <div class="bg-white rounded-xl border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Paket</h3>

                            <div class="space-y-4">
                                @foreach ($product->packages as $pkg)
                                    @php $variants = $pkg->details; @endphp
                                    <div class="border border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-colors">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center gap-2">
                                                <h4 class="font-medium text-gray-900">
                                                    {{ $pkg->name }} @if($pkg->seats) ({{ $pkg->seats }}U) @endif
                                                </h4>
                                                @if(!empty($pkg->is_popular))
                                                    <span class="bg-orange-100 text-orange-600 text-xs px-2 py-1 rounded-full font-medium">Popular</span>
                                                @endif
                                            </div>
                                            <span class="text-sm text-gray-500">{{ $variants->count() }} varian</span>
                                        </div>

                                        <div class="space-y-2">
                                            @foreach ($variants as $det)
                                                <label class="flex items-center justify-between p-3 border border-gray-100 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors package-option">
                                                    <div>
                                                        <p class="font-medium text-gray-900">{{ $pkg->name }}</p>
                                                        <p class="text-sm text-gray-500">{{ $det->duration_value }} {{ $det->duration_unit }}</p>
                                                    </div>
                                                    <div class="flex items-center gap-3">
                                                        <span class="font-semibold text-gray-900">Rp {{ number_format($det->price, 0, ',', '.') }}</span>
                                                        <input type="radio" 
                                                               name="package_detail_id" 
                                                               value="{{ $det->id }}" 
                                                               data-price="{{ $det->price }}"
                                                               data-duration="{{ $det->duration_value }} {{ $det->duration_unit }}"
                                                               data-package-name="{{ $pkg->name }}"
                                                               class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500 package-radio">
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Enhanced about section --}}
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-gray-900">About {{ $product->name }}</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">{{ $product->about }}</p>
                    </div>

                    {{-- Modern features section --}}
                    <div class="space-y-4">
                        <h3 class="text-xl font-bold text-gray-900">{{ $product->name }} Features</h3>
                        <div class="grid gap-3">
                            @foreach ($product->keypoints as $k)
                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                                    <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 font-medium">{{ $k->name }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex items-center gap-4">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 bg-blue-500 rounded-full border-2 border-white"></div>
                                <div class="w-8 h-8 bg-green-500 rounded-full border-2 border-white"></div>
                                <div class="w-8 h-8 bg-purple-500 rounded-full border-2 border-white"></div>
                                <div class="w-8 h-8 bg-orange-500 rounded-full border-2 border-white"></div>
                            </div>
                            <p class="text-gray-700 font-medium">
                                <span class="text-gray-900 font-bold">5,219+</span> Users Has Joined 🔥
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Enhanced tabs section with modern design --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8">
                <div class="flex bg-gray-100 rounded-xl p-1 mb-6">
                    <label class="tab-link flex-1 flex justify-center items-center rounded-lg py-3 px-4 text-gray-600 transition-all duration-200 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-gray-900 has-[:checked]:shadow-sm" data-target-tab="#How-It-Works-Tab">
                        <span class="font-semibold">How it Works</span>
                        <input type="radio" name="tab" class="hidden" checked>
                    </label>
                    <label class="tab-link flex-1 flex justify-center items-center rounded-lg py-3 px-4 text-gray-600 transition-all duration-200 cursor-pointer has-[:checked]:bg-white has-[:checked]:text-gray-900 has-[:checked]:shadow-sm" data-target-tab="#Reviews-Tab">
                        <span class="font-semibold">Reviews</span>
                        <input type="radio" name="tab" class="hidden">
                    </label>
                </div>

                <div class="flex">
                    <div id="How-It-Works-Tab" class="tab-content space-y-6">
                        <ol class="space-y-4 text-gray-600">
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">1</span>
                                <span class="pt-1">Ipsum creates an account and purchases a Premium Package on Netflix</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">2</span>
                                <span class="pt-1">In 1 account, Ipsum created 4 profiles</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">3</span>
                                <span class="pt-1">Profiles are customized with each member's name</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">4</span>
                                <span class="pt-1">Profiles are equipped with different PIN</span>
                            </li>
                            <li class="flex gap-4">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold">5</span>
                                <span class="pt-1">Accounts are shared with ONLY 4 members in 1 group</span>
                            </li>
                        </ol>
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <div class="flex gap-3">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <p class="text-red-700 font-medium">
                                    The balance will be refunded if the required number of people is not met within the specified time.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div id="Reviews-Tab" class="tab-content hidden space-y-4">
                        <p class="text-gray-600">Reviews content will be displayed here...</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Enhanced sidebar with modern sticky design --}}
        <aside class="lg:col-span-1">
            <div class="lg:sticky lg:top-8 space-y-6">

                {{-- Modern price details card --}}
                <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Price Details</h3>
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Selected Package</span>
                            <span class="font-semibold text-gray-900" id="selected-package">Pilih paket terlebih dahulu</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Duration</span>
                            <span class="font-semibold text-gray-900" id="selected-duration">-</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Base Price</span>
                            <span class="font-semibold text-gray-900" id="base-price">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">PPN 11%</span>
                            <span class="font-semibold text-gray-900" id="ppn-amount">Rp 0</span>
                        </div>
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-900">Total Price</span>
                                <span class="text-xl font-bold text-red-600" id="total-price">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <button id="order-button" 
                            disabled
                            class="w-full bg-gray-400 text-white font-semibold py-4 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 cursor-not-allowed">
                        <span>Pilih Paket Terlebih Dahulu</span>
                    </button>
                </div>

            </div>
        </aside>
    </div>

    {{-- Added mobile fixed bottom bar with total price and button only --}}
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-lg z-50">
        <div class="flex items-center justify-between gap-4">
            <div class="flex-1">
                <p class="text-sm text-gray-600">Total Price</p>
                <p class="text-xl font-bold text-red-600" id="mobile-total-price">Rp 0</p>
            </div>
            <button id="mobile-order-button" 
                    disabled
                    class="bg-gray-400 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 cursor-not-allowed whitespace-nowrap">
                <span>Pilih Paket</span>
            </button>
        </div>
    </div>

    {{-- Add bottom padding to prevent content being hidden behind fixed bottom bar on mobile --}}
    <div class="lg:hidden h-20"></div>
</main>

@endsection

@push('after-scripts')
<script src="{{ asset('js/nav-tab.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const packageRadios = document.querySelectorAll('.package-radio');
    const selectedPackageEl = document.getElementById('selected-package');
    const selectedDurationEl = document.getElementById('selected-duration');
    const basePriceEl = document.getElementById('base-price');
    const ppnAmountEl = document.getElementById('ppn-amount');
    const totalPriceEl = document.getElementById('total-price');
    const orderButton = document.getElementById('order-button');
    
    // Added mobile elements
    const mobileTotalPriceEl = document.getElementById('mobile-total-price');
    const mobileOrderButton = document.getElementById('mobile-order-button');

    function formatPrice(price) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
    }

    function updatePriceDetails(selectedRadio) {
        const price = parseInt(selectedRadio.dataset.price);
        const duration = selectedRadio.dataset.duration;
        const packageName = selectedRadio.dataset.packageName;
        const ppn = Math.round(price * 0.11);
        const total = price + ppn;

        // Update desktop elements
        selectedPackageEl.textContent = packageName;
        selectedDurationEl.textContent = duration;
        basePriceEl.textContent = formatPrice(price);
        ppnAmountEl.textContent = formatPrice(ppn);
        totalPriceEl.textContent = formatPrice(total);
        
        // Update mobile elements
        mobileTotalPriceEl.textContent = formatPrice(total);

        // Enable and update both desktop and mobile buttons
        // Desktop button
        orderButton.disabled = false;
        orderButton.className = 'w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-4 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-lg hover:shadow-xl cursor-pointer';
        orderButton.innerHTML = `
            <span>Pesan Sekarang</span>
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        `;

        // Mobile button
        mobileOrderButton.disabled = false;
        mobileOrderButton.className = 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap';
        mobileOrderButton.innerHTML = `
            <span>Pesan Sekarang</span>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        `;

        // Create shared order function for both buttons
        function handleOrder() {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '{{ route("front.booking", $product->slug) }}';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'package_detail_id';
            input.value = selectedRadio.value;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }

        // Update button click handlers
        orderButton.onclick = handleOrder;
        mobileOrderButton.onclick = handleOrder;
    }

    packageRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                updatePriceDetails(this);
            }
        });
    });
});
</script>
@endpush
