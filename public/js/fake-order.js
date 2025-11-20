document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("fake-order-container");
    if (!container) return;

    const products = [
        "Netflix Premium",
        "Spotify Premium",
        "Disney+ Hotstar",
        "YouTube Premium",
        "Prime Video",
        "Apple Music",
    ];

    let namesPool = [];
    let namesReady = false;

    const randomItem = (list) => list[Math.floor(Math.random() * list.length)];

    const randomInt = (min, max) =>
        Math.floor(Math.random() * (max - min + 1)) + min;

    const getInitials = (fullName) => {
        if (!fullName) return "?";
        const parts = fullName.trim().split(/\s+/);
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[1][0]).toUpperCase();
    };

    const getRandomImage = () => {
        const id = Math.floor(Math.random() * 70) + 1;
        return `https://i.pravatar.cc/150?img=${id}`;
    };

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
        if (namesPool.length === 0) {
            // kalau benar-benar habis, reshuffle supaya tetap jalan
            namesPool = shuffle(namesPool_backup);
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
    ];

    function generateFallbackName() {
        return `${randomItem(fallbackFirst)} ${randomItem(fallbackLast)}`;
    }

    let namesPool_backup = []; // backup untuk reshuffle

    function buildMessage(fullName) {
        const variants = [
            `<span class="fake-order-user">${fullName}</span> baru saja pesan!`,
            `<span class="fake-order-user">${fullName}</span> berhasil checkout!`,
            `Pembayaran dari <span class="fake-order-user">${fullName}</span> berhasil!`,
            `Akses untuk <span class="fake-order-user">${fullName}</span> sedang diproses!`,
        ];
        return randomItem(variants);
    }

    function hideNotification(notif) {
        if (!notif || notif.classList.contains("hide")) return;
        notif.classList.add("hide");
        setTimeout(() => notif.remove(), 300);
    }

    function createNotification() {
        if (!namesReady) return; // belum ada nama, jangan bikin notif dulu

        const fullName = getNextName() || generateFallbackName();
        const product = randomItem(products);
        const initials = getInitials(fullName);
        const metaText = buildMessage(fullName);
        const randomImage = getRandomImage();

        const notif = document.createElement("div");
        notif.className = "fake-order";

        notif.innerHTML = `
            <button class="fake-order-close" type="button" aria-label="Tutup">&times;</button>

            <div class="fake-order-avatar">
                <img src="${randomImage}"
                     alt="avatar"
                     style="width:100%;height:100%;object-fit:cover;border-radius:999px;"
                     onerror="this.style.display='none'; this.parentElement.textContent='${initials}';">
            </div>

            <div class="fake-order-content">
                <div class="fake-order-label">
                    <svg width="14px" height="14px" viewBox="0 0 24 24" fill="#298c47" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.78 2H8.22C4.44 2 3.5 3.01 3.5 7.04V18.3C3.5 20.96 4.96 21.59 6.73 19.69L6.74 19.68C7.56 18.81 8.81 18.88 9.52 19.83L10.53 21.18C11.34 22.25 12.65 22.25 13.46 21.18L14.47 19.83C15.19 18.87 16.44 18.8 17.26 19.68C19.04 21.58 20.49 20.95 20.49 18.29V7.04C20.5 3.01 19.56 2 15.78 2ZM14.75 10.75H9.25C8.84 10.75 8.5 10.41 8.5 10C8.5 9.59 8.84 9.25 9.25 9.25H14.75C15.16 9.25 15.5 9.59 15.5 10C15.5 10.41 15.16 10.75 14.75 10.75Z"></path>
                    </svg>
                    Pesanan baru
                </div>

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
        const delay = randomInt(9000, 23000);
        setTimeout(() => {
            createNotification();
            scheduleNext();
        }, delay);
    }

    // 🚀 Load dataset nama dulu
    fetch("/data/indonesian-names.json")
        .then((res) => res.json())
        .then((data) => {
            // data = array of full names
            namesPool = shuffle(data);
            namesPool_backup = namesPool.slice();
            namesReady = true;

            // mulai sistem notif setelah nama siap
            setTimeout(() => {
                createNotification();
                scheduleNext();
            }, randomInt(3000, 7000));
        })
        .catch((err) => {
            console.error("Gagal load dataset nama, pakai fallback:", err);
            // kalau fetch gagal, tetap jalan tapi pakai generator fallback
            namesReady = true;
            namesPool = [];
            namesPool_backup = [];
            setTimeout(() => {
                createNotification();
                scheduleNext();
            }, randomInt(3000, 7000));
        });
});
