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
                <a href="{{ route('login') }}" class="px-4 py-1 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">Log in</a>
                <a href="{{ route('register') }}" class="px-4 py-1 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">Sign up</a>
            @endguest

            @auth
                <div class="relative">
                    <button id="notification-toggle" class="relative p-2 text-gray-500 hover:text-gray-900 focus:outline-none rounded-full hover:bg-gray-100 transition">
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-1.5 right-1.5 flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border-2 border-white"></span>
                            </span>
                        @endif
                        <i class="fa-regular fa-bell text-xl"></i>
                    </button>

                    <div id="notification-menu" class="absolute top-full right-0 mt-2 w-80 bg-white shadow-xl rounded-xl border border-gray-100 py-2 hidden z-40 origin-top-right transition-all">
                        <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-xl">
                            <h3 class="text-sm font-semibold text-gray-800">Notifikasi</h3>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="text-xs bg-red-100 text-red-600 py-0.5 px-2 rounded-full font-medium">
                                    {{ auth()->user()->unreadNotifications->count() }} Baru
                                </span>
                            @endif
                        </div>

                        <div class="max-h-64 overflow-y-auto custom-scrollbar">
                            @forelse(auth()->user()->unreadNotifications as $notification)
                                <a href="{{ route('notifications.read', $notification->id) }}" class="block px-4 py-3 hover:bg-blue-50 transition border-b border-gray-50 last:border-0">
                                    <div class="flex items-start">
                                        <div class="shrink-0 pt-1">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                                <i class="fa-solid {{ $notification->data['icon'] ?? 'fa-info' }} text-xs"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3 w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $notification->data['title'] }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $notification->data['message'] }}</p>
                                            <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-gray-500">
                                    <i class="fa-regular fa-bell-slash text-2xl mb-2 opacity-30"></i>
                                    <p class="text-sm">Tidak ada notifikasi baru.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="relative ml-2">
                    <button id="profile-toggle" class="flex items-center space-x-2 focus:outline-none">
                        @if (Auth::user()->photo_profile == null)
                            <span class="border border-gray-200 bg-gray-100 text-gray-600 rounded-full w-9 h-9 flex items-center justify-center font-bold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                        @else
                            <img src="{{ asset('storage/profile/' . Auth::user()->photo_profile) }}" alt="Foto Profil" class="w-9 h-9 rounded-full object-cover border border-gray-300">
                        @endif

                        <span class="hidden sm:inline text-gray-800 font-medium text-sm">{{ Auth::user()->name }}</span>
                        <i id="profile-icon" class="fa-solid fa-chevron-down fa-xs text-gray-500 transition-transform duration-300"></i>
                    </button>

                    <div id="profile-menu" class="absolute top-full right-0 mt-2 w-48 bg-white shadow-lg rounded-lg py-2 hidden z-30">
                        <a href="{{ route('profile.edit', Auth::user()->id) }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                            <i class="fa-solid fa-user fa-fw"></i> <span>My Profile</span>
                        </a>
                        <a href="{{ route('adopsiku') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                            <i class="fa-solid fa-paw fa-fw"></i> <span>Adopsiku</span>
                        </a>
                        <a href="{{ route('laporanku') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                            <i class="fa-solid fa-file-pen fa-fw"></i> <span>Laporanku</span>
                        </a>
                        
                        <hr class="border my-2 border-gray-100">

                        @if(Auth::user()->fk_role == 1 || Auth::user()->fk_role == 2)
                            <a href="{{ route('dashboard.index') }}" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-user-gear fa-fw"></i> <span>Dashboard Admin</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-right-from-bracket fa-fw"></i> <span>Logout</span>
                            </button>
                        </form>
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
