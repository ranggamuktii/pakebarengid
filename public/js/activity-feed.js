/**
 * Activity Feed System v2.0
 * WARNING: No longpoll endpoint used. Uses polling with /api/orders/recent
 * Last updated: 2024-12-02
 */
document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("activity-feed-container");
    if (!container) return;

    // Prevent any old longpoll requests from cache
    if (window.longPollLoop) {
        delete window.longPollLoop;
    }
    if (window.longPollActive !== undefined) {
        delete window.longPollActive;
    }

    // ====== ENDPOINTS ======
    const BACKEND_PRIMARY_URL = "/api/orders/recent";
    const BACKEND_FALLBACK_URL = "/api/customer-activity/batch";

    function fetchOneOrderAndShow(nextDelayCallback) {
        fetch(BACKEND_PRIMARY_URL, { credentials: "same-origin" })
            .then((res) => {
                if (res.status === 204) {
                    // Kuota habis hari ini: jangan paksa lagi, tapi tetap schedule berikutnya
                    return null;
                }
                if (!res.ok) throw new Error("primary failed");
                return res.json();
            })
            .then((order) => {
                if (order) {
                    renderNotification(order);
                }
            })
            .catch(() => {
                // Fallback: kalau mau, ambil 1 item dari /batch (pakai [0] saja)
                return fetch(`${BACKEND_FALLBACK_URL}?count=1`, {
                    credentials: "same-origin",
                })
                    .then((res) => (res.ok ? res.json() : null))
                    .then((json) => {
                        if (!json) return;
                        const item = Array.isArray(json) ? json[0] : null;
                        if (item) renderNotification(item);
                    })
                    .catch(() => {
                        // diam aja kalau gagal total
                    });
            })
            .finally(() => {
                const delay = computeNextDelay();
                setTimeout(
                    () => fetchOneOrderAndShow(nextDelayCallback),
                    delay
                );
            });
    }

    // ====== NAMA FALLBACK (PUNYAMU) ======
    const fallbackFirst = [
        "Rangga",
        "Nabila",
        "Bimo",
        "Putri",
        "Rio",
        "Fadhil",
        "Agus",
        "Melissa",
        "Yohana",
        "Dwi",
        "Andi",
        "Sari",
        "Dian",
        "Rizky",
        "Galih",
        "Aulia",
        "Indra",
        "Tama",
        "Farhan",
        "Hana",
        "Aditia",
        "Laras",
        "Syifa",
        "Cahya",
        "Nindy",
        "Bagas",
        "Gita",
        "Raka",
        "Intan",
        "Yoga",
        "Larasati",
        "Andra",
        "Fajar",
        "Alya",
        "Reza",
        "Putra",
        "Putri",
        "Fikri",
        "Arif",
        "Nadia",
        "Gilang",
        "Nisa",
        "Dinda",
        "Bima",
        "Mega",
        "Yudha",
        "Tasya",
        "Lutfi",
        "Amira",
        "Kevin",
        "Dimas",
        "Ilham",
        "Novi",
        "Riza",
        "Chika",
        "Ahmad",
        "Mira",
        "Hafiz",
        "Marcel",
        "Ananta",
        "Kezia",
        "Abel",
        "Raina",
        "Fadhil",
        "Jasmine",
        "Reyhan",
        "Aurel",
        "Rafi",
        "Rhea",
        "Darel",
        "Sheila",
        "Kayla",
        "Gerry",
        "Zahra",
        "Syakira",
        "Radit",
        "Medina",
        "Selena",
        "Sonia",
        "Olivia",
        "Viola",
        "Aisha",
        "Alvin",
        "Saskia",
        "Rendra",
        "Nayra",
        "Devan",
        "Flora",
        "Elora",
        "Reno",
        "Vega",
        "Zidan",
        "Tiara",
        "Dhea",
        "Niko",
        "Sena",
        "Bella",
        "Zaki",
        "Harun",
        "Rafa",
        "Talitha",
        "Farel",
        "Rasya",
        "Shania",
        "Darren",
        "Livia",
        "Yosef",
        "Keanu",
        "Clarissa",
        "Felicia",
        "Viona",
        "Gabriel",
        "Anindyo",
        "Kayana",
        "Yuna",
        "Zavier",
        "Elang",
        "Nayla",
    ];

    const fallbackLast = [
        "Mukti",
        "Reyna",
        "Aditya",
        "Anjani",
        "Pratama",
        "Akbar",
        "Santoso",
        "Cahyani",
        "Sari",
        "Wijaya",
        "Saputra",
        "Hidayat",
        "Ramadhan",
        "Kusuma",
        "Mahendra",
        "Permata",
        "Nurjaya",
        "Lesmana",
        "Putra",
        "Maulida",
        "Kurniawan",
        "Anggraeni",
        "Saputro",
        "Pamungkas",
        "Maheswari",
        "Maheswara",
        "Suryadi",
        "Fadillah",
        "Prameswari",
        "Pamungkas",
        "Prasetyo",
        "Wulandari",
        "Ramadhan",
        "Anggraini",
        "Hartanto",
        "Yuliani",
        "Lesmana",
        "Oktavia",
        "Kurnia",
        "Rahmania",
        "Firmansyah",
        "Herlina",
        "Ramadhani",
        "Permata",
        "Fadhilah",
        "Aditya",
        "Wijaya",
        "Meilani",
        "Cahyani",
        "Ramdhan",
        "Prameswari",
        "Maharani",
        "Fathurrahman",
        "Paramitha",
        "Wardhana",
        "Anindya",
        "Mahendra",
        "Kusuma",
        "Pradipta",
        "Hutama",
        "Widiasari",
        "Mahesa",
        "Lutfiani",
        "Rahmadani",
        "Yulianto",
        "Nathania",
        "Kurniawan",
        "Lavanya",
        "Priyandana",
        "Kirana",
        "Febiola",
        "Oktavianus",
        "Dewantara",
        "Dirgantara",
        "Maharani",
        "Rahmadina",
        "Suryaputra",
        "Mahatara",
        "Larasati",
        "Ginanjar",
        "Qalbi",
        "Satrio",
        "Meilinda",
        "Anjani",
        "Wirawan",
        "Marcelline",
        "Bagaskara",
        "Amatullah",
        "Nirmala",
        "Wibisono",
        "Rahmania",
        "Marlina",
        "Anggoro",
        "Pradipta",
        "Alisya",
        "Ramli",
        "Oktaviani",
        "Maheswara",
        "Khanza",
        "Septian",
        "Ayu",
        "Tirta",
        "Nugroho",
        "Dwi",
        "Mahardi",
        "Prameila",
        "Prasetyo",
        "Cahyaningrum",
        "Hartanto",
        "Widjaja",
        "Paramita",
        "Adeline",
        "Azzahra",
        "Santoso",
        "Baskoro",
        "Fitriani",
        "Shafira",
        "Hutagalung",
        "Sihombing",
        "Sapto",
        "Azahra",
    ];

    const curatedFallbackNames = [
        "Rangga Mukti",
        "Nabila Cahyani",
        "Bimo Santoso",
        "Putri Anjani",
        "Rio Pratama",
        "Fadhil Ramadhan",
        "Agus Saputra",
        "Melissa Sari",
        "Yohana Wulandari",
        "Dwi Lesmana",
        "Andi Mahendra",
        "Sari Permata",
        "Dian Prameswari",
        "Rizky Pamungkas",
        "Galih Mahesa",
        "Aulia Larasati",
        "Indra Hartanto",
        "Tama Yuliani",
        "Farhan Kurniawan",
        "Hana Rahmania",
        "Aditia Firmansyah",
        "Laras Permatasari",
        "Syifa Ramadhani",
        "Cahya Maheswari",
        "Nindy Herlina",
        "Bagas Wiratama",
        "Gita Maharani",
        "Raka Mahendra",
        "Intan Widjaja",
        "Yoga Suryadi",
        "Andra Pratomo",
        "Fajar Nugraha",
        "Alya Safitri",
        "Reza Hidayat",
        "Putra Adiputra",
        "Putri Maharani",
        "Fikri Rahman",
        "Arif Wibowo",
        "Nadia Prameswari",
        "Gilang Pamungkas",
        "Nisa Amira",
        "Dinda Khairunnisa",
        "Bima Prasetyo",
        "Mega Wulandari",
        "Yudha Ramadhan",
        "Tasya Anggraini",
        "Lutfi Hartanto",
        "Amira Yuliani",
        "Kevin Saputra",
        "Dimas Kurnia",
        "Ilham Firmansyah",
        "Novi Herlina",
        "Riza Ramadhani",
        "Chika Permata",
        "Ahmad Fauzan",
        "Mira Oktaviani",
        "Hafiz Rizqullah",
        "Marcelino Aditya",
        "Ananta Wijaya",
        "Kezia Meilani",
        "Abel Prasetya",
        "Raina Cahyani",
        "Fadhil Ramdhan",
        "Jasmine Prameswari",
        "Reyhan Fathurrahman",
        "Aurel Safitri",
        "Rafi Ardian",
        "Rhea Anindya",
        "Darel Mahendra",
        "Sheila Kusuma",
        "Kayla Widiasari",
        "Gerry Mahesa",
        "Zahra Lutfiani",
        "Syakira Rahmadani",
        "Radit Yulianto",
        "Medina Lavanya",
        "Selena Kirana",
        "Sonia Febiola",
        "Olivia Dewantara",
        "Viola Maharani",
        "Aisha Rahmadina",
        "Alvin Suryaputra",
        "Saskia Larasati",
        "Rendra Ginanjar",
        "Nayra Qalbi",
        "Devan Satrio",
        "Flora Meilinda",
        "Elora Anjani",
        "Reno Wirawan",
        "Vega Nirmala",
        "Zidan Wibisono",
        "Tiara Rahmania",
        "Dhea Marlina",
        "Niko Anggoro",
        "Sena Pradipta",
        "Bella Alisya",
        "Zaki Ramli",
        "Harun Maheswara",
        "Rafa Septian",
        "Talitha Ayu",
        "Farel Tirta",
        "Rasya Nugroho",
        "Shania Dwi",
        "Darren Mahardi",
        "Livia Prameila",
        "Yosef Prasetyo",
        "Audrey Cahyaningrum",
        "Keanu Hartanto",
        "Clarissa Widjaja",
        "Felicia Paramita",
        "Viona Adeline",
        "Nedya Azzahra",
        "Gabriel Santoso",
        "Anindyo Baskoro",
        "Kayana Fitriani",
        "Yuna Shafira",
        "Zavier Hutagalung",
        "Maureen Sihombing",
        "Elang Sapto",
        "Nayla Azahra",
    ];

    const extraNameHints = [
        "anggara",
        "anggoro",
        "aryaseta",
        "bagaskara",
        "baskoro",
        "hardiansyah",
        "hidayah",
        "khairunnisa",
        "maheswara",
        "maheswari",
        "maharani",
        "maulidina",
        "pamungkas",
        "paramitha",
        "permatatama",
        "prasetya",
        "pratama",
        "priyandana",
        "putri",
        "qalbi",
        "rahmadani",
        "ramadhani",
        "saputri",
        "setyawan",
        "sitorus",
        "siregar",
        "hutagalung",
        "gultom",
        "simanjuntak",
        "sihombing",
        "wicaksana",
        "widiasari",
        "widjaja",
        "wirawan",
        "yulianto",
    ];

    const indoNameHints = new Set(
        [...fallbackFirst, ...fallbackLast, ...extraNameHints].map((n) =>
            String(n).toLowerCase()
        )
    );

    // ====== HELPERS ======
    const randomItem = (list) =>
        Array.isArray(list) && list.length
            ? list[Math.floor(Math.random() * list.length)]
            : null;

    const randomInt = (min, max) =>
        Math.floor(Math.random() * (max - min + 1)) + min;

    const formatName = (value = "") =>
        value
            .toLowerCase()
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
            .join(" ");

    function isIndonesianName(name) {
        if (!name) return false;
        const parts = String(name).toLowerCase().split(/\s+/).filter(Boolean);
        return parts.some((p) => indoNameHints.has(p));
    }

    function generateFallbackName() {
        const fromCurated = randomItem(curatedFallbackNames);
        if (fromCurated) return formatName(fromCurated);

        const first = randomItem(fallbackFirst) || "Pelanggan";
        const last = randomItem(fallbackLast) || "";
        return formatName(`${first} ${last}`);
    }

    // ====== RENDER NOTIFICATION ======
    function hideNotification(notif) {
        if (!notif || notif.classList.contains("hide")) return;
        notif.classList.add("hide");
        setTimeout(() => notif.remove(), 300);
    }

    function renderNotification(order) {
        const rawName =
            order?.customer_name || order?.name || generateFallbackName();

        const safeName = isIndonesianName(rawName)
            ? formatName(rawName)
            : generateFallbackName();

        const safeProduct = order?.product_name || order?.product || "Layanan";

        const metaText = `Pesanan baru dari <span class="activity-user">${safeName}</span>`;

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
                <div class="activity-feed-label">Pesanan Baru</div>
                <div class="activity-feed-title">${safeProduct}</div>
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
        if (closeBtn) {
            closeBtn.addEventListener("click", () => hideNotification(notif));
        }

        const lifeTime = randomInt(6000, 11000);
        setTimeout(() => hideNotification(notif), lifeTime);
    }

    // ====== LOGIKA INTERVAL NATURAL (PER ZONA WAKTU) ======
    const MODE_PRESETS = {
        burst: { min: 15000, max: 45000 }, // 15–45 detik
        normal: { min: 45000, max: 120000 }, // 45–120 detik
        quiet: { min: 120000, max: 600000 }, // 2–10 menit
    };

    const MODE_WEIGHTS = {
        lateNight: { quiet: 0.8, normal: 0.18, burst: 0.02 },
        earlyMorning: { quiet: 0.5, normal: 0.45, burst: 0.05 },
        workday: { quiet: 0.25, normal: 0.6, burst: 0.15 },
        primeTime: { quiet: 0.15, normal: 0.5, burst: 0.35 },
        evening: { quiet: 0.35, normal: 0.5, burst: 0.15 },
    };

    const TIME_FACTORS = {
        lateNight: 1.8, // 00–05: super slow
        earlyMorning: 1.3,
        workday: 1.0,
        primeTime: 0.8, // malam rame lebih cepat
        evening: 1.2,
    };

    let activeMode = "normal";
    let modeSwitchAt = 0;

    function getTimeBand(hour) {
        if (hour >= 0 && hour < 5) return "lateNight";
        if (hour < 9) return "earlyMorning";
        if (hour < 17) return "workday";
        if (hour < 22) return "primeTime";
        return "evening";
    }

    function pickModeForBand(band) {
        const weights = MODE_WEIGHTS[band] || MODE_WEIGHTS.workday;
        const total = Object.values(weights).reduce((sum, val) => sum + val, 0);
        const threshold = Math.random() * total;
        let cumulative = 0;

        for (const [mode, weight] of Object.entries(weights)) {
            cumulative += weight;
            if (threshold <= cumulative) {
                return mode;
            }
        }

        return "normal";
    }

    function ensureActiveMode(band) {
        const now = Date.now();
        if (now >= modeSwitchAt) {
            activeMode = pickModeForBand(band);
            // kunci mode 1–4 menit
            modeSwitchAt = now + randomInt(60000, 240000);
        }
        return activeMode;
    }

    function computeNextDelay() {
        const hour = new Date().getHours();
        const band = getTimeBand(hour);
        const mode = ensureActiveMode(band);
        const preset = MODE_PRESETS[mode] || MODE_PRESETS.normal;
        const factor = TIME_FACTORS[band] ?? 1;

        let base = randomInt(preset.min, preset.max);
        let delay = Math.round(base * factor);

        // Kadang-kadang (5% chance) ada "super gap" (2–4x lebih lama)
        if (Math.random() < 0.05) {
            delay *= randomInt(2, 4);
        }

        // Minimal 10 detik biar nggak spam
        return Math.max(10000, delay);
    }

    // ====== BATCH FETCH + QUEUE ======
    let notificationsStarted = false;
    let queue = [];
    let fetching = false;
    let lastFetchAt = 0;

    const BATCH_LIMIT = 7; // per request minta sedikit
    const MIN_QUEUE_BEFORE_FETCH = 4; // kalau stok < ini, coba fetch
    const FETCH_COOLDOWN_MS = 3 * 60 * 1000; // minimal 3 menit antar fetch

    function normalizeBatchItems(raw) {
        const out = [];
        if (!raw) return out;

        const list = Array.isArray(raw)
            ? raw
            : Array.isArray(raw.data)
            ? raw.data
            : [];

        list.forEach((item) => {
            if (!item || typeof item !== "object") return;

            if (item.customer_name || item.product_name) {
                out.push(item);
            } else if (item.name || item.product) {
                out.push({
                    customer_name: item.name,
                    product_name: item.product,
                    created_at: item.time,
                });
            }
        });

        return out;
    }

    function ensureBatchLoaded(force = false) {
        const now = Date.now();

        if (fetching) return;

        if (!force) {
            const recentlyFetched = now - lastFetchAt < FETCH_COOLDOWN_MS;
            if (queue.length >= MIN_QUEUE_BEFORE_FETCH && recentlyFetched) {
                return;
            }
        }

        fetching = true;

        fetch(`${BACKEND_PRIMARY_URL}?limit=${BATCH_LIMIT}`, {
            credentials: "same-origin",
        })
            .then((res) => {
                if (!res.ok) throw new Error("primary failed");
                return res.json();
            })
            .then((json) => {
                const items = normalizeBatchItems(json);
                if (items.length) queue = queue.concat(items);
            })
            .catch(() => {
                // fallback ke batch lama
                return fetch(`${BACKEND_FALLBACK_URL}?count=${BATCH_LIMIT}`, {
                    credentials: "same-origin",
                })
                    .then((res) => {
                        if (!res.ok) throw new Error("fallback failed");
                        return res.json();
                    })
                    .then((json) => {
                        const items = normalizeBatchItems(json);
                        if (items.length) queue = queue.concat(items);
                    })
                    .catch(() => {
                        // diam saja kalau gagal total
                    });
            })
            .finally(() => {
                fetching = false;
                lastFetchAt = Date.now();
            });
    }

    function scheduleNextFromQueue() {
        if (!queue.length) {
            // kalau kosong, coba fetch paksa, lalu tunggu agak lama
            ensureBatchLoaded(true);
            const retryDelay = randomInt(90000, 300000); // 1.5–5 menit
            setTimeout(scheduleNextFromQueue, retryDelay);
            return;
        }

        const item = queue.shift();
        renderNotification(item);

        if (queue.length < MIN_QUEUE_BEFORE_FETCH) {
            ensureBatchLoaded(false);
        }

        const delay = computeNextDelay();
        setTimeout(scheduleNextFromQueue, delay);
    }

    function startNotificationsOnce() {
        if (window.__activityFeedStarted) return;
        window.__activityFeedStarted = true;

        setTimeout(() => {
            fetchOneOrderAndShow();
        }, randomInt(3000, 8000));
    }
    startNotificationsOnce();
});
