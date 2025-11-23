<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>

    {{-- Memuat Vite untuk Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Memuat Font Awesome (untuk ikon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-100 font-fredoka">
    <div class="flex items-center justify-center min-h-screen">
        <div class="text-center p-8 bg-white shadow-lg rounded-2xl max-w-md w-full">
            
            <!-- Ilustrasi -->
            <div class="mb-6">
                <i class="fa-solid fa-hand-paper fa-6x text-red-500"></i>
            </div>

            <!-- Kode Error -->
            <h1 class="text-8xl font-bold text-red-600">403</h1>
            
            <!-- Judul -->
            <h2 class="text-3xl font-semibold text-gray-800 mt-4 mb-2">Akses Ditolak</h2>
            
            <!-- Deskripsi -->
            <p class="text-gray-600 mb-8">
                Maaf, Anda tidak memiliki izin atau wewenang untuk mengakses halaman ini.
            </p>

            <!-- Tombol Kembali -->
            <a href="{{ url()->previous(url('/')) }}" 
                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md
                        hover:bg-blue-700 transition-colors duration-300">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
</body>
</html>