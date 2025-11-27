{{-- Modern Success Modal --}}
<div id="booking-finished-modal"
    class="fixed inset-0 z-[200] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300"
    aria-hidden="true">

    <div
        class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-sm p-8 text-center overflow-hidden transform transition-all scale-95 opacity-0 animate-modal-entry">

        {{-- Background decorative glow --}}
        <div
            class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-32 bg-emerald-500/10 blur-3xl rounded-full pointer-events-none">
        </div>

        {{-- Success Icon with Stroke Animation --}}
        <div class="relative mb-6 flex justify-center">
            {{-- Confetti Container --}}
            <div class="absolute inset-0 pointer-events-none flex justify-center items-center">
                <div class="w-1 h-1 bg-yellow-400 rounded-full absolute animate-pop-tl"></div>
                <div class="w-1 h-1 bg-emerald-400 rounded-full absolute animate-pop-tr"></div>
                <div class="w-1 h-1 bg-blue-400 rounded-full absolute animate-pop-bl"></div>
                <div class="w-1 h-1 bg-purple-400 rounded-full absolute animate-pop-br"></div>
            </div>

            <div
                class="relative w-20 h-20 flex items-center justify-center rounded-full bg-emerald-50 ring-8 ring-emerald-50/50">
                <svg class="w-10 h-10 text-emerald-500 checkmark" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path class="checkmark-check" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        {{-- Text Content --}}
        <h3 class="text-2xl font-extrabold text-slate-800 mb-2 tracking-tight">Pembayaran Berhasil!</h3>
        <p class="text-slate-500 text-sm mb-8 leading-relaxed">Terima kasih! Pesanan Anda telah terkonfirmasi.
            Mengalihkan Anda ke halaman detail...</p>

        {{-- Progress Pill --}}
        <div class="relative w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-6">
            <div id="booking-finished-progress"
                class="absolute top-0 left-0 h-full bg-emerald-500 rounded-full transition-all duration-100 ease-linear w-full">
            </div>
        </div>

        {{-- Manual Action Button --}}
        <button type="button" onclick="window.finalizeCountdownNow()"
            class="w-full py-3 px-4 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all active:scale-95 shadow-sm text-sm">
            Lanjut Sekarang
        </button>
    </div>
</div>

<style>
    /* Entry Animation */
    @keyframes modal-pop {
        0% {
            transform: scale(0.95);
            opacity: 0;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .animate-modal-entry {
        animation: modal-pop 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Checkmark Stroke Animation */
    .checkmark-check {
        stroke-dasharray: 24;
        stroke-dashoffset: 24;
        animation: draw-check 0.6s 0.2s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }

    @keyframes draw-check {
        to {
            stroke-dashoffset: 0;
        }
    }

    /* Confetti Pops */
    @keyframes pop-tl {
        0% {
            transform: translate(0, 0);
            opacity: 1;
        }

        100% {
            transform: translate(-40px, -40px);
            opacity: 0;
        }
    }

    @keyframes pop-tr {
        0% {
            transform: translate(0, 0);
            opacity: 1;
        }

        100% {
            transform: translate(40px, -30px);
            opacity: 0;
        }
    }

    @keyframes pop-bl {
        0% {
            transform: translate(0, 0);
            opacity: 1;
        }

        100% {
            transform: translate(-30px, 40px);
            opacity: 0;
        }
    }

    @keyframes pop-br {
        0% {
            transform: translate(0, 0);
            opacity: 1;
        }

        100% {
            transform: translate(30px, 50px);
            opacity: 0;
        }
    }

    .animate-pop-tl {
        animation: pop-tl 0.8s ease-out forwards;
    }

    .animate-pop-tr {
        animation: pop-tr 0.8s ease-out forwards;
    }

    .animate-pop-bl {
        animation: pop-bl 0.8s ease-out forwards;
    }

    .animate-pop-br {
        animation: pop-br 0.8s ease-out forwards;
    }
</style>

<script>
    (function() {
        let countdownHandle = null;
        let countdownStart = 0;
        let countdownDuration = 0;
        let countdownRedirect = null;
        let isCountdownActive = false;

        // Fungsi Global untuk tombol manual
        window.finalizeCountdownNow = function() {
            finalizeCountdown();
        };

        function showModal(redirectUrl, seconds = 5) {
            const modal = document.getElementById('booking-finished-modal');
            const progressBar = document.getElementById('booking-finished-progress');

            if (!modal) return;
            if (isCountdownActive) return;

            if (countdownHandle) {
                cancelAnimationFrame(countdownHandle);
                countdownHandle = null;
            }

            // Tampilkan Modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Reset animasi centang (sedikit hack DOM agar animasi replay)
            const checkSvg = modal.querySelector('.checkmark');
            if (checkSvg) {
                const parent = checkSvg.parentNode;
                parent.innerHTML = parent.innerHTML;
            }

            isCountdownActive = true;
            countdownDuration = Math.max(0, seconds * 1000);
            countdownStart = performance.now();
            countdownRedirect = redirectUrl;

            if (progressBar) progressBar.style.width = '0%'; // Mulai dari 0 ke 100 atau sebaliknya

            const tick = (now) => {
                const elapsed = Math.min(countdownDuration, now - countdownStart);
                // Kita buat bar berkurang dari 100% ke 0% agar terlihat seperti "waktu habis"
                const remainingRatio = 1 - (elapsed / countdownDuration);
                const percentage = Math.max(0, remainingRatio * 100);

                if (progressBar) progressBar.style.width = percentage + '%';

                if (elapsed >= countdownDuration) {
                    finalizeCountdown();
                } else {
                    countdownHandle = requestAnimationFrame(tick);
                }
            };

            countdownHandle = requestAnimationFrame(tick);
        }

        function hideModal() {
            const modal = document.getElementById('booking-finished-modal');
            if (!modal) return;
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            if (countdownHandle) {
                cancelAnimationFrame(countdownHandle);
                countdownHandle = null;
            }
            isCountdownActive = false;
        }

        function finalizeCountdown() {
            const progressBar = document.getElementById('booking-finished-progress');
            if (countdownHandle) {
                cancelAnimationFrame(countdownHandle);
                countdownHandle = null;
            }
            if (progressBar) progressBar.style.width = '0%';

            isCountdownActive = false;
            const redirectUrl = countdownRedirect;
            countdownRedirect = null;

            // Effect visual sebelum redirect (opsional)
            const modalContent = document.querySelector('#booking-finished-modal > div');
            if (modalContent) modalContent.style.opacity = '0.5';

            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            window.showBookingFinishedModal = showModal;
            window.hideBookingFinishedModal = hideModal;
        });
    })();
</script>
