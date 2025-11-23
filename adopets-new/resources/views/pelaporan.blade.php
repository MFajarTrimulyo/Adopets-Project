@extends('layouts.user-layout')

@section('title', 'Pelaporan - AdoPets')

@section('content')

<div class="w-full flex flex-col items-center px-4 md:px-0 py-10">

    <!-- TITLE -->
    <div class="text-center mb-8">
        <h1 class="text-2xl md:text-3xl font-bold">Laporkan Hewan Terlantar</h1>
        <p class="text-gray-500 mt-2 text-sm md:text-base">
            Bantu kami menyelamatkan hewan yang membutuhkan rumah dan perawatan
        </p>
    </div>

    <!-- CARD -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-lg p-4 md:p-8">

        <div class="grid grid-cols-1 md:grid-cols-[30%_70%] gap-6">

            <!-- GAMBAR -->
            <div class="flex items-center justify-center">
                <img src="{{ asset('images/catreport.jpeg') }}"
                     alt="Kucing"
                     class="max-h-[280px] object-contain">
            </div>

            <!-- FORM -->
            <div class="flex flex-col">

                <!-- FORM SCROLL -->
                <div class="space-y-4 max-h-[350px] overflow-y-auto pr-2 custom-scroll">

                    <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- BARIS 1 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="text-sm font-semibold">Jenis Hewan</label>
                                <input type="text"
                                       class="w-full h-11 px-3 border rounded-xl text-sm"
                                       placeholder="Kucing / Anjing">
                            </div>

                            <div>
                                <label class="text-sm font-semibold">Jenis Hewan</label>
                                <input type="text"
                                       class="w-full h-11 px-3 border rounded-xl text-sm"
                                       placeholder="Kucing kampung / Persia">
                            </div>
                        </div>

                        <!-- BARIS 2 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <div>
                                <label class="text-sm font-semibold">Warna / Ciri-ciri</label>
                                <input type="text"
                                       class="w-full h-11 px-3 border rounded-xl text-sm"
                                       placeholder="Putih, belang, dll">
                            </div>

                            <!-- UPLOAD FOTO (LURUS & SAMA TINGGI) -->
                            <div>
                                <label class="text-sm font-semibold">Foto Hewan</label>

                                <label
                                    class="mt-1 w-full h-11 border rounded-xl
                                           flex items-center justify-between px-3 cursor-pointer
                                           hover:bg-gray-100 transition">

                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-image text-gray-400 text-lg"></i>
                                        <span class="text-gray-500 text-sm">Upload foto</span>
                                    </div>

                                    <span class="text-gray-400 text-xs">Browse</span>

                                    <input type="file" name="foto" class="hidden">
                                </label>
                            </div>

                        </div>

                        <!-- DESKRIPSI -->
                        <div>
                            <label class="text-sm font-semibold">Deskripsi Hewan</label>
                            <textarea
                                class="w-full p-3 border rounded-xl text-sm"
                                rows="3"
                                placeholder="Hewan tampak sakit / luka / ketakutan"></textarea>
                        </div>

                        <!-- MAP -->
                        <div>
                            <label class="text-sm font-semibold">Lokasi Penemuan</label>
                            <div class="w-full h-40 md:h-44 border rounded-xl overflow-hidden">
                                <iframe
                                    src="https://maps.google.com/maps?q=Universitas%20Negeri%20Malang&z=15&output=embed"
                                    class="w-full h-full"></iframe>
                            </div>
                        </div>

                    </form>
                </div>

                <!-- BUTTON -->
                <button
                    class="w-full mt-4 py-3 rounded-full bg-gray-800 text-white text-sm md:text-base font-semibold hover:bg-black transition">
                    Kirim Laporan
                </button>

            </div>
        </div>
    </div>
</div>

@endsection
