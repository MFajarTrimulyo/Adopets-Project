<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | PetLovers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white-100">
    <div class="flex min-h-screen">

        <!-- Kiri: AREA GRADIENT -->
        <div class="hidden md:flex w-1/2 text-white justify-center items-center flex-col p-12 overflow-hidden" 
            style="background: linear-gradient(135deg, #6F716E, #3D403B); border-radius: 0 220px 220px 0;">
            <h1 class="text-5xl font-bold mb-4">Welcome, PetLovers!</h1>
            <p class="text-lg mb-6 text-center">Sudah punya akun?<br>Langsung masuk dan temukan sahabat barumu!</p>
            <a href="{{ route('login') }}"
               class="border border-white text-white px-6 py-2 rounded-full hover:bg-white hover:text-indigo-600 transition-all duration-300">
                Masuk Sekarang
            </a>
        </div>

        <!-- Kanan: Form register -->
        <div class="w-full md:w-1/2 flex justify-center items-center bg--100 p-6">
            <div class="bg-white shadow-lg rounded-3xl p-6 w-full max-w-md">
                <!-- Judul -->
                <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Daftar Akun</h2>

                <!-- Form register -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4 text-left">
                        <label for="name" class="block text-gray-700 font-medium mb-2">Nama</label>
                        <input id="name" type="text" name="name" required autofocus
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                    </div>

                    <div class="mb-4 text-left">
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                        <input id="email" type="email" name="email" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                    </div>

                    <div class="mb-4 text-left">
                        <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                    </div>

                    <div class="mb-6 text-left">
                        <label for="password_confirmation" class="block text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="w-full bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition">
                        Daftar
                    </button>
                </form>
            </div>
        </div>

    </div>
</body>
</html>
