<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdoPets - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100"
      data-success-message="{{ session('success') }}"
      data-error-message="{{ session('error') }}">
    
    <div class="flex flex-col min-h-screen font-fredoka">
        <nav class="bg-white shadow-sm p-4 flex items-center justify-between relative z-20 no-print">
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white text-lg shadow-blue-200 shadow-lg">
                        <i class="fa-solid fa-paw"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-800 tracking-wide">AdoPets</span>
                </a>

                <div class="relative">
                    <button id="main-menu-toggle" class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-50 text-gray-600 transition focus:outline-none">
                        <span class="font-medium text-sm">Menu Utama</span>
                        <i id="main-menu-icon" class="fa-solid fa-chevron-down fa-xs transition-transform duration-300"></i>
                    </button>

                    <div id="main-menu-content" class="absolute top-full left-0 mt-2 w-72 bg-white shadow-xl rounded-xl border border-gray-100 py-2 hidden z-30 transform origin-top-left transition-all">
                        <div class="px-2 space-y-1">
                            
                            <a href="{{ route('dashboard.index') }}" 
                               class="flex items-center space-x-3 px-4 py-3 rounded-lg group {{ request()->routeIs('dashboard.index') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-8 flex justify-center"><i class="fa-solid fa-table-cells-large {{ request()->routeIs('dashboard.index') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                <span class="font-medium">Dashboard</span>
                            </a>

                            <div class="border-t border-gray-100 my-1 mx-4"></div>
                            <p class="px-4 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen</p>

                            <a href="{{ route('admin.animal-types.index') }}" 
                               class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.animal-types.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-8 flex justify-center"><i class="fa-solid fa-tags {{ request()->routeIs('admin.animal-types.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                <span>Jenis Hewan</span>
                            </a>

                            <a href="{{ route('admin.animal-data.index') }}" 
                               class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.animal-data.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-8 flex justify-center"><i class="fa-solid fa-dog {{ request()->routeIs('admin.animal-data.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                <span>Data Hewan</span>
                            </a>

                            <a href="{{ route('admin.adoption-data.index') }}" 
                               class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.adoption-data.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-8 flex justify-center"><i class="fa-solid fa-heart {{ request()->routeIs('admin.adoption-data.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                <span>Pengajuan Adopsi</span>
                            </a>

                            <a href="{{ route('admin.report-data.index') }}" 
                               class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.report-data.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-8 flex justify-center"><i class="fa-solid fa-triangle-exclamation {{ request()->routeIs('admin.report-data.*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                <span>Laporan Hewan Liar</span>
                            </a>

                            @if(auth()->user()->fk_role == 1)
                                <div class="border-t border-gray-100 my-1 mx-4"></div>
                                <p class="px-4 py-1 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administrator</p>

                                <a href="{{ route('admin.user-data.index') }}" 
                                   class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.user-data.*') ? 'bg-purple-50 text-purple-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <div class="w-8 flex justify-center"><i class="fa-solid fa-users-gear {{ request()->routeIs('admin.user-data.*') ? 'text-purple-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                    <span>Manajemen User</span>
                                </a>

                                <a href="{{ route('admin.statistics.index') }}" 
                                    class="flex items-center space-x-3 px-4 py-2 rounded-lg group {{ request()->routeIs('admin.statistics.*') ? 'bg-purple-50 text-purple-600' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <div class="w-8 flex justify-center"><i class="fa-solid fa-chart-pie {{ request()->routeIs('admin.statistics.*') ? 'text-purple-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i></div>
                                    <span>Laporan Statistik</span>
                                </a>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                
                <div class="relative">
                    <button id="notification-toggle" class="relative p-2 text-gray-400 hover:text-gray-600 transition rounded-full hover:bg-gray-100 focus:outline-none">
                        
                        {{-- Counter Badge (Only show if unread count > 0) --}}
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-2 right-2 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 animate-ping opacity-75 rounded-full h-2 w-2"></span>
                            <span class="absolute top-2 right-2 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 rounded-full h-2 w-2"></span>
                        @endif

                        <i class="fa-regular fa-bell text-xl"></i>
                    </button>

                    <!-- Notification Menu Content -->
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

                        @if(auth()->user()->unreadNotifications->count() > 0)
                        <div class="border-t border-gray-100 p-2 text-center">
                            <a href="#" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Tandai semua dibaca</a>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="relative">
                    <button id="profile-toggle" class="flex items-center space-x-2 focus:outline-none hover:bg-gray-50 p-1 pr-2 rounded-full transition border border-transparent hover:border-gray-200">
                        @if (Auth::user()->photo_profile == null)
                            <span class="border border-gray-200 rounded-full w-8 h-8 flex items-center justify-center">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                        @else
                            <img src="{{ asset('storage/profile/' . Auth::user()->photo_profile) }}"
                            alt="Foto Profil"
                            class="w-8 h-8 rounded-full object-cover border border-gray-300">
                        @endif
                        
                        <div class="hidden md:block text-left mr-1">
                            <p class="text-sm font-semibold text-gray-700 leading-none">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ Auth::user()->role }}</p>
                        </div>
                        
                        {{-- ID MATCHES JS: #profile-icon --}}
                        <i id="profile-icon" class="fa-solid fa-chevron-down fa-xs text-gray-400 transition-transform duration-300"></i>
                    </button>

                    {{-- ID MATCHES JS: #profile-menu --}}
                    <div id="profile-menu" class="absolute top-full right-0 mt-2 w-56 bg-white shadow-xl rounded-xl border border-gray-100 py-2 hidden z-30 origin-top-right transition-all">
                        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                            <p class="text-sm font-medium text-gray-900">Signed in as</p>
                            <p class="text-sm text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="p-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors">
                                <i class="fa-regular fa-user w-5"></i>
                                <span>Edit Profile</span>
                            </a>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center space-x-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-5"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 p-6 lg:px-16 w-full max-w-7xl mx-auto">
            @yield('content')
        </main>

        <footer class="p-6 text-center text-sm text-gray-500 border-t border-gray-200 bg-white no-print">
            Copyright &copy; {{ date('Y') }} <span class="font-medium text-blue-600">AdoPets</span>. All Rights Reserved.
        </footer>
    </div>
</body>
</html>