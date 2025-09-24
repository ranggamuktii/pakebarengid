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

    {{-- Polling untuk auto-redirect saat sudah verified --}}
    <div id="verify-notice"
        data-poll-url="{{ route('verification.poll') }}"
        data-status-url="{{ route('verification.status') }}"
        class="hidden"></div>

    {{-- FORM OTP (tidak ada nested form / <p> membungkus form) --}}
    <form id="otpForm" method="POST" action="{{ route('verification.code.verify') }}" class="mt-6 max-w-sm mx-auto" autocomplete="one-time-code">
        @csrf
        <input type="hidden" name="code" id="otp_code">

        {{-- 6 kotak OTP --}}
        <div id="otp-group" data-length="6" class="flex items-center justify-center gap-2 select-none" aria-label="Masukkan kode 6 digit">
            @for ($i = 0; $i
            < 6; $i++)
                <input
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
    </form>

    <form id="resendForm" method="POST" action="{{ route('verification.code.send') }}" class="mt-4 text-center">
        @csrf
        {{-- Tombol submit: type="submit", awalnya disabled --}}
        <x-primary-button
            id="otpVerifyBtn"
            type="submit"
            class="w-full flex items-center justify-center disabled:opacity-60"
            disabled>
            Verifikasi
        </x-primary-button>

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
        // ... (bagian resend cooldown tidak berubah)
        const COOLDOWN = 60,
            KEY = "otp_resend_until";
        const resendBtn = document.getElementById("resendBtn");
        const resendHint = document.getElementById("resendHint");
        let cdTimer = null;

        function setBtnState(btn, enabled) {
            if (!btn) return;
            btn.disabled = !enabled;
            btn.style.pointerEvents = enabled ? "auto" : "none";
            btn.style.opacity = enabled ? "1" : "0.6";
        }

        function startCooldown(seconds) {
            if (!resendBtn || !resendHint) return;
            let s = seconds;
            setBtnState(resendBtn, false);
            resendHint.textContent = `Tunggu ${s} detik untuk kirim ulang.`;
            clearInterval(cdTimer);
            cdTimer = setInterval(() => {
                s -= 1;
                resendHint.textContent = `Tunggu ${s} detik untuk kirim ulang.`;
                if (s <= 0) {
                    clearInterval(cdTimer);
                    setBtnState(resendBtn, true);
                    resendHint.textContent = "Kamu bisa kirim ulang kode.";
                    localStorage.removeItem(KEY);
                }
            }, 1000);
        }

        if (resendBtn && resendHint) {
            const until = parseInt(localStorage.getItem(KEY) || "0", 10);
            const remain = Math.ceil((until - Date.now()) / 1000);
            if (until && remain > 0) startCooldown(remain);
            resendBtn.addEventListener("click", () => {
                const untilAt = Date.now() + COOLDOWN * 1000;
                localStorage.setItem(KEY, String(untilAt));
                setTimeout(() => startCooldown(COOLDOWN), 0);
            });
        }

        // ====== OTP behaviour ======
        const form = document.getElementById("otpForm");
        const root = document.getElementById("otp-group");
        const hidden = document.getElementById("otp_code");
        const btn = document.getElementById("otpVerifyBtn");
        if (!form || !root || !hidden || !btn) return;

        const inputs = Array.from(root.querySelectorAll("input.otp-input"));
        const len = parseInt(root.dataset.length || "6", 10);

        function enableVerify(enabled) {
            setBtnState(btn, enabled);
        }

        const sync = () => {
            const code = inputs.map(i => i.value.replace(/\D/g, "")).join("").slice(0, len);
            hidden.value = code;
            enableVerify(code.length === len);
        };

        const fillFromString = (str) => {
            const digits = (str || "").replace(/\D/g, "").slice(0, len).split("");
            inputs.forEach((el, i) => el.value = digits[i] || "");
            const last = inputs[Math.max(0, Math.min(digits.length, inputs.length) - 1)];
            (last || inputs[0]).focus();
            (last || inputs[0]).select?.();
            sync();
        };

        inputs[0] && inputs[0].focus();

        inputs.forEach((el, idx) => {
            el.addEventListener("focus", () => el.select());

            el.addEventListener("input", () => {
                let v = el.value.replace(/\D/g, "");
                if (v.length > 1) {
                    fillFromString(v);
                    return;
                }
                el.value = v.slice(-1);
                if (el.value && idx < inputs.length - 1) {
                    inputs[idx + 1].focus();
                    inputs[idx + 1].select();
                }
                sync();
            });

            el.addEventListener("keydown", (e) => {
                const allowed = ["Backspace", "Tab", "ArrowLeft", "ArrowRight", "Delete", "Home", "End", "Enter"];
                const isDigit = e.key >= "0" && e.key <= "9";

                // --- PERBAIKAN DI SINI ---
                if (!isDigit && !allowed.includes(e.key) && !e.ctrlKey && !e.metaKey) {
                    e.preventDefault();
                }

                if (e.key === "Backspace" && !el.value && idx > 0) {
                    inputs[idx - 1].focus();
                    inputs[idx - 1].select();
                }
                if (e.key === "Enter") {
                    const code = inputs.map(i => i.value.replace(/\D/g, "")).join("").slice(0, len);
                    hidden.value = code;
                    if (code.length === len) {
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                }
            });

            el.addEventListener("paste", (e) => {
                const text = (e.clipboardData || window.clipboardData).getData("text") || "";
                if (!text) return;
                e.preventDefault();
                fillFromString(text);
            });

            el.addEventListener("beforeinput", (e) => {
                if (e.inputType === "insertFromPaste") {
                    const text = e.dataTransfer ? e.dataTransfer.getData("text") : (e.data || "");
                    if (text) {
                        e.preventDefault();
                        fillFromString(text);
                    }
                }
            });
        });

        root.addEventListener("paste", (e) => {
            const text = (e.clipboardData || window.clipboardData).getData("text") || "";
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });
        window.addEventListener("paste", (e) => {
            if (inputs.includes(document.activeElement)) return;
            const text = (e.clipboardData || window.clipboardData).getData("text") || "";
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });

        form.addEventListener("submit", (e) => {
            const code = inputs.map(i => i.value.replace(/\D/g, "")).join("").slice(0, len);
            hidden.value = code;
            if (code.length !== len) {
                e.preventDefault();
                enableVerify(false);
            }
        });

        // ... (bagian polling tidak berubah)
        const notice = document.getElementById("verify-notice");
        if (notice) {
            const pollUrl = notice.dataset.pollUrl;
            const statusUrl = notice.dataset.statusUrl;
            if (pollUrl && statusUrl) {
                setInterval(async () => {
                    try {
                        const res = await fetch(pollUrl, {
                            headers: {
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            cache: "no-store"
                        });
                        if (res.status === 401) return;
                        const data = await res.json();
                        if (data && data.verified) window.location.href = statusUrl;
                    } catch {}
                }, 3000);
            }
        }
    })();
</script>



{{-- Form OTP --}}
<!-- <form method="POST" action="{{ route('verification.code.verify') }}" class="mt-6 max-w-sm mx-auto" autocomplete="one-time-code">
        @csrf
        <input type="hidden" name="code" id="otp_code">

        <div
            id="otp-group"
            data-length="6"
            role="group"
            aria-label="Masukkan kode verifikasi 6 digit"
            class="flex items-center justify-center gap-2 select-none">
            @for ($i = 0; $i
            < 6; $i++)
                <input
                type="text"
                inputmode="numeric"
                pattern="\d*"
                maxlength="1"
                class="otp-input w-12 h-14 text-center text-xl font-semibold rounded-xl border border-gray-200
                       focus:outline-none focus:ring-2 focus:ring-violet-400 focus:border-violet-400 bg-gray-50"
                aria-label="Digit {{ $i + 1 }}"
                autocomplete="one-time-code"
                autocapitalize="off"
                autocorrect="off"
                enterkeyhint="done" />
            @endfor
        </div>

        <x-input-error :messages="$errors->get('code')" class="mt-3 text-center" />

        <x-primary-button id="otpVerifyBtn" class="w-full mt-4 disabled:opacity-60 disabled:pointer-events-none flex items-center justify-center">
            Verifikasi
        </x-primary-button>

        <p class="mt-3 text-center text-sm text-patungan-grey">
            Tidak menerima email?
            <button id="resendBtn" type="submit" formaction="{{ route('verification.code.send') }}" formmethod="POST" class="font-medium text-violet-600 hover:underline ml-1">
                Kirim Ulang
            </button>
            <span id="resendHint" class="ml-2"></span>
        </p>
    </form> -->