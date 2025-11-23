document.addEventListener("DOMContentLoaded", () => {
    const login = document.getElementById('loginBtn');
    const signup = document.getElementById('signupBtn');
    const lihatHewan = document.getElementById('lihatBtn');
    const pelajari = document.getElementById('pelajariBtn');
    const btn = document.getElementById('profileMenuBtn');
    const menu = document.getElementById('profileMenu');


    // === Login dan Signup Logic ===
    if (login && signup) {
        login.addEventListener('mouseenter', () => {
            login.classList.add('bg-gray-800', 'text-white');
            login.classList.remove('bg-white', 'text-gray-800');
            signup.classList.add('bg-white', 'text-gray-800');
            signup.classList.remove('bg-gray-800', 'text-white');
        });

        login.addEventListener('mouseleave', () => {
            login.classList.add('bg-white', 'text-gray-800');
            login.classList.remove('bg-gray-800', 'text-white');
            signup.classList.add('bg-gray-800', 'text-white');
            signup.classList.remove('bg-white', 'text-gray-800');
        });
    }

    // === Lihat Hewan dan Pelajari Lebih Lanjut Logic ===
    if (lihatHewan && pelajari) {
        lihatHewan.addEventListener('mouseenter', () => {
            lihatHewan.classList.add('bg-gray-800', 'text-white');
            lihatHewan.classList.remove('bg-white', 'text-gray-800');

            pelajari.classList.add('bg-white', 'text-gray-800');
            pelajari.classList.remove('bg-gray-800', 'text-white');
        });

        pelajari.addEventListener('mouseenter', () => {
            pelajari.classList.add('bg-gray-800', 'text-white');
            pelajari.classList.remove('bg-white', 'text-gray-800');

            lihatHewan.classList.add('bg-white', 'text-gray-800');
            lihatHewan.classList.remove('bg-gray-800', 'text-white');
        });
    }

    if (btn && menu) {
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    }

    // ===================== FILTER DAFTAR HEWAN =====================
    const hewanSelect = document.getElementById("hewanSelect");
    const rasSelect   = document.getElementById("rasSelect");
    const btnFilter   = document.getElementById("btnFilter");
    const cards       = document.querySelectorAll(".animal-card");

    const titleKucing = document.getElementById("titleKucing");
    const subKucing   = document.getElementById("subKucing");
    const containerKucing = document.getElementById("containerKucing");

    const titleAnjing = document.getElementById("titleAnjing");
    const subAnjing   = document.getElementById("subAnjing");
    const containerAnjing = document.getElementById("containerAnjing");

    // Hanya jalan kalau elemen-elemen ini ada (berarti di halaman daftar hewan)
    if (hewanSelect && rasSelect && btnFilter && cards.length > 0) {

        const rasData = {
            kucing: ["Anggora","Persia","British Short Hair","Maine Coon"],
            anjing: ["Bulldog","Husky","Pomeranian","Shiba Inu"],
            burung: ["Lovebird","Kenari","Beo"],
            lainnya: ["Tidak ada data"]
        };

        hewanSelect.addEventListener("change", function() {
            const hewan = this.value;
            rasSelect.innerHTML = "<option value=''>Pilih Ras</option>";

            if (rasData[hewan]) {
                rasData[hewan].forEach(r => {
                    rasSelect.innerHTML += `<option value="${r.toLowerCase()}">${r}</option>`;
                });
            }
        });

        btnFilter.addEventListener("click", filterCards);

        function filterCards() {
            const hewan = hewanSelect.value.toLowerCase();
            const ras   = rasSelect.value.toLowerCase();

            let adaKucing = false;
            let adaAnjing = false;

            cards.forEach(card => {
                const h = card.dataset.hewan;
                const r = card.dataset.ras;

                const cocokHewan = !hewan || hewan === h;
                const cocokRas   = !ras || ras === r;

                const tampil = cocokHewan && cocokRas;

                card.style.display = tampil ? "block" : "none";

                if (tampil && h === "kucing") adaKucing = true;
                if (tampil && h === "anjing") adaAnjing = true;
            });

            if (!hewan && !ras) {
                tampilkanSemua();
                return;
            }

            if (titleKucing)  titleKucing.style.display = adaKucing ? "block" : "none";
            if (subKucing)    subKucing.style.display   = adaKucing ? "block" : "none";
            if (containerKucing) containerKucing.style.display = adaKucing ? "flex" : "none";

            if (titleAnjing)  titleAnjing.style.display = adaAnjing ? "block" : "none";
            if (subAnjing)    subAnjing.style.display   = adaAnjing ? "block" : "none";
            if (containerAnjing) containerAnjing.style.display = adaAnjing ? "flex" : "none";
        }

        function tampilkanSemua() {
            cards.forEach(card => card.style.display = "block");

            if (titleKucing)  titleKucing.style.display = "block";
            if (subKucing)    subKucing.style.display = "block";
            if (containerKucing) containerKucing.style.display = "flex";

            if (titleAnjing)  titleAnjing.style.display = "block";
            if (subAnjing)    subAnjing.style.display = "block";
            if (containerAnjing) containerAnjing.style.display = "flex";
        }
    }

    // ===================== MODAL DETAIL HEWAN =====================
    const modal = document.getElementById("modalDetail");
    const modalClose = document.getElementById("modalClose");
    const modalNama = document.getElementById("modalNama");
    const modalUmur = document.getElementById("modalUmur");
    const modalJk = document.getElementById("modalJk");
    const modalRas = document.getElementById("modalRas");
    const modalGambar = document.getElementById("modalGambar");
    const modalAdopsiBtn = document.getElementById("modalAdopsiBtn");

    if (modal && modalClose && modalNama && modalUmur && modalJk && modalRas && modalGambar && modalAdopsiBtn) {
        document.querySelectorAll(".btn-detail").forEach(btn => {
            btn.addEventListener("click", e => {
                e.preventDefault();

                modalNama.textContent = btn.dataset.nama;
                modalUmur.textContent = btn.dataset.umur;
                modalJk.textContent = btn.dataset.jk;
                modalRas.textContent = btn.dataset.ras;
                modalGambar.src = btn.dataset.gambar;

                modalAdopsiBtn.href = "/adopsi/" + encodeURIComponent(btn.dataset.nama);

                modal.classList.add("show");
            });
        });

        modalClose.addEventListener("click", () => {
            modal.classList.remove("show");
        });

        modal.addEventListener("click", e => {
            if (e.target === modal) modal.classList.remove("show");
        });
    }
});
