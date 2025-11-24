@extends('layouts.master')

@section('content')

<x-navbar />

<main class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Halaman Pembayaran (alias)</h1>
        <p class="text-sm text-slate-600 mt-3">Halaman pembayaran khusus telah dipensiunkan. Anda akan diarahkan kembali ke halaman checkout.</p>
    </div>
</main>

<script>
    // Immediately redirect back to booking page for this product if available
    (function() {
        try {
            var slug = '{{ $subscription->product->slug ?? "" }}';
            if (slug) {
                window.location.href = '{{ url(' / ') }}' + '/booking/' + slug;
            }
        } catch (e) {
            // fallback: go back
            history.back();
        }
    })();
</script>

@endsection