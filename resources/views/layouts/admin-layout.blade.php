<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script> --}}

</head>
<body class="bg-gray-100" 
        data-success-message="{{ session('success') }}"
        data-error-message="{{ session('error') }}">
    <div class="flex flex-col min-h-screen">
        <nav class="bg-white shadow-sm p-4 flex items-center justify-between relative z-20 font-fredoka">
            <!-- Dropdown -->
            <div class="flex items-center space-x-4">
                <!-- Logo & Nama -->
                <div class="relative">
                    <button id="dropdown-toggle" class="flex items-center space-x-2 focus:outline-none">
                        <!-- Logo -->
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white text-lg">
                            A
                        </div>
                        
                        <!-- Nama Website -->
                        <span class="text-xl font-semibold text-gray-800">AdoPets</span>
                        
                        <!-- Ikon Panah Dropdown-->
                        <i id="dropdown-icon" class="fa-solid fa-chevron-down fa-sm text-gray-500 transition-transform duration-300"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdown-menu" class="absolute top-full left-0 mt-2 w-64 bg-white shadow-lg rounded-lg py-2 hidden z-30 transition-transform transi duration-300">
                        <nav class="flex-1 px-2 py-2 space-y-1">
                            <!-- Tautan -->
                            <a href="{{ route('admin.dashboard.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.dashboard.index') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-table-cells-large fa-fw"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.user-data.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.user-data.*') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-users fa-fw"></i>
                                <span>Data Pengguna</span>
                            </a>
                            <a href="{{ route('admin.animal-type-data.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.animal-type-data.*') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-file-lines fa-fw"></i>
                                <span>Data Jenis Hewan</span>
                            </a>
                            <a href="{{ route('admin.animal-data.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.animal-data.*') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-file-lines fa-fw"></i>
                                <span>Data Hewan</span>
                            </a>
                            <a href="{{ route('admin.adoption-data.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.adoption-data.*') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-paw fa-fw"></i>
                                <span>Data Pengajuan Adopsi</span>
                            </a>
                            <a href="{{ route('admin.report-data.index') }}" 
                                class="flex items-center space-x-3 px-4 py-2 rounded-lg
                                    {{ request()->routeIs('admin.report-data.*') 
                                        ? 'bg-blue-50 text-blue-600 font-semibold' 
                                        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                <i class="fa-solid fa-chart-bar fa-fw"></i>
                                <span>Data Laporan Hewan</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <!-- Notifikasi -->
                <div>
                    <div class="relative p-1 text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full">
                        <span class="absolute top-1.5 right-1 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 animate-ping opacity-75 rounded-full"></span>
                        <span class="absolute top-1.5 right-1 inline-flex items-center justify-center p-1 text-red-100 bg-red-500 rounded-full"></span>
                        <i class="fa-regular fa-bell fa-lg"></i>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profile-toggle" class="flex items-center space-x-2 focus:outline-none">
                        
                        <!-- Profile Image -->
                        <img class="w-8 h-8 rounded-full object-cover" src="{{ Auth::user()->photo_profile
                                ? asset('storage/profile/' . Auth::user()->photo_profile)
                                : 'https://placehold.co/40x40/E2E8F0/718096?text=A' }}" alt="Profile picture" onerror="this.src='https://placehold.co/40x40/E2E8F0/718096?text=U'">
                        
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

                        <div class="border-t border-gray-100 my-1"></div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-right-from-bracket fa-fw"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!--  MAIN CONTENT  -->
        <main class="flex-1 p-6 px-16">
            @yield('content')
        </main>

        <footer class="p-6 text-center text-sm text-gray-500 border-t border-gray-200">
            Copyright &copy; {{ date('Y') }} AdoPets. All Rights Reserved.
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdowns = document.querySelectorAll('.dropdown-container');
            dropdowns.forEach(container => {
                const trigger = container.querySelector('.dropdown-trigger');
                const menu = container.querySelector('.dropdown-menu');
                
                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    document.querySelectorAll('.dropdown-menu').forEach(item => {
                        if (item !== menu) item.classList.add('hidden');
                    });
                    menu.classList.toggle('hidden');
                });
            });
            
            document.addEventListener('click', function () {
                document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.add('hidden'));
            });
        });
    </script>
</body>
</html>
