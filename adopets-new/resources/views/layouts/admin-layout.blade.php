<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>

</head>
<body class="bg-gray-100">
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
                        <i class="fa-solid fa-chevron-down fa-sm text-gray-500"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdown-menu" class="absolute top-full left-0 mt-2 w-64 bg-white shadow-lg rounded-lg py-2 hidden z-30">
                        <nav class="flex-1 px-2 py-2 space-y-1">
                            <!-- Tautan (Ikon Diganti) -->
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 bg-blue-50 text-blue-600 font-semibold rounded-lg">
                                <i class="fa-solid fa-table-cells-large fa-fw"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-users fa-fw"></i>
                                <span>Pengguna</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-comments fa-fw"></i>
                                <span>Chat</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-chart-bar fa-fw"></i>
                                <span>Laporan Hewan</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-file-lines fa-fw"></i>
                                <span>Manajemen Hewan</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-gear fa-fw"></i>
                                <span>Setting</span>
                            </a>
                        </nav>
                        <!-- Logout -->
                        <div class="px-2 py-2 border-t border-gray-100">
                            <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-lg">
                                <i class="fa-solid fa-right-from-bracket fa-fw"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi -->
            <div>
                <div class="relative p-1 text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-full">
                    <i class="fa-regular fa-bell fa-xl"></i>
                    <span class="absolute top-[5px] right-[5px] inline-flex items-center justify-center p-1 text-red-100 bg-red-500 rounded-full"></span>
                </div>
            </div>
        </nav>

        <!--  MAIN CONTENT  -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        <footer class="p-6 text-center text-sm text-gray-500 border-t border-gray-200">
            Copyright &copy; {{ date('Y') }} AdoPets. All Rights Reserved.
        </footer>
    </div>

    <!-- Script jQuery untuk Dropdown -->
    <script>
        $(function() {
            var $toggleBtn = $('#dropdown-toggle');
            var $dropdownMenu = $('#dropdown-menu');

            $toggleBtn.on('click', function(e) {
                e.stopPropagation();
                $dropdownMenu.toggleClass('hidden');
            });

            $(document).on('click', function() {
                $dropdownMenu.addClass('hidden');
            });

            $dropdownMenu.on('click', function(e) {
                e.stopPropagation();
            });
        });
    </script>
</body>
</html>
