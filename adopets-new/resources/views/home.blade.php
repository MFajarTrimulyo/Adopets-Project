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
            <li><a href="{{ route('home') }}" class="bg-gray-800 hover:bg-gray-500 text-white rounded-full px-4 py-1">Home</a></li>
            <li><a href="{{ route('about.us') }}" class="hover:text-gray-600">Tentang kami</a></li>
            <li><a href="{{ route('daftar.hewan') }}" class="hover:text-gray-600">Daftar hewan</a></li>
            <li><a href="#" class="hover:text-gray-600">Pelaporan</a></li>
            <li><a href="#" class="hover:text-gray-600">Daftar hewan</a></li>
            <li><a href="{{ route('pelaporan') }}" class="hover:text-gray-600">Pelaporan</a></li>
            <li><a href="#" class="hover:text-gray-600">Informasi</a></li>
        </ul>
        <div class="flex gap-3 items-center">
            @guest
                {{-- TAMPILAN UNTUK GUEST (belum login) --}}
                <a href="{{ route('login') }}"
                id="loginBtn"
                class="px-4 py-1 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">
                    Log in
                </a>
                <a href="{{ route('register') }}"
                id="signupBtn"
                class="px-4 py-1 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">
                    Sign up
                </a>
            @endguest

            @auth
                <div class="relative">
                    <!-- FOTO PROFIL -->
                    <button id="profileMenuBtn" class="flex items-center">
                        <span class="text-1xl text-gray-700 mr-2">Hi, {{ Auth::user()->username }}</span>

                        <img src="{{ Auth::user()->photo_profile
                                ? asset('storage/profile/' . Auth::user()->photo_profile)
                                : asset('images/default-user.png') }}"
                            class="w-10 h-10 rounded-full object-cover border cursor-pointer">
                    </button>

                    <!-- DROPDOWN -->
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

    <!-- SECTION UTAMA -->
        <div class="flex flex-col md:flex-row w-full px-16 h-screen items-center justify-between overflow-hidden">
            <!-- Text -->
            <div class="mb-10 md:mb-0 -translate-y-10">
                <p class="text-4xl text-gray-600">Welcome To</p>
                <h1 class="font-bold leading-none text-[8rem] text-gray-600 ml-3">AdoPets</h1>

                <p class="text-gray-600  mt-6">Temukan sahabat baru dan bantu hewan terlantar mendapatkan rumah <br> yang layak.Bersama AdoPets, setiap hewan memiliki kesempatan untuk <br> diselamatkan dan dicintai.</p>

                <div class="flex gap-4 mt-8 ml-28 group">
                    <!-- Tombol Kiri -->
                    <a href="#"
                    id="lihatBtn"
                    class="px-6 py-2 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">
                        Lihat Hewan
                    </a>

                    <!-- Tombol Kanan -->
                    <a href="{{ route('about.us') }}"
                    id="pelajariBtn"
                    class="px-6 py-2 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>

            <!-- Shape + Cat -->
            <section class="w-full overflow-hidden -translate-y-4 flex justify-end pl-10">
                <div class="relative flex justify-center items-center w-full max-w-[550px] aspect-[658/685] mr-[10px] scale-[1]">
                    <svg viewBox="0 0 658 685" class="absolute w-full h-full z-10 pointer-events-none">
                        <path d="M68.1846 492.779C-52.5763 481.132 -1.53033 393.135 132.155 131.732C265.841 -129.672 450.703 78.6746 450.703 78.6746C450.703 78.6746 466.369 208.729 611.935 289.609C757.501 370.489 515.979 578.188 466.369 601.481C416.759 624.774 313.623 661.656 230.722 652.597C147.822 643.539 188.946 504.425 68.1846 492.779Z"
                            fill="#ADADAD"/>
                    </svg>

                    <img src="{{ asset('images/cathome.png') }}"
                        alt="Cat"
                        class="relative w-[90%] h-[90%] object-contain z-20 pointer-events-none">
                </div>
            </section>
        </div>

</body>
</html>
