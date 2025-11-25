<!DOCTYPE html>
<html lang="en" class="overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AdoPets')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-800 min-h-screen flex flex-col font-sans"
    data-success-message="{{ session('success') }}"
    data-error-message="{{ session('error') }}">
    
    <!-- NAVBAR -->
    <nav class="w-full flex items-center justify-between px-10 py-4 shadow-sm">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10">
            <span class="font-bold text-xl">AdoPets</span>
        </div>

        <ul class="hidden md:flex text-right gap-6 text-sm font-medium">
            <li>
                <a href="{{ route('home') }}"
                   class="rounded-full px-4 py-1
                          {{ request()->routeIs('home') 
                                ? 'bg-gray-800 text-white hover:bg-gray-500' 
                                : 'hover:text-gray-600' }}">
                    Home
                </a>
            </li>

            <li>
                <a href="{{ route('about.us') }}"
                   class="rounded-full px-4 py-1
                          {{ request()->routeIs('about.us') 
                                ? 'bg-gray-800 text-white hover:bg-gray-500' 
                                : 'hover:text-gray-600' }}">
                    Tentang kami
                </a>
            </li>

            <li>
                <a href="{{ route('daftar.hewan') }}"
                   class="rounded-full px-4 py-1
                          {{ request()->routeIs('daftar.hewan') 
                                ? 'bg-gray-800 text-white hover:bg-gray-500' 
                                : 'hover:text-gray-600' }}">
                    Daftar hewan
                </a>
            </li>

            <li>
                <a href="{{ route('pelaporan') }}"
                   class="rounded-full px-4 py-1
                          {{ request()->routeIs('pelaporan') 
                                ? 'bg-gray-800 text-white hover:bg-gray-500' 
                                : 'hover:text-gray-600' }}">
                    Pelaporan
                </a>
            </li>
        </ul>

        <div class="flex gap-3 items-center">
            @guest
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
                    <!-- Notifikasi -->
                    <div>
                        <div class="relative p-1 text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full">
                            <span class="absolute top-1.5 right-1 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 animate-ping opacity-75 rounded-full"></span>
                            <span class="absolute top-1.5 right-1 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 rounded-full"></span>
                            <i class="fa-regular fa-bell fa-lg"></i>
                        </div>
                    </div>
                    <div class="relative">
                        <button id="profile-toggle" class="flex items-center space-x-2 focus:outline-none">
                            
                            <!-- Profile Image -->
                            @if (Auth::user()->photo_profile == null)
                                <span class="border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                            @else
                                <img src="{{ asset('storage/profile/' . Auth::user()->photo_profile) }}"
                                alt="Foto Profil"
                                class="w-8 h-8 rounded-full object-cover border border-gray-300">
                            @endif

                            <!-- Profile Name (optional) -->
                            <span class="hidden sm:inline text-gray-800 font-medium">{{ Auth::user()->name }}</span>
                            
                            <!-- Dropdown Icon -->
                            <i id="profile-icon" class="fa-solid fa-chevron-down fa-sm text-gray-500 transition-transform duration-300"></i>
                        </button>

                        <!-- Profile Dropdown Menu -->
                        <div id="profile-menu" class="absolute top-full right-0 mt-2 w-48 bg-white shadow-lg rounded-lg py-2 hidden z-30">
                            <!-- My Profile -->
                            <a href="{{ route('profile.edit', Auth::user()->id) }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-user fa-fw"></i>
                                <span>My Profile</span>
                            </a>
                            
                            <!-- Adopsiku -->
                            <a href="{{ route('adopsiku') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-paw fa-fw"></i>
                                <span>Adopsiku</span>
                            </a>
                            
                            <!-- Laporanku -->
                            <a href="{{ route('laporanku') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-file-pen fa-fw"></i>
                                <span>Laporanku</span>
                            </a>

                            <hr class="border my-2 border-gray-100">
                            @if(Auth::user()->fk_role == 1)
                                <!-- Admin Page -->
                                <a href="{{ route('dashboard.index', Auth::user()->id) }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                    <i class="fa-solid fa-user-gear fa-fw"></i>
                                    <span>Kelola Admin</span>
                                </a>
                            @elseif(Auth::user()->fk_role == 2)
                                <!-- Petugas Page -->
                                <a href="{{ route('dashboard.index', Auth::user()->id) }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                    <i class="fa-solid fa-user-gear fa-fw"></i>
                                    <span>Kelola Petugas</span>
                                </a>
                            @endif

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full text-left flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg cursor-pointer">
                                        <i class="fa-solid fa-right-from-bracket fa-fw"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="flex-1">
        @yield('content')
    </main>
</body>
</html>
