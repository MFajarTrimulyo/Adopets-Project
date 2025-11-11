<!DOCTYPE html>
<html>
<head>
    <title>Home - Adopets</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex flex-col justify-center items-center min-h-screen bg-gray-100">
    <h1 class="text-3xl font-bold mb-4">Selamat datang di Adopets!</h1>
    <p class="text-lg text-gray-600">Kamu berhasil login 🎉</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="mt-4 bg-gray-800 text-white px-4 py-2 rounded-lg">Logout</button>
    </form>
</body>
</html>
