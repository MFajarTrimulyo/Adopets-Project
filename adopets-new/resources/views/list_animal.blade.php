<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hewan</title>

    @vite('resources/css/app.css')

    <style>
        /* Scroll Horizontal */
        .scroll-x {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding: 20px 40px;
            scroll-behavior: smooth;
        }
        .scroll-x::-webkit-scrollbar {
            height: 7px;
        }
        .scroll-x::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 10px;
        }

        /* Card */
        .animal-card {
            flex: 0 0 230px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform .2s ease;
        }
        .animal-card:hover {
            transform: translateY(-4px);
        }
        .animal-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .animal-card-body {
            padding: 14px;
        }
        .btn-detail {
            margin-top: 10px;
            display: inline-block;
            padding: 7px 12px;
            background: #111;
            color: white;
            border-radius: 6px;
            font-size: 13px;
        }

       .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.4);
        backdrop-filter: blur(5px);
        display: none; /* default hidden */
        justify-content: center;
        align-items: center;
        z-index: 50;
    }
    .modal-backdrop.show {
        display: flex; /* muncul saat ditambahkan class .show */
    }
    .modal-card {
        width: 380px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        animation: zoom .2s ease-out;
    }
    @keyframes zoom {
        from { transform: scale(.7); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    <style>
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(3px);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-card {
        background: white;
        width: 90%;
        max-width: 450px;
        border-radius: 15px;
        overflow: hidden;

        /* Tambahan agar modal bisa discroll */
        max-height: 90vh;
        overflow-y: auto;
    }
</style>

    </style>
</head>

<body class="bg-gray-50">

<!-- ===================== NAVBAR ===================== -->
<nav class="w-full flex items-center justify-between px-10 py-4 bg-white shadow">
    <div class="flex items-center gap-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10">
        <span class="font-bold text-xl">AdoPets</span>
    </div>

    <ul class="hidden md:flex text-right gap-6 text-sm font-medium">
        <li><a href="{{ route('home') }}" class="hover:text-gray-600">Home</a></li>
        <li><a href="{{ route('about.us') }}" class="hover:text-gray-600">Tentang kami</a></li>
        <li><a href="#" class="bg-gray-800 hover:bg-gray-500 text-white rounded-full px-4 py-1">Daftar hewan</a></li>
        <li><a href="#" class="hover:text-gray-600">Pelaporan</a></li>
        <li><a href="#" class="hover:text-gray-600">Informasi</a></li>
    </ul>

    <div class="flex gap-3 items-center">
        @guest
            <a href="{{ route('login') }}" class="px-4 py-1 rounded-full border text-sm bg-white">
                Log in
            </a>
            <a href="{{ route('register') }}" class="px-4 py-1 rounded-full border text-sm bg-gray-800 text-white">
                Sign up
            </a>
        @endguest

        @auth
            <div class="relative">
                <button id="profileMenuBtn" class="flex items-center">
                    <span class="text-1xl text-gray-700 mr-2">Hi, {{ Auth::user()->username }}</span>

                    <img src="{{ Auth::user()->photo_profile
                            ? asset('storage/profile/' . Auth::user()->photo_profile)
                            : asset('images/default-user.png') }}"
                        class="w-10 h-10 rounded-full object-cover border cursor-pointer">
                </button>
            </div>
        @endauth
    </div>
</nav>

<!-- ===================== TITLE ===================== -->
<h2 class="text-center text-3xl font-bold mt-10">Temukan Sahabat Barumu</h2>
<p class="text-center text-gray-600">Jelajahi hewan-hewan yang siap diadopsi</p>

<!-- ===================== FILTER ===================== -->
<div class="w-full flex justify-center mt-6 px-4">
    <div class="bg-white shadow-md border rounded-xl p-4 w-full max-w-3xl">

        <div class="flex gap-3">
            <!-- Pilih Hewan -->
            <select id="hewanSelect"
                class="w-1/2 border rounded-lg px-4 py-2 focus:ring focus:ring-gray-300">
                <option value="">Pilih Hewan</option>
                <option value="kucing">Kucing</option>
                <option value="anjing">Anjing</option>
                <option value="burung">Burung</option>
                <option value="lainnya">Lainnya</option>
            </select>

            <!-- Pilih Ras -->
            <select id="rasSelect"
                class="w-1/2 border rounded-lg px-4 py-2 focus:ring focus:ring-gray-300">
                <option value="">Pilih Ras</option>
            </select>
        </div>

        <!-- Tombol OKE -->
        <div class="flex justify-end mt-3">
            <button id="btnFilter"
                class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-700">
                Oke
            </button>
        </div>
    </div>
</div>

<!-- ===================== KUCING ===================== -->
<h2 id="titleKucing" class="text-center text-2xl font-bold mt-12">KUCING</h2>
<p id="subKucing" class="text-center text-gray-600">Silahkan pilih buah hati anda</p>

<div id="containerKucing" class="scroll-x mt-4">
    @foreach($kucing as $item)
    <div class="animal-card"
        data-hewan="kucing"
        data-ras="{{ strtolower($item['ras']) }}"
        data-nama="{{ strtolower($item['nama']) }}">

        <img src="{{ $item['gambar'] }}" alt="kucing">
        <div class="animal-card-body">
            <strong>{{ $item['nama'] }}</strong><br>
            <span class="text-gray-600 text-sm">{{ $item['umur'] }}</span><br>
            <span class="text-gray-600 text-sm">{{ $item['jk'] }}</span><br>
            <span class="text-gray-600 text-sm">{{ $item['ras'] }}</span><br>

            <a class="btn-detail"
               href="#"
               data-nama="{{ $item['nama'] }}"
               data-umur="{{ $item['umur'] }}"
               data-jk="{{ $item['jk'] }}"
               data-ras="{{ $item['ras'] }}"
               data-gambar="{{ $item['gambar'] }}">
               Lihat Detail
            </a>
        </div>
    </div>
    @endforeach
</div>

<!-- ===================== ANJING ===================== -->
<h2 id="titleAnjing" class="text-center text-2xl font-bold mt-12">ANJING</h2>
<p id="subAnjing" class="text-center text-gray-600">Silahkan pilih buah hati anda</p>

<div id="containerAnjing" class="scroll-x mt-4">
    @foreach($anjing as $item)
    <div class="animal-card"
        data-hewan="anjing"
        data-ras="{{ strtolower($item['ras']) }}"
        data-nama="{{ strtolower($item['nama']) }}">

        <img src="{{ $item['gambar'] }}" alt="anjing">
        <div class="animal-card-body">
            <strong>{{ $item['nama'] }}</strong><br>
            <span class="text-gray-600 text-sm">{{ $item['umur'] }}</span><br>
            <span class="text-gray-600 text-sm">{{ $item['jk'] }}</span><br>
            <span class="text-gray-600 text-sm">{{ $item['ras'] }}</span><br>

            <a class="btn-detail"
               href="#"
               data-nama="{{ $item['nama'] }}"
               data-umur="{{ $item['umur'] }}"
               data-jk="{{ $item['jk'] }}"
               data-ras="{{ $item['ras'] }}"
               data-gambar="{{ $item['gambar'] }}">
               Lihat Detail
            </a>
        </div>
    </div>
    @endforeach
</div>

<!-- =============== MODAL DETAIL HEWAN =============== -->
<div id="modalDetail" class="modal-backdrop hidden">
    <div class="modal-card">
        <img id="modalGambar" src="" class="w-full h-60 object-cover">

        <div class="p-5">

            <!-- Detail Hewan -->
            <h2 id="modalNama" class="text-xl font-bold"></h2>
            <p class="text-gray-600 text-sm">Umur: <span id="modalUmur"></span></p>
            <p class="text-gray-600 text-sm">Jenis Kelamin: <span id="modalJk"></span></p>
            <p class="text-gray-600 text-sm">Ras: <span id="modalRas"></span></p>

            <!-- Syarat Adopsi -->
            <div class="mt-5 p-4 bg-gray-50 rounded-xl border">
                <h3 class="font-semibold mb-2 text-gray-800">Syarat Adopsi</h3>
                <ul class="text-gray-600 text-sm space-y-1 list-disc ml-5">
                    <li>Menunjukkan identitas diri (KTP/SIM/Kartu Pelajar)</li>
                    <li>Tidak memiliki alergi terhadap hewan</li>
                    <li>Bersedia memberikan perawatan dan kasih sayang penuh</li>
                    <li>Lingkungan rumah aman & layak untuk hewan</li>
                    <li>Bersedia dilakukan survey jika dibutuhkan</li>
                    <li>Menyetujui syarat & ketentuan adopsi dari shelter</li>
                </ul>
            </div>

            <!-- Tombol Adopsi Sekarang → dipindah ke bawah syarat -->
            <a id="modalAdopsiBtn"
               href="#"
               class="block text-center mt-4 bg-black text-white py-2 rounded-lg">
               Adopsi Sekarang
            </a>

            <!-- Tombol Tutup -->
            <button id="modalClose"
                class="mt-3 w-full py-2 border rounded-lg hover:bg-gray-100">
                Tutup
            </button>

        </div>
    </div>
</div>




<!-- ===================== SCRIPT FILTER ===================== -->
<script>
    const rasData = {
        kucing: ["Anggora","Persia","British Short Hair","Maine Coon"],
        anjing: ["Bulldog","Husky","Pomeranian","Shiba Inu"],
        burung: ["Lovebird","Kenari","Beo"],
        lainnya: ["Tidak ada data"]
    };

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

        titleKucing.style.display = adaKucing ? "block" : "none";
        subKucing.style.display   = adaKucing ? "block" : "none";
        containerKucing.style.display = adaKucing ? "flex" : "none";

        titleAnjing.style.display = adaAnjing ? "block" : "none";
        subAnjing.style.display   = adaAnjing ? "block" : "none";
        containerAnjing.style.display = adaAnjing ? "flex" : "none";
    }

    function tampilkanSemua() {
        cards.forEach(card => card.style.display = "block");

        titleKucing.style.display = "block";
        subKucing.style.display = "block";
        containerKucing.style.display = "flex";

        titleAnjing.style.display = "block";
        subAnjing.style.display = "block";
        containerAnjing.style.display = "flex";
    }
</script>

<!-- =============== SCRIPT MODAL (DIPERBAIKI) =============== -->
<script>
    const modal = document.getElementById("modalDetail");
    const modalClose = document.getElementById("modalClose");

    const modalNama = document.getElementById("modalNama");
    const modalUmur = document.getElementById("modalUmur");
    const modalJk = document.getElementById("modalJk");
    const modalRas = document.getElementById("modalRas");
    const modalGambar = document.getElementById("modalGambar");

    const modalAdopsiBtn = document.getElementById("modalAdopsiBtn");

    document.querySelectorAll(".btn-detail").forEach(btn => {
        btn.addEventListener("click", e => {
            e.preventDefault();

            modalNama.textContent = btn.dataset.nama;
            modalUmur.textContent = btn.dataset.umur;
            modalJk.textContent = btn.dataset.jk;
            modalRas.textContent = btn.dataset.ras;
            modalGambar.src = btn.dataset.gambar;

            modalAdopsiBtn.href = "/adopsi/" + encodeURIComponent(btn.dataset.nama);

            modal.classList.add("show"); // FIX
        });
    });

    modalClose.addEventListener("click", () => {
        modal.classList.remove("show"); // FIX
    });

    modal.addEventListener("click", e => {
        if (e.target === modal) modal.classList.remove("show"); // FIX
    });
</script>

</body>
</html>
