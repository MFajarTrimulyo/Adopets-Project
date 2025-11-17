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
            
            <!-- Ilustrasi (Opsional, Anda bisa mengganti dengan gambar) -->
            <div class="mb-6">
                {{-- Anda bisa menggunakan ilustrasi SVG atau gambar di sini --}}
                <i class="fa-solid fa-ghost fa-6x text-blue-500"></i>
            </div>

            <!-- Kode Error -->
            <h1 class="text-8xl font-bold text-blue-600">404</h1>
            
            <!-- Judul -->
            <h2 class="text-3xl font-semibold text-gray-800 mt-4 mb-2">Halaman Tidak Ditemukan</h2>
            
            <!-- Deskripsi -->
            <p class="text-gray-600 mb-8">
                Maaf, halaman yang Anda cari tidak ada atau mungkin telah dipindahkan.
            </p>

            <!-- Tombol Kembali ke Home -->
            <a href="{{ url('/') }}" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-md
                      hover:bg-blue-700 transition-colors duration-300">
                <i class="fa-solid fa-home mr-2"></i>
                Kembali ke Halaman Utama
            </a>
        </div>
    </div>

</body>
</html>