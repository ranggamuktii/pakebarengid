@props(['productSubscription','amount','label' => 'Bayar Sekarang'])
<form action="{{ route('payments.create', $productSubscription) }}" method="post" x-data @submit.prevent="
    fetch($el.action, { method: 'POST' , headers: { 'X-CSRF-TOKEN' : '{{ csrf_token() }}' , 'Accept' :'application/json','Content-Type':'application/json' }, body: JSON.stringify({ amount: {{ $amount }} }) })
    .then(r=> r.json()).then(d => { if(d.redirect_url){ window.location.href = d.redirect_url } })
    ">
    @csrf
    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-patungan-orange text-white font-semibold shadow-patungan hover:opacity-90 focus:outline-none">
        {{ $label }}
    </button>
</form>