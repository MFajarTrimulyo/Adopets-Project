<!DOCTYPE html>
<html lang="en" class="overflow-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - AdoPets</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/user.js'])
</head>

<body class="bg-white text-gray-800 overflow-hidden">

    <!-- NAVBAR -->
    <nav class="w-full flex items-center justify-between px-10 py-4">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10">
            <span class="font-bold text-xl">AdoPets</span>
        </div>

        <ul class="hidden md:flex text-right gap-6 text-sm font-medium">
            <li><a href="{{ route('home') }}" class="hover:text-gray-600">Home</a></li>
            <li><a href="{{ route('about.us') }}" class="hover:text-gray-600">Tentang kami</a></li>
            <li><a href="#" class="hover:text-gray-600">Daftar hewan</a></li>
            <li><a href="{{ route('pelaporan') }}" class="hover:bg-gray-300 bg-gray-800 hover:bg-gray-500 text-white rounded-full px-4 py-1">Pelaporan</a></li>
            <li><a href="#" class="hover:text-gray-600">Informasi</a></li>
        </ul>

        <div class="flex gap-3 items-center">
            @guest
                <a href="{{ route('login') }}" id="loginBtn"
                    class="px-4 py-1 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">
                    Log in
                </a>

                <a href="{{ route('register') }}" id="signupBtn"
                    class="px-4 py-1 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">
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

                    <div id="profileMenu"
                        class="hidden absolute right-0 top-full mt-2 w-60 bg-white border border-gray-200 shadow-lg rounded-xl py-3 z-50">
                        <div class="px-4 pb-3 border-b">
                            <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm hover:bg-gray-100">
                            Edit Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <!-- SECTION UTAMA (Desain seperti gambar pelaporan) -->
    <div class="w-full flex flex-col md:flex-row items-center justify-center px-10 py-10 gap-10">

        <!-- Gambar Hewan -->
        <div class="flex-1 flex justify-center">
            <img src="{{ asset('images/cathome.png') }}"
                 alt="Kucing"
                 class="w-[350px] md:w-[420px] object-contain drop-shadow-lg">
        </div>

        <!-- Box Form / Konten -->
        <div class="flex-1 w-full bg-white border shadow-xl p-8 rounded-3xl">

            <!-- Title -->
            <div class="text-center mb-6">
                <h1 class="text-3xl md:text-4xl font-bold">Laporkan Hewan Terlantar</h1>
                <p class="text-gray-500 mt-2">
                    Bantu kami menyelamatkan hewan yang membutuhkan rumah dan perawatan
                </p>
            </div>

            <!-- FORM -->
            <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Baris 1 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold">Jenis Hewan</label>
                        <input type="text" class="w-full p-2 border rounded-xl" placeholder="Kucing / Anjing">
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Foto Hewan</label>
                        <input type="file" class="w-full p-2 border rounded-xl bg-gray-50">
                    </div>
                </div>

                <!-- Baris 2 -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold">Warna / Ciri-ciri</label>
                        <input type="text" class="w-full p-2 border rounded-xl" placeholder="Putih, belang, dll">
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Jenis Hewan</label>
                        <input type="text" class="w-full p-2 border rounded-xl" placeholder="Kucing kampung / Persia">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="text-sm font-semibold">Deskripsi Hewan</label>
                    <textarea class="w-full p-3 border rounded-xl" rows="3"
                              placeholder="Hewan tampak sakit / luka / ketakutan"></textarea>
                </div>

                <!-- Map -->
                <div>
                    <label class="text-sm font-semibold">Lokasi Penemuan</label>
                    <div class="w-full h-56 border rounded-xl overflow-hidden">
                        <iframe src="https://maps.google.com/maps?q=Universitas%20Negeri%20Malang&z=15&output=embed"
                                class="w-full h-full"></iframe>
                    </div>
                </div>

                <!-- Button -->
                <button class="w-full py-3 rounded-full bg-gray-800 text-white font-semibold hover:bg-black transition">
                    Kirim Laporan
                </button>
            </form>

        </div>
    </div>

</body>
</html>
