document.addEventListener("DOMContentLoaded", () => {
    const root = document.getElementById("verification-status");
    if (!root) return;

    const total = parseInt(root.dataset.seconds || "5", 10);
    const c = document.getElementById("countdown");
    const bar = document.getElementById("progressbar");
    const link = document.getElementById("loginLink");
    const loadingText = document.getElementById("loadingText");

    let s = total;

    // Set awal
    if (c) c.textContent = String(s);
    if (bar) bar.style.width = "0%";

    const tick = () => {
        s -= 1;
        if (c) c.textContent = String(Math.max(s, 0));
        if (bar) {
            const elapsed = total - s;
            const pct = Math.min(100, Math.round((elapsed / total) * 100));
            bar.style.width = pct + "%";
        }

        if (s <= 0) {
            // Selesai: aktifkan link + redirect
            if (loadingText) loadingText.textContent = "Mengalihkan...";
            if (link) {
                link.classList.remove(
                    "pointer-events-none",
                    "opacity-60",
                    "bg-patungan-green/80"
                );
                link.classList.add("bg-patungan-green");
                link.setAttribute("aria-disabled", "false");
                window.location.href = link.href;
            }
            clearInterval(t);
        }
    };

    const t = setInterval(tick, 1000);
});
