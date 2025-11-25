@extends('layouts.auth-layout')

@section('title', 'Reset Password | PetLovers')

@section('content')
<div class="flex min-h-screen">
    
    <div class="w-full md:w-1/2 flex justify-center items-center p-6">
        <div class="bg-white shadow-lg rounded-3xl p-8 w-full max-w-md">
            
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 mb-4 text-[#6F716E]">
                    <i class="fa-solid fa-lock-open text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Buat Password Baru</h2>
                <p class="text-gray-500 text-sm mt-2">Silakan masukkan password baru Anda.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4 text-left">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ request()->email }}" required readonly
                        class="w-full px-4 py-2 border rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed focus:outline-none">
                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 text-left">
                    <label for="password" class="block text-gray-700 font-medium mb-2">Password Baru</label>
                    <input id="password" type="password" name="password" required autofocus
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6 text-left">
                    <label for="password_confirmation" class="block text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-gray-400 focus:outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 rounded-lg transition shadow-md">
                    Reset Password
                </button>
            </form>
        </div>
    </div>

    <div class="hidden md:flex w-1/2 text-white justify-center items-center flex-col p-12 overflow-hidden relative" 
         style="background: linear-gradient(135deg, #6F716E, #3D403B); border-radius: 220px 0 0 220px;">
        
        <h1 class="text-4xl font-bold mb-4 text-center">Hampir Selesai!</h1>
        <p class="text-lg mb-8 text-center text-gray-200">Amankan akunmu dengan password yang kuat<br>dan mudah diingat.</p>
    </div>
</div>
@endsection