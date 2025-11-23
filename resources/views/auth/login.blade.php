<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PetLovers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white-100">
    <div class="flex min-h-screen">
        <!-- Kiri: Form login -->
        <div class="w-full md:w-1/2 flex justify-center items-center bg--100 p-6">
            <div class="bg-white shadow-lg rounded-3xl p-6 w-full max-w-md">
                {{-- <!-- Foto profil -->
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/profile-placeholder.png') }}" alt="Profile" class="w-20 h-20 rounded-full shadow-md">
                </div> --}}

                <!-- Judul -->
                <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Login</h2>
                <!-- Form login -->
                <form method="POST" action="{{-- route('login') --}}">
                    @csrf
                    <div class="mb-4 text-left">
                        <label for="login" class="block text-gray-700 font-medium mb-2">Username/Email</label>
                        <input id="login" type="text" name="login" required autofocus
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                        @error('login')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6 text-left">
                        <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                        @error('name')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition">
                        Masuk
                    </button>
                </form>

                <!-- Link bawah -->
                <p class="text-sm text-gray-500 mt-6 text-center">
                    Lupa password?
                    <a href="{{-- route('password.request') --}}" class="text-gray-700 font-medium hover:underline">Klik di sini</a>
                </p>
            </div>
        </div>

        <!-- Kanan: AREA BIRU -->
        <div class="hidden md:flex w-1/2 text-white justify-center items-center flex-col p-12 overflow-hidden" style="background: linear-gradient(135deg, #6F716E, #3D403B); border-radius: 220px 0 0 220px;">
            <h1 class="text-5xl font-bold mb-4">Hallo,PetLovers!</h1>
            <p class="text-lg mb-6">Belum punya akun?Daftar sekarang dan<br>temukan sahabat barumu di Adopets!</p>
            <a href="{{route('register')}}"
               class="border border-white text-white px-6 py-2 rounded-full hover:bg-white hover:text-indigo-600 transition-all duration-300">
                Daftar Sekarang
            </a>
        </div>
    </div>

</body>
</html>
