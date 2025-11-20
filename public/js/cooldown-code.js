document.addEventListener("DOMContentLoaded", () => {
    // ===== Resend cooldown =====
    const COOLDOWN = 60,
        KEY = "otp_resend_until";
    const resendBtn = document.getElementById("resendBtn");
    const resendHint = document.getElementById("resendHint");
    let timer = null;

    function startCooldown(seconds) {
        if (!resendBtn || !resendHint) return;
        let s = seconds;
        resendBtn.setAttribute("disabled", "disabled");
        resendHint.textContent = `Tunggu ${s} detik untuk kirim ulang.`;
        clearInterval(timer);
        timer = setInterval(() => {
            s -= 1;
            resendHint.textContent = `Tunggu ${s} detik untuk kirim ulang.`;
            if (s <= 0) {
                clearInterval(timer);
                resendBtn.removeAttribute("disabled");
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
            // biarkan submit jalan; cooldown mulai segera
            setTimeout(() => startCooldown(COOLDOWN), 0);
        });
    }

    // ===== OTP inputs =====
    const root = document.getElementById("otp-group");
    if (!root) return;

    const inputs = Array.from(root.querySelectorAll("input.otp-input"));
    const hidden = document.getElementById("otp_code");
    const btn = document.getElementById("otpVerifyBtn");
    const len = parseInt(root.dataset.length || "6", 10);
    const AUTOSUBMIT = true; // set ke false kalau tak mau auto-submit

    const sync = () => {
        const code = inputs
            .map((i) => i.value.replace(/\D/g, ""))
            .join("")
            .slice(0, len);
        if (hidden) hidden.value = code;
        if (btn) btn.disabled = code.length !== len;

        if (code.length === len && AUTOSUBMIT) {
            // Hindari double submit: disable tombol lalu submit form terdekat
            btn?.setAttribute("disabled", "disabled");
            const form = root.closest("form");
            form?.requestSubmit ? form.requestSubmit() : form?.submit();
        }
    };

    const fillFromString = (str) => {
        const digits = (str || "").replace(/\D/g, "").slice(0, len).split("");
        inputs.forEach((el, i) => {
            el.value = digits[i] || "";
        });
        const last =
            inputs[Math.max(0, Math.min(digits.length, inputs.length) - 1)];
        (last || inputs[0]).focus();
        sync();
    };

    // Fokus awal
    inputs[0]?.focus();

    inputs.forEach((el, idx) => {
        el.addEventListener("focus", () => el.select());

        // Ketik 1 digit → lompat
        el.addEventListener("input", () => {
            let v = el.value.replace(/\D/g, "");
            if (v.length > 1) {
                // handle paste ke 1 kotak (Android/iOS/gboard)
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

        // Boleh digit & tombol kontrol saja
        el.addEventListener("keydown", (e) => {
            const isDigit = e.key >= "0" && e.key <= "9";
            const control = [
                "Backspace",
                "Tab",
                "ArrowLeft",
                "ArrowRight",
                "Delete",
                "Home",
                "End",
                "Enter",
            ].includes(e.key);
            if (!isDigit && !control) e.preventDefault();

            // Backspace di kosong → mundur
            if (e.key === "Backspace" && !el.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].select();
            }

            // Enter → submit jika sudah lengkap
            if (e.key === "Enter") {
                const form = root.closest("form");
                form?.requestSubmit ? form.requestSubmit() : form?.submit();
            }
        });

        // Paste langsung ke kotak
        el.addEventListener("paste", (e) => {
            const text =
                (e.clipboardData || window.clipboardData).getData("text") || "";
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });

        // Drag & drop text (jarang, tapi didukung)
        el.addEventListener("drop", (e) => {
            const text = e.dataTransfer?.getData("text") || "";
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        });

        // iOS insertFromPaste kadang lewat beforeinput
        el.addEventListener("beforeinput", (e) => {
            if (e.inputType === "insertFromPaste" && e.data) {
                e.preventDefault();
                fillFromString(e.data);
            }
        });
    });

    // Paste di mana saja di halaman (fallback)
    window.addEventListener("paste", (e) => {
        if (!inputs.includes(document.activeElement)) {
            const text =
                (e.clipboardData || window.clipboardData).getData("text") || "";
            if (!text) return;
            e.preventDefault();
            fillFromString(text);
        }
    });

    // Paste di container (klik area kosong, lalu Ctrl+V)
    root.addEventListener("paste", (e) => {
        const text =
            (e.clipboardData || window.clipboardData).getData("text") || "";
        if (!text) return;
        e.preventDefault();
        fillFromString(text);
    });

    sync();
});
