@extends('layouts.auth-layout')

@section('title', 'Lupa Password | PetLovers')

@section('content')
<div class="flex min-h-screen">
    
    <div class="w-full md:w-1/2 flex justify-center items-center p-6">
        <div class="bg-white shadow-lg rounded-3xl p-8 w-full max-w-md">
            
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4 text-gray-600">
                    <i class="fa-solid fa-key text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Lupa Password?</h2>
                <p class="text-gray-500 text-sm mt-2">Masukkan email Anda yang terdaftar dan kami akan mengirimkan link untuk mereset password.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 text-center bg-green-50 p-2 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                
                <div class="mb-6 text-left">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none @error('email') border-red-500 @enderror"
                        placeholder="nama@email.com">
                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition shadow-md">
                    Kirim Link Reset
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-6 text-center">
                Kembali ke halaman
                <a href="{{ route('login') }}" class="text-gray-700 font-medium hover:underline">Login</a>
            </p>
        </div>
    </div>

    <div class="hidden md:flex w-1/2 text-white justify-center items-center flex-col p-12 overflow-hidden relative" 
         style="background: linear-gradient(135deg, #6F716E, #3D403B); border-radius: 220px 0 0 220px;">
        
        <h1 class="text-4xl font-bold mb-4 text-center">Ingat Password?</h1>
        <p class="text-lg mb-8 text-center text-gray-200">Jika Anda sudah ingat password Anda,<br>silakan masuk kembali untuk melanjutkan.</p>
        
        <a href="{{ route('login') }}"
           class="border border-white text-white px-8 py-2 rounded-full hover:bg-white hover:text-indigo-600 transition-all duration-300">
            Login Sekarang
        </a>
    </div>
</div>
@endsection