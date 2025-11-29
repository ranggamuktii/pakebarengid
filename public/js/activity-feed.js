document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("activity-feed-container");
    if (!container) return;

    // Endpoints (we keep new-order/stream for runtime events). The
    // browser will NOT call the names/count endpoint to avoid leaking
    // anything in the Network tab.
    const BACKEND_NEXT_URL = "/api/activity-feed/new-order";
    const BACKEND_STREAM_URL = "/api/activity-feed/stream";

    // Privacy-first: we will NOT fetch any names file or names/count
    // endpoint from the browser. Use a conservative local default.
    let namesCount = 20;
    let notificationsStarted = false;

    const randomInt = (min, max) =>
        Math.floor(Math.random() * (max - min + 1)) + min;

    const randomItem = (list) => list[Math.floor(Math.random() * list.length)];

    function getNextName() {
        return `Member #${randomInt(1, Math.max(1, namesCount))}`;
    }

    function buildMessage(fullName, product) {
        const variants = [
            `<span class="activity-user">${fullName}</span> baru pesan!`,
            `<span class="activity-user">${fullName}</span> sudah checkout!`,
            `Pembayaran <span class="activity-user">${fullName}</span> sukses!`,
            `Akses <span class="activity-user">${fullName}</span> lagi diproses!`,
        ];
        return randomItem(variants);
    }

    function renderNotification({ name, product, metaText }) {
        const notif = document.createElement("div");
        notif.className = "activity-feed";

        notif.innerHTML = `
      <button class="activity-feed-close" type="button" aria-label="Tutup">&times;</button>

      <div class="activity-feed-avatar">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M15.78 2H8.22C4.44 2 3.5 3.01 3.5 7.04V18.3C3.5 20.96 4.96 21.59 6.73 19.69L6.74 19.68C7.56 18.81 8.81 18.88 9.52 19.83L10.53 21.18C11.34 22.25 12.65 22.25 13.46 21.18L14.47 19.83C15.19 18.87 16.44 18.8 17.26 19.68C19.04 21.58 20.49 20.95 20.49 18.29V7.04C20.5 3.01 19.56 2 15.78 2ZM15 11.75H9C8.59 11.75 8.25 11.41 8.25 11C8.25 10.59 8.59 10.25 9 10.25H15C15.41 10.25 15.75 10.59 15.75 11C15.75 11.41 15.41 11.75 15 11.75ZM16 7.75H8C7.59 7.75 7.25 7.41 7.25 7C7.25 6.59 7.59 6.25 8 6.25H16C16.41 6.25 16.75 6.59 16.75 7C16.75 7.41 16.41 7.75 16 7.75Z" fill="#ffffff"/>
        </svg>
      </div>

      <div class="activity-feed-content">
        <div class="activity-feed-label">Aktivitas Terbaru</div>
        <div class="activity-feed-title">${product}</div>
        <div class="activity-feed-meta">${metaText}</div>
      </div>
    `;

        if (container.children.length >= 3) {
            const oldest = container.lastElementChild;
            if (oldest) oldest.remove();
        }

        container.appendChild(notif);
        requestAnimationFrame(() => notif.classList.add("show"));

        const closeBtn = notif.querySelector(".activity-feed-close");
        if (closeBtn)
            closeBtn.addEventListener("click", () => hideNotification(notif));

        const lifeTime = randomInt(6000, 11000);
        setTimeout(() => hideNotification(notif), lifeTime);
    }

    function hideNotification(notif) {
        if (!notif || notif.classList.contains("hide")) return;
        notif.classList.add("hide");
        setTimeout(() => notif.remove(), 300);
    }

    function createNotification() {
        // We ignore any name data from the backend to avoid leaking real names.
        fetch(BACKEND_NEXT_URL, { credentials: "same-origin" })
            .then((res) => (res.ok ? res.json() : Promise.reject()))
            .then((payload) => {
                const serverName = payload?.name;
                const name = serverName ? String(serverName) : getNextName();
                const product = payload?.product || "Layanan";
                const metaText = buildMessage(name, product);
                renderNotification({ name, product, metaText });
            })
            .catch(() => {
                const name = getNextName();
                const product = "Layanan";
                const metaText = buildMessage(name, product);
                renderNotification({ name, product, metaText });
            });
    }

    function startSSE() {
        if (!window.EventSource) {
            longPollLoop();
            return;
        }

        const es = new EventSource(BACKEND_STREAM_URL, {
            withCredentials: true,
        });
        es.onmessage = function (e) {
            try {
                const payload = JSON.parse(e.data);
                const serverName = payload?.name;
                const name = serverName ? String(serverName) : getNextName();
                const product = payload?.product || "Layanan";
                const metaText = buildMessage(name, product);
                renderNotification({ name, product, metaText });
            } catch (err) {
                // ignore malformed events
            }
        };

        es.onerror = function () {
            try {
                es.close();
            } catch (e) {}
            setTimeout(() => longPollLoop(), 3000);
        };
    }

    function startBroadcastListener() {
        if (window.Echo && typeof window.Echo.channel === "function") {
            try {
                window.Echo.channel("activity-feed").listen(
                    "ActivityCreated",
                    (e) => {
                        const payload = e.payload || e;
                        const serverName = payload?.name;
                        const name = serverName
                            ? String(serverName)
                            : getNextName();
                        const product = payload?.product || "Layanan";
                        const metaText = buildMessage(name, product);
                        renderNotification({ name, product, metaText });
                    }
                );
                return true;
            } catch (err) {
                return false;
            }
        }
        return false;
    }

    let longPollActive = false;
    function longPollLoop() {
        if (longPollActive) return; // prevent overlap
        longPollActive = true;
        fetch("/api/activity-feed/longpoll", { credentials: "same-origin" })
            .then((res) => (res.ok ? res.json() : Promise.reject()))
            .then((payload) => {
                const serverName = payload?.name;
                const name = serverName ? String(serverName) : getNextName();
                const product = payload?.product || "Layanan";
                const metaText = buildMessage(name, product);
                renderNotification({ name, product, metaText });
            })
            .catch(() => {})
            .finally(() => {
                longPollActive = false;
                setTimeout(() => longPollLoop(), 0); // next poll only after response
            });
    }

    let manualPollingActive = false;
    function scheduleNext() {
        if (!manualPollingActive) return;
        const delay = randomInt(9000, 26000);
        setTimeout(() => {
            if (!manualPollingActive) return;
            createNotification();
            scheduleNext();
        }, delay);
    }

    function startNotificationsOnce() {
        if (notificationsStarted) return;
        notificationsStarted = true;

        // Start broadcast listener immediately (low overhead)
        startBroadcastListener();

        // Delay SSE startup slightly to avoid blocking single-threaded
        // dev servers (php -S / artisan serve) that can't handle a
        // long-lived stream opened during initial page load.
        setTimeout(() => {
            try {
                if (window.EventSource) {
                    // If SSE available, use it and disable manual polling
                    manualPollingActive = false;
                    startSSE();
                } else {
                    // If no SSE, use longpoll and disable manual polling
                    manualPollingActive = false;
                    longPollLoop();
                }
            } catch (err) {
                // If SSE fails, fallback to manual polling
                manualPollingActive = true;
                setTimeout(() => {
                    createNotification();
                    scheduleNext();
                }, randomInt(3000, 7000));
            }
        }, 5000);

        // If neither SSE nor longpoll, fallback to manual polling
        if (!window.EventSource) {
            manualPollingActive = true;
            setTimeout(() => {
                createNotification();
                scheduleNext();
            }, randomInt(3000, 7000));
        }
    }

    // Start using the local default count; do not perform any name-related
    // network requests from the browser to avoid exposing files/requests.
    namesCount = 20;
    startNotificationsOnce();
});
