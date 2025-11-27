import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
);

const MotionSystem = (() => {
    let revealObserver = null;

    function initScrollReveal() {
        const revealEls = document.querySelectorAll("[data-reveal]");
        if (!revealEls.length) return;

        if (prefersReducedMotion.matches) {
            revealEls.forEach((el) => {
                el.classList.add("is-revealed");
                el.setAttribute("data-reveal-visible", "true");
            });
            if (revealObserver) {
                revealObserver.disconnect();
            }
            return;
        }

        if (revealObserver) {
            revealObserver.disconnect();
        }

        revealObserver = new IntersectionObserver(handleReveal, {
            threshold: 0.15,
            rootMargin: "0px 0px -5% 0px",
        });

        revealEls.forEach((el) => {
            const delay = el.dataset.revealDelay;
            if (delay) {
                el.style.setProperty("--reveal-delay", `${delay}ms`);
            }
            revealObserver.observe(el);
        });
    }

    function handleReveal(entries, observer) {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const target = entry.target;
            target.classList.add("is-revealed");
            target.setAttribute("data-reveal-visible", "true");
            target.style.removeProperty("--reveal-delay");
            observer.unobserve(target);
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        initScrollReveal();

        if (typeof prefersReducedMotion.addEventListener === "function") {
            prefersReducedMotion.addEventListener("change", initScrollReveal);
        } else if (typeof prefersReducedMotion.addListener === "function") {
            prefersReducedMotion.addListener(initScrollReveal);
        }
    });

    return {
        refresh: initScrollReveal,
    };
})();

window.PatunganMotion = MotionSystem;
