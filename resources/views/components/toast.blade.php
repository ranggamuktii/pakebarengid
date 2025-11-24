@props([
// session('toast') = ['type'=>'success|error|warning|info','title'=>'','message'=>'']
'toast' => session('toast'),
'autoHideMs' => 5000,
])

@if ($toast || $errors->any())
@php
$type = $toast['type'] ?? ($errors->any() ? 'error' : 'info');
$title = $toast['title'] ?? ($errors->any() ? 'Terjadi kesalahan' : 'Info');
// Only show custom message if no validation errors, to prevent duplication
$message = $errors->any() ? '' : ($toast['message'] ?? '');
$colors = [
'success' => ['bg'=>'bg-green-50','border'=>'border-green-200','text'=>'text-green-700'],
'error' => ['bg'=>'bg-red-50','border'=>'border-red-200','text'=>'text-red-700'],
'warning' => ['bg'=>'bg-yellow-50','border'=>'border-yellow-200','text'=>'text-yellow-700'],
'info' => ['bg'=>'bg-blue-50','border'=>'border-blue-200','text'=>'text-blue-700'],
][$type] ?? ['bg'=>'bg-slate-50','border'=>'border-slate-200','text'=>'text-slate-700'];
@endphp

<div id="toast-root"
    class="fixed top-4 right-4 z-[100] max-w-sm w-[92vw] sm:w-[380px]">
    <div id="toast-box"
        class="{{$colors['bg']}} {{$colors['border']}} {{$colors['text']}} border shadow-lg rounded-xl px-4 py-3 flex gap-3 items-start">
        <div class="mt-0.5">
            @if($type==='success')
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 12l2 2 4-4" />
                <path fill="none" d="M0 0h24v24H0z" />
            </svg>
            @elseif($type==='error')
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 9v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
            </svg>
            @elseif($type==='warning')
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 9v4m0 4h.01M10.29 3.86l-8.4 14.48A2 2 0 003.6 21h16.8a2 2 0 001.71-2.66L13.71 3.86a2 2 0 00-3.42 0z" />
            </svg>
            @else
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="12" r="10" />
            </svg>
            @endif
        </div>
        <div class="flex-1">
            <p class="font-semibold leading-tight">{{ $title }}</p>
            @if($message)
            <p class="text-sm leading-snug mt-1">{{ $message }}</p>
            @endif

            {{-- tampilkan daftar error validasi (jika ada) --}}
            @if($errors->any())
            <ul class="mt-2 text-sm list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <button type="button" id="toast-close"
            class="opacity-60 hover:opacity-100 transition mt-0.5">
            ✕
        </button>
    </div>
</div>

<script>
    (function() {
        const box = document.getElementById('toast-box');
        const closeBtn = document.getElementById('toast-close');
        if (!box || !closeBtn) return;

        let timer = setTimeout(() => box.parentElement.remove(), {
            {
                $autoHideMs
            }
        });
        closeBtn.addEventListener('click', () => {
            clearTimeout(timer);
            box.parentElement.remove();
        });
    })();
</script>
@endif