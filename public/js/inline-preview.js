(function () {
    window.toggleInlineImage = function (targetId, src, triggerEl) {
        const wrap = document.getElementById(targetId);
        if (!wrap) return;

        const img = wrap.querySelector("img");

        const isHidden = wrap.classList.contains("hidden");
        if (isHidden) {
            if (img && !img.getAttribute("src"))
                img.setAttribute("src", src || "");
            wrap.classList.remove("hidden");
            // aksesibilitas + ubah label tombol
            if (triggerEl) {
                triggerEl.setAttribute("aria-expanded", "true");
                const openText =
                    triggerEl.getAttribute("data-open-text") || "Hide Image";
                triggerEl.textContent = openText;
            }
            // pastikan user melihat preview yang baru terbuka
            setTimeout(() => {
                wrap.scrollIntoView({ behavior: "smooth", block: "nearest" });
            }, 0);
        } else {
            wrap.classList.add("hidden");
            if (triggerEl) {
                triggerEl.setAttribute("aria-expanded", "false");
                const closeText =
                    triggerEl.getAttribute("data-close-text") || "View Image";
                triggerEl.textContent = closeText;
            }
        }
    };
})();
