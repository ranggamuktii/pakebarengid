<x-guest-layout>
    {{-- Header --}}
    <div class="text-center flex justify-center items-center flex-col">
        <img src="{{ Vite::asset('resources/images/logo/square-logo.webp') }}" alt="logo pakebareng.id" class="w-12">
        <h2 class="text-lg sm:text-xl font-semibold text-patungan-black font-Grifter mt-2">
            Verifikasi Email
        </h2>
        <p class="text-patungan-black font-medium max-w-sm">
            Masukkan kode 6 digit yang kami kirim ke email kamu.
        </p>
    </div>

    {{-- Flash message --}}
    @if (session('status') === 'verification-code-sent')
    <div class="mt-4 text-center text-sm font-medium text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
        Kode verifikasi telah dikirim ke email kamu.
    </div>
    @endif
    @if (session('status') === 'not-verified')
    <div class="mt-4 text-center text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
        Email kamu belum terverifikasi.
    </div>
    @endif
    @if (session('status') === 'resend-cooldown')
    <div class="mt-4 text-center text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
        {{ session('resend_message') ?? 'Tunggu 60 detik sebelum kirim ulang.' }}
    </div>
    @endif

    @if (session('status') === 'verification-code-failed')
    <div class="mt-4 text-center text-sm font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg px-4 py-3">
        {{ session('resend_message') ?? 'Gagal mengirim email verifikasi. Coba lagi nanti.' }}
    </div>
    @endif

    {{-- Polling untuk auto-redirect saat sudah verified --}}
    <div id="verify-notice"
        data-poll-url="{{ route('verification.poll') }}"
        data-status-url="{{ route('verification.status') }}"
        class="hidden"></div>

    {{-- FORM OTP: gunakan code[] agar server bisa terima array, lalu digabung di controller --}}
    <form id="otpForm" method="POST" action="{{ route('verification.code.verify') }}" class="mt-6 max-w-sm mx-auto" autocomplete="one-time-code">
        @csrf

        <div id="otp-group" data-length="6" class="flex items-center justify-center gap-2 select-none">
            @for ($i = 0; $i
            < 6; $i++)
                <input
                name="code[]"
                type="text"
                inputmode="numeric"
                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                pattern="\d*"
                maxlength="1"
                class="otp-input w-12 h-14 text-center text-xl font-semibold rounded-xl border border-gray-200
             focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-violet-400 bg-gray-50"
                aria-label="Digit {{ $i+1 }}" />
            @endfor
        </div>

        <x-input-error :messages="$errors->get('code')" class="mt-3 text-center" />

        <x-primary-button
            id="otpVerifyBtn"
            type="submit"
            class="w-full mt-4 flex items-center justify-center disabled:opacity-60"
            disabled>
            Verifikasi
        </x-primary-button>
    </form>

    {{-- RESEND --}}
    <form id="resendForm" method="POST" action="{{ route('verification.code.send') }}" class="mt-4 text-center">
        @csrf
        <p class="mt-3 text-center text-sm text-patungan-grey">
            Tidak menerima email?
            <button
                id="resendBtn"
                type="submit"
                formaction="{{ route('verification.code.send') }}"
                formmethod="POST"
                class="font-medium text-violet-600 hover:underline ml-1">
                Kirim Ulang
            </button>
            <span id="resendHint" class="ml-2"></span>
        </p>
    </form>
</x-guest-layout>

<script>
    (function() {
        // ===== OTP UX (auto-advance + paste + WebOTP-friendly) =====
        const root = document.getElementById('otp-group');
        if (!root) return;

        const inputs = Array.from(root.querySelectorAll('input.otp-input'));
        const len = Math.max(1, parseInt(root.dataset.length || '6', 10));

        // helper
        const onlyDigits = (s) => (s || '').replace(/\D/g, '');
        const readCode = () => onlyDigits(inputs.map(i => i.value).join('')).slice(0, len);

        const fillFromString = (str) => {
            const digits = onlyDigits(str).slice(0, len).split('');
            inputs.forEach((el, i) => el.value = digits[i] || '');
            const last = inputs[Math.max(0, Math.min(digits.length, inputs.length) - 1)];
            (last || inputs[0]).focus();
            (last || inputs[0]).select?.();
            toggleSubmit();
        };

        const toggleSubmit = () => {
            const btn = document.getElementById('otpVerifyBtn');
            if (!btn) return;
            btn.disabled = readCode().length !== len;
            btn.style.opacity = btn.disabled ? '0.6' : '1';
            btn.style.pointerEvents = btn.disabled ? 'none' : 'auto';
        };

        // Fokus awal
        inputs[0]?.focus();

        // Delegasi paste pada container: bisa paste dari mana saja
        root.addEventListener('paste', (e) => {
            const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });

        // Global paste (kalau user nggak fokus di kotak OTP)
        window.addEventListener('paste', (e) => {
            if (inputs.includes(document.activeElement)) return;
            const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });

        inputs.forEach((el, idx) => {
            // pilih isi saat fokus biar enak edit
            el.addEventListener('focus', () => el.select?.());

            // Handle input (termasuk autofill yang ngedump banyak digit ke satu kotak)
            el.addEventListener('input', () => {
                const v = onlyDigits(el.value);
                if (v.length > 1) {
                    // kalau user/autofill menaruh >1 digit di satu kotak, pecah ke semua kotak
                    fillFromString(v);
                    return;
                }
                el.value = v; // keep single digit
                if (v && idx < inputs.length - 1) {
                    inputs[idx + 1].focus();
                    inputs[idx + 1].select?.();
                }
                toggleSubmit();
            });

            // Navigasi & guard
            el.addEventListener('keydown', (e) => {
                const allowed = ['Backspace', 'Tab', 'ArrowLeft', 'ArrowRight', 'Delete', 'Home', 'End', 'Enter'];
                const isDigit = e.key >= '0' && e.key <= '9';

                // Hanya izinkan angka & tombol kontrol
                if (!isDigit && !allowed.includes(e.key) && !e.ctrlKey && !e.metaKey) {
                    e.preventDefault();
                }

                // Backspace mundur kalau kosong
                if (e.key === 'Backspace' && !el.value && idx > 0) {
                    inputs[idx - 1].focus();
                    inputs[idx - 1].select?.();
                }

                // Enter submit kalau sudah lengkap
                if (e.key === 'Enter') {
                    const form = document.getElementById('otpForm');
                    if (!form) return;
                    if (readCode().length === len) {
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                }
            });

            // Paste langsung di input
            el.addEventListener('paste', (e) => {
                const text = (e.clipboardData || window.clipboardData)?.getData('text') || '';
                if (!text) return;
                e.preventDefault();
                fillFromString(text);
            });

            // Safari/iOS kadang kirim event ini untuk paste
            el.addEventListener('beforeinput', (e) => {
                if (e.inputType === 'insertFromPaste') {
                    const text = e.dataTransfer ? e.dataTransfer.getData('text') : (e.data || '');
                    if (text) {
                        e.preventDefault();
                        fillFromString(text);
                    }
                }
            });
        });

        // Validasi saat submit
        const form = document.getElementById('otpForm');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (readCode().length !== len) {
                    e.preventDefault();
                    toggleSubmit();
                }
            });
        }

        // inisialisasi tombol
        toggleSubmit();
    })();
</script>