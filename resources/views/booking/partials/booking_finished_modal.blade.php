{{-- Success celebration modal with progress bar --}}
<div id="booking-finished-modal" class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/50 p-4 backdrop-blur-sm" aria-hidden="true">
    <div class="relative bg-gradient-to-br from-emerald-50 to-white rounded-3xl shadow-2xl max-w-md w-full p-8 text-center overflow-hidden animate-scale-in">
        {{-- Decorative elements --}}
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600"></div>

        {{-- Success icon with animation --}}
        <div class="mb-4 relative">
            <div class="mx-auto w-24 h-24 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-lg animate-bounce-in">
                <svg class="w-14 h-14 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            {{-- Confetti effect --}}
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-0 left-1/4 w-2 h-2 bg-yellow-400 rounded-full animate-confetti-1"></div>
                <div class="absolute top-0 right-1/4 w-2 h-2 bg-pink-400 rounded-full animate-confetti-2"></div>
                <div class="absolute top-0 left-1/3 w-1.5 h-1.5 bg-blue-400 rounded-full animate-confetti-3"></div>
                <div class="absolute top-0 right-1/3 w-1.5 h-1.5 bg-purple-400 rounded-full animate-confetti-4"></div>
            </div>
        </div>

        {{-- Title --}}
        <h3 class="text-3xl font-bold text-emerald-600 mb-2">Berhasil!</h3>
        <p class="text-slate-600 mb-6">Pembayaran Anda telah diterima</p>

        {{-- Progress bar --}}
        <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-3">
            <div id="booking-finished-progress" class="h-full bg-gradient-to-r from-emerald-400 to-emerald-600 rounded-full transition-all duration-100 ease-linear" style="width: 100%"></div>
        </div>
    </div>
</div>

<style>
    @keyframes scale-in {
        from {
            transform: scale(0.8);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes bounce-in {
        0% {
            transform: scale(0);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes confetti-1 {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(150px) rotate(180deg);
            opacity: 0;
        }
    }

    @keyframes confetti-2 {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(140px) rotate(-180deg);
            opacity: 0;
        }
    }

    @keyframes confetti-3 {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(160px) rotate(270deg);
            opacity: 0;
        }
    }

    @keyframes confetti-4 {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(130px) rotate(-270deg);
            opacity: 0;
        }
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }

    .animate-bounce-in {
        animation: bounce-in 0.5s ease-out;
    }

    .animate-confetti-1 {
        animation: confetti-1 1.2s ease-out forwards;
    }

    .animate-confetti-2 {
        animation: confetti-2 1.3s ease-out forwards;
    }

    .animate-confetti-3 {
        animation: confetti-3 1.1s ease-out forwards;
    }

    .animate-confetti-4 {
        animation: confetti-4 1.4s ease-out forwards;
    }
</style>

<script>
    (function() {
        let countdownHandle = null;
        let countdownStart = 0;
        let countdownDuration = 0;
        let countdownRedirect = null;
        let isCountdownActive = false;

        function showModal(redirectUrl, seconds = 5) {
            const modal = document.getElementById('booking-finished-modal');
            const progressBar = document.getElementById('booking-finished-progress');
            if (!modal) return;

            // Block duplicate calls while countdown is running
            if (isCountdownActive) return;

            // Cancel existing animation if any
            if (countdownHandle) {
                cancelAnimationFrame(countdownHandle);
                countdownHandle = null;
            }

            // Show modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // mark countdown as running now that modal is visible
            isCountdownActive = true;

            countdownDuration = Math.max(0, seconds * 1000);
            countdownStart = performance.now();
            countdownRedirect = redirectUrl;

            if (progressBar) progressBar.style.width = '100%';

            const tick = (now) => {
                const elapsed = Math.min(countdownDuration, now - countdownStart);
                const remaining = Math.max(0, countdownDuration - elapsed);
                const percentage = countdownDuration === 0 ? 0 : (remaining / countdownDuration) * 100;
                if (progressBar) progressBar.style.width = percentage + '%';

                if (remaining <= 0) {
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
            if (redirectUrl) {
                window.location.href = redirectUrl;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // expose helper
            window.showBookingFinishedModal = showModal;
            window.hideBookingFinishedModal = hideModal;
        });
    })();
</script>