@extends('layouts.user-layout')

@section('title', 'Home - AdoPets')

@section('content')
<div class="flex flex-col md:flex-row w-full px-16 h-screen items-center justify-between overflow-hidden">

    <!-- Text -->
    <div class="mb-10 md:mb-0 -translate-y-10">
        <p class="text-4xl text-gray-600">Welcome To</p>
        <h1 class="font-bold leading-none text-[8rem] text-gray-600 ml-3">AdoPets</h1>

        <p class="text-gray-600 mt-6">
            Temukan sahabat baru dan bantu hewan terlantar mendapatkan rumah <br>
            yang layak. Bersama AdoPets, setiap hewan memiliki kesempatan untuk <br>
            diselamatkan dan dicintai.
        </p>

        <div class="flex gap-4 mt-8 ml-28 group">
            <!-- Tombol Kiri -->
            <a href="{{ route('daftar.hewan') }}"
               id="lihatBtn"
               class="px-6 py-2 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">
                Lihat Hewan
            </a>

            <!-- Tombol Kanan -->
            <a href="{{ route('about.us') }}"
               id="pelajariBtn"
               class="px-6 py-2 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>

    <!-- Shape + Cat -->
    <section class="w-full overflow-hidden -translate-y-4 flex justify-end pl-10">
        <div class="relative flex justify-center items-center w-full max-w-[550px] aspect-[658/685] mr-[10px] scale-[1]">

            <svg viewBox="0 0 658 685" class="absolute w-full h-full z-10 pointer-events-none">
                <path d="M68.1846 492.779C-52.5763 481.132 -1.53033 393.135 132.155 131.732C265.841 -129.672 450.703 78.6746 450.703 78.6746C450.703 78.6746 466.369 208.729 611.935 289.609C757.501 370.489 515.979 578.188 466.369 601.481C416.759 624.774 313.623 661.656 230.722 652.597C147.822 643.539 188.946 504.425 68.1846 492.779Z"
                      fill="#ADADAD"/>
            </svg>

            <img src="{{ asset('images/cathome.png') }}"
                 alt="Cat"
                 class="relative w-[90%] h-[90%] object-contain z-20 pointer-events-none">
        </div>
    </section>

</div>
@endsection
