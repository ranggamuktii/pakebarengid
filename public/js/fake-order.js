document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("fake-order-container");
    if (!container) return;

    // Nama dari backend — jangan panggil pihak ketiga langsung di frontend
    const BACKEND_NAMES_URL = "/api/fake-orders/names";
    const BACKEND_NEXT_URL = "/api/fake-orders/next";
    const BACKEND_STREAM_URL = "/api/fake-orders/stream";
    const LOCAL_DATASET_URL = "/data/indonesian-names.json";

    // Product / phrases moved to backend to avoid exposing internal logic

    let namesPool = [];
    let namesPoolBackup = [];
    let namesReady = false;
    let notificationsStarted = false;
    let activeMode = "normal";
    let modeSwitchAt = 0;
    // Long-poll/backoff controls to avoid tight polling loop and high CPU/network
    let longPollBackoff = 3000; // ms
    const longPollMaxBackoff = 30000; // ms
    let previewInitialized = false;

    const randomItem = (list) => list[Math.floor(Math.random() * list.length)];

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

    // Fisher-Yates shuffle
    function shuffle(array) {
        const arr = array.slice();
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
    }

    // Ambil nama berikutnya dari pool
    function getNextName() {
        if (!namesPool.length && namesPoolBackup.length) {
            namesPool = shuffle(namesPoolBackup);
        }
        return namesPool.pop();
    }

    // fallback kalau fetch JSON gagal (kombinasi sederhana)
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
        [...fallbackFirst, ...fallbackLast, ...extraNameHints].map((name) =>
            name.toLowerCase()
        )
    );

    function generateFallbackName() {
        return formatName(randomItem(curatedFallbackNames));
    }

    function setNamesPool(list) {
        if (!Array.isArray(list) || !list.length) {
            return false;
        }

        namesPool = shuffle(list);
        namesPoolBackup = namesPool.slice();
        namesReady = true;
        return true;
    }
    // Minimal local message builder (used only as a fallback when backend isn't reachable)
    function buildMessage(fullName, product) {
        const variants = [
            `<span class="fake-order-user">${fullName}</span> baru pesan!`,
            `<span class="fake-order-user">${fullName}</span> sudah checkout!`,
            `Pembayaran <span class="fake-order-user">${fullName}</span> sukses!`,
            `Akses <span class="fake-order-user">${fullName}</span> lagi diproses!`,
        ];
        return randomItem(variants);
    }

    function hideNotification(notif) {
        if (!notif || notif.classList.contains("hide")) return;
        notif.classList.add("hide");
        setTimeout(() => notif.remove(), 300);
    }

    // createNotification kept for polling fallback; prefer SSE below
    function createNotification() {
        fetch(BACKEND_NEXT_URL, { credentials: "same-origin" })
            .then((res) => {
                if (!res.ok)
                    throw new Error("Gagal ambil fake-order dari backend");
                return res.json();
            })
            .then((payload) => {
                const name =
                    payload?.name ||
                    formatName(getNextName() || generateFallbackName());
                const product = payload?.product || "Layanan";
                const metaText = payload?.meta || buildMessage(name, product);
                renderNotification({ name, product, metaText });
            })
            .catch(() => {
                if (!namesReady) return;
                const fullName = formatName(
                    getNextName() || generateFallbackName()
                );
                const product = "Layanan";
                const metaText = buildMessage(fullName, product);
                renderNotification({ name: fullName, product, metaText });
            });
    }

    // Start SSE connection; fallback to polling if EventSource unsupported or errors
    function startSSE() {
        if (!window.EventSource) {
            // fallback to polling
            longPollLoop();
            return;
        }

        const es = new EventSource(BACKEND_STREAM_URL, {
            withCredentials: true,
        });

        es.onmessage = function (e) {
            try {
                const payload = JSON.parse(e.data);
                renderNotification({
                    name: payload.name,
                    product: payload.product,
                    metaText: payload.meta,
                });
            } catch (err) {
                // ignore malformed
            }
        };

        es.onerror = function () {
            // On error, close and fallback to polling after short delay
            try {
                es.close();
            } catch (e) {}
            setTimeout(() => longPollLoop(), 3000);
        };
    }

    // Try Laravel Echo (broadcast) first; if window.Echo exists it will receive server broadcasts
    function startBroadcastListener() {
        if (window.Echo && typeof window.Echo.channel === "function") {
            try {
                window.Echo.channel("fake-orders").listen(
                    "FakeOrderCreated",
                    (e) => {
                        const payload = e.payload || e;
                        renderNotification({
                            name: payload.name,
                            product: payload.product,
                            metaText: payload.meta,
                        });
                    }
                );
                return true;
            } catch (err) {
                return false;
            }
        }
        return false;
    }

    // Long-poll loop: call longpoll endpoint repeatedly for environments without SSE
    function longPollLoop() {
        // Pause polling when page is not visible to avoid background load
        if (document.hidden) {
            setTimeout(() => longPollLoop(), 5000);
            return;
        }

        fetch("/api/fake-orders/longpoll", { credentials: "same-origin" })
            .then((res) => {
                if (!res.ok) return Promise.reject();
                return res.json();
            })
            .then((payload) => {
                if (payload && (payload.name || payload.product)) {
                    renderNotification({
                        name: payload.name,
                        product: payload.product,
                        metaText: payload.meta || payload.product,
                    });
                }
            })
            .catch(() => {
                // Optional: add a small delay on error to avoid tight loop
                setTimeout(() => longPollLoop(), 2000);
                return;
            })
            .finally(() => {
                // Only continue polling if not errored
                if (!document.hidden) {
                    setTimeout(() => longPollLoop(), 0);
                }
            });
    }

    // Add small preview UI for `/api/activity-feed/new-order` showing minimal JSON
    function createActivityFeedPreview(autoLoad = false) {
        if (previewInitialized) return;
        previewInitialized = true;

        const previewWrap = document.createElement("div");
        previewWrap.className = "fake-order-preview";
        previewWrap.style.cssText =
            "margin-bottom:12px;padding:10px;border-radius:8px;background:#fff;border:1px solid #e6e6e6;font-family:monospace;";

        const title = document.createElement("div");
        title.textContent = "Preview /api/activity-feed/new-order";
        title.style.cssText = "font-weight:600;margin-bottom:8px;color:#111;";

        const btn = document.createElement("button");
        btn.type = "button";
        btn.textContent = "Muat preview";
        btn.style.cssText =
            "margin-right:8px;padding:6px 10px;border-radius:6px;background:#298c47;color:#fff;border:none;cursor:pointer;";

        const smallNote = document.createElement("span");
        smallNote.style.cssText = "color:#666;font-size:12px;margin-left:8px;";
        smallNote.textContent = "(menampilkan beberapa field minimal)";

        const out = document.createElement("pre");
        out.style.cssText =
            "white-space:pre-wrap;word-break:break-word;margin-top:8px;background:#fafafa;padding:8px;border-radius:6px;border:1px solid #f0f0f0;max-height:200px;overflow:auto;";
        out.textContent = "Belum dimuat";

        btn.addEventListener("click", () => {
            out.textContent = "Memuat...";
            fetch("/api/activity-feed/new-order", {
                credentials: "same-origin",
            })
                .then((res) => {
                    if (!res.ok) throw new Error("Failed");
                    return res.json();
                })
                .then((json) => {
                    // pick a minimal set of keys if present
                    const minimal = {};
                    const prefer = [
                        "name",
                        "user",
                        "product",
                        "meta",
                        "created_at",
                        "createdAt",
                        "time",
                    ];
                    prefer.forEach((k) => {
                        if (json[k] !== undefined) minimal[k] = json[k];
                    });
                    // fallback if response is array or has nested payload
                    if (!Object.keys(minimal).length) {
                        if (Array.isArray(json) && json.length) {
                            const item = json[0];
                            prefer.forEach((k) => {
                                if (item && item[k] !== undefined)
                                    minimal[k] = item[k];
                            });
                        } else if (
                            json.payload &&
                            typeof json.payload === "object"
                        ) {
                            prefer.forEach((k) => {
                                if (json.payload[k] !== undefined)
                                    minimal[k] = json.payload[k];
                            });
                        }
                    }
                    out.textContent = JSON.stringify(
                        minimal && Object.keys(minimal).length ? minimal : json,
                        null,
                        2
                    );
                })
                .catch((err) => {
                    out.textContent = "Gagal memuat preview.";
                    // console.warn("Preview activity-feed error:", err);
                });
        });

        previewWrap.appendChild(title);
        previewWrap.appendChild(btn);
        previewWrap.appendChild(smallNote);
        previewWrap.appendChild(out);

        // insert preview at top of container
        if (container.firstChild)
            container.insertBefore(previewWrap, container.firstChild);
        else container.appendChild(previewWrap);

        // Auto-load preview once after slight delay if requested (non-blocking)
        if (autoLoad) {
            setTimeout(() => {
                try {
                    btn.click();
                } catch (e) {}
            }, 600);
        }
    }

    function renderNotification({ name, product, metaText }) {
        const notif = document.createElement("div");
        notif.className = "fake-order";

        notif.innerHTML = `
            <button class="fake-order-close" type="button" aria-label="Tutup">&times;</button>

            <div class="fake-order-avatar">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 3H17C18.105 3 19 3.895 19 5V21L16 19.5L13 21L10 19.5L7 21L5 19.5V5C5 3.895 5.895 3 7 3Z" fill="#ffffff" />
                    <path d="M9 7H15" stroke="#298c47" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M9 11H15" stroke="#298c47" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M9 15H13" stroke="#298c47" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </div>

            <div class="fake-order-content">
                <div class="fake-order-label">Pesanan Baru</div>
                <div class="fake-order-title">${product}</div>
                <div class="fake-order-meta">${metaText}</div>
            </div>
        `;

        if (container.children.length >= 3) {
            const oldest = container.lastElementChild;
            if (oldest) oldest.remove();
        }

        container.appendChild(notif);

        requestAnimationFrame(() => notif.classList.add("show"));

        const closeBtn = notif.querySelector(".fake-order-close");
        closeBtn.addEventListener("click", () => hideNotification(notif));

        const lifeTime = randomInt(6000, 11000);
        setTimeout(() => hideNotification(notif), lifeTime);
    }

    function scheduleNext() {
        const delay = computeNextDelay();
        setTimeout(() => {
            createNotification();
            scheduleNext();
        }, delay);
    }

    function startNotificationsOnce() {
        if (!namesReady || notificationsStarted) return;
        notificationsStarted = true;

        setTimeout(() => {
            createNotification();
            scheduleNext();
        }, randomInt(3000, 7000));
    }

    function loadLocalNames() {
        fetch(LOCAL_DATASET_URL)
            .then((res) => {
                if (!res.ok) throw new Error("Gagal mengambil dataset lokal");
                return res.json();
            })
            .then((data) => {
                const prepared = Array.isArray(data)
                    ? enforceIndonesianNames(data)
                    : [];

                if (!setNamesPool(prepared)) {
                    throw new Error("Dataset kosong");
                }

                startNotificationsOnce();
            })
            .catch((err) => {
                console.error("Gagal load dataset lokal, pakai fallback:", err);
                namesReady = true;
                namesPool = [];
                namesPoolBackup = [];
                startNotificationsOnce();
            });
    }

    // Muat nama dari backend (lebih aman daripada panggil layanan publik langsung)
    function loadNamesFromBackend() {
        fetch(BACKEND_NAMES_URL, { credentials: "same-origin" })
            .then((res) => {
                if (!res.ok)
                    throw new Error("Gagal mengambil nama dari backend");
                return res.json();
            })
            .then((data) => {
                // Backend harus mengembalikan array string nama
                const prepared = Array.isArray(data)
                    ? enforceIndonesianNames(data)
                    : [];

                if (!setNamesPool(prepared)) {
                    throw new Error("Nama dari backend kosong");
                }

                startNotificationsOnce();
            })
            .catch((err) => {
                // console.warn(
                //     "Gagal load nama dari backend, fallback ke dataset lokal:",
                //     err
                // );
                loadLocalNames();
            });
    }

    const MODE_PRESETS = {
        burst: { min: 4000, max: 12000 },
        normal: { min: 9000, max: 26000 },
        quiet: { min: 32000, max: 90000 },
    };

    const MODE_WEIGHTS = {
        lateNight: { quiet: 0.65, normal: 0.3, burst: 0.05 },
        earlyMorning: { quiet: 0.4, normal: 0.5, burst: 0.1 },
        workday: { quiet: 0.25, normal: 0.55, burst: 0.2 },
        primeTime: { quiet: 0.15, normal: 0.45, burst: 0.4 },
        evening: { quiet: 0.35, normal: 0.5, burst: 0.15 },
    };

    const TIME_FACTORS = {
        lateNight: 1.6,
        earlyMorning: 1.2,
        workday: 1.0,
        primeTime: 0.85,
        evening: 1.1,
    };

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
            modeSwitchAt = now + randomInt(60000, 210000); // lock mode 1-3.5 minutes
        }
        return activeMode;
    }

    function computeNextDelay() {
        const hour = new Date().getHours();
        const band = getTimeBand(hour);
        const mode = ensureActiveMode(band);
        const preset = MODE_PRESETS[mode] || MODE_PRESETS.normal;
        const factor = TIME_FACTORS[band] ?? 1;
        const base = randomInt(preset.min, preset.max);
        const jitter = (Math.random() - 0.5) * 2000; // +/- 1s jitter

        return Math.max(3500, Math.round(base * factor + jitter));
    }

    function isIndonesianName(name) {
        if (!name) return false;
        const parts = name.toLowerCase().split(/\s+/).filter(Boolean);
        return parts.some((part) => indoNameHints.has(part));
    }

    function enforceIndonesianNames(candidates = []) {
        const filtered = [];

        candidates.forEach((raw) => {
            const normalized = formatName(raw);
            if (!normalized) return;
            if (isIndonesianName(normalized)) {
                filtered.push(normalized);
            }
        });

        if (filtered.length < 30) {
            while (filtered.length < 60) {
                filtered.push(generateFallbackName());
            }
        }

        return filtered;
    }

    // Mulai dengan memanggil backend; backend menentukan sumber data dan logika.
    loadNamesFromBackend();

    // Buat preview otomatis dimuat sekali agar endpoint `/api/activity-feed/new-order`
    // terlihat friendly ketika dibuka langsung atau saat halaman dimuat.
    try {
        createActivityFeedPreview(true);
    } catch (e) {}
});
