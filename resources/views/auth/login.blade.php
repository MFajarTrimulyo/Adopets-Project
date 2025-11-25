@extends('layouts.auth-layout')

@section('title', 'Login | PetLovers')

@section('content')
<div class="flex min-h-screen">
    <div class="w-full md:w-1/2 flex justify-center items-center p-6">
        <div class="bg-white shadow-lg rounded-3xl p-6 w-full max-w-md">
            
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Login</h2>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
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
                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition">
                    Masuk
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-6 text-center">
                Lupa password?
                <a href="{{ route('password.request') }}" class="text-gray-700 font-medium hover:underline">Klik di sini</a>
            </p>
        </div>
    </div>

    <div class="hidden md:flex w-1/2 text-white justify-center items-center flex-col p-12 overflow-hidden" 
         style="background: linear-gradient(135deg, #6F716E, #3D403B); border-radius: 220px 0 0 220px;">
        <h1 class="text-5xl font-bold mb-4">Hallo, PetLovers!</h1>
        <p class="text-lg mb-6 text-center">Belum punya akun? Daftar sekarang dan<br>temukan sahabat barumu di Adopets!</p>
        <a href="{{ route('register') }}"
           class="border border-white text-white px-6 py-2 rounded-full hover:bg-white hover:text-[#6F716E] transition-all duration-300">
            Daftar Sekarang
        </a>
    </div>
</div>
@endsection