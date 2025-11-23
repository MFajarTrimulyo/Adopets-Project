@extends('layouts.user-layout')

@section('title', 'Daftar Hewan - AdoPets')

@section('content')

<h2 class="text-center text-3xl font-bold mt-10">Temukan Sahabat Barumu</h2>
<p class="text-center text-gray-600">Jelajahi hewan-hewan yang siap diadopsi</p>

<!-- ===================== FILTER ===================== -->
<div class="w-full flex justify-center mt-6 px-4">
    <div class="bg-white shadow-md border rounded-xl p-4 w-full max-w-3xl">

        <div class="flex gap-3">
            <select id="hewanSelect"
                class="w-1/2 border rounded-lg px-4 py-2 focus:ring focus:ring-gray-300">
                <option value="">Pilih Hewan</option>
                <option value="kucing">Kucing</option>
                <option value="anjing">Anjing</option>
                <option value="burung">Burung</option>
                <option value="lainnya">Lainnya</option>
            </select>

            <select id="rasSelect"
                class="w-1/2 border rounded-lg px-4 py-2 focus:ring focus:ring-gray-300">
                <option value="">Pilih Ras</option>
            </select>
        </div>

        <div class="flex justify-end mt-3">
            <button id="btnFilter"
                class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-700">
                Oke
            </button>
        </div>
    </div>
</div>

<!-- ===================== KUCING ===================== -->
<h2 id="titleKucing" class="text-center text-2xl font-bold mt-12">KUCING</h2>
<p id="subKucing" class="text-center text-gray-600">Silahkan pilih buah hati anda</p>

<div id="containerKucing" class="scroll-x mt-4">
    @foreach($kucing as $item)
        <div class="animal-card"
            data-hewan="kucing"
            data-ras="{{ strtolower($item['ras']) }}"
            data-nama="{{ strtolower($item['nama']) }}">

            <img src="{{ $item['gambar'] }}" alt="kucing">
            <div class="animal-card-body">
                <strong>{{ $item['nama'] }}</strong><br>
                <span class="text-gray-600 text-sm">{{ $item['umur'] }}</span><br>
                <span class="text-gray-600 text-sm">{{ $item['jk'] }}</span><br>
                <span class="text-gray-600 text-sm">{{ $item['ras'] }}</span><br>

                <a class="btn-detail"
                   href="#"
                   data-nama="{{ $item['nama'] }}"
                   data-umur="{{ $item['umur'] }}"
                   data-jk="{{ $item['jk'] }}"
                   data-ras="{{ $item['ras'] }}"
                   data-gambar="{{ $item['gambar'] }}">
                   Lihat Detail
                </a>
            </div>
        </div>
    @endforeach
</div>

<!-- ===================== ANJING ===================== -->
<h2 id="titleAnjing" class="text-center text-2xl font-bold mt-12">ANJING</h2>
<p id="subAnjing" class="text-center text-gray-600">Silahkan pilih buah hati anda</p>

<div id="containerAnjing" class="scroll-x mt-4">
    @foreach($anjing as $item)
        <div class="animal-card"
            data-hewan="anjing"
            data-ras="{{ strtolower($item['ras']) }}"
            data-nama="{{ strtolower($item['nama']) }}">

            <img src="{{ $item['gambar'] }}" alt="anjing">
            <div class="animal-card-body">
                <strong>{{ $item['nama'] }}</strong><br>
                <span class="text-gray-600 text-sm">{{ $item['umur'] }}</span><br>
                <span class="text-gray-600 text-sm">{{ $item['jk'] }}</span><br>
                <span class="text-gray-600 text-sm">{{ $item['ras'] }}</span><br>

                <a class="btn-detail"
                   href="#"
                   data-nama="{{ $item['nama'] }}"
                   data-umur="{{ $item['umur'] }}"
                   data-jk="{{ $item['jk'] }}"
                   data-ras="{{ $item['ras'] }}"
                   data-gambar="{{ $item['gambar'] }}">
                   Lihat Detail
                </a>
            </div>
        </div>
    @endforeach
</div>

<!-- =============== MODAL DETAIL HEWAN =============== -->
<div id="modalDetail" class="modal-backdrop hidden">
    <div class="modal-card">
        <img id="modalGambar" src="" class="w-full h-60 object-cover">

        <div class="p-5">
            <h2 id="modalNama" class="text-xl font-bold"></h2>
            <p class="text-gray-600 text-sm">Umur: <span id="modalUmur"></span></p>
            <p class="text-gray-600 text-sm">Jenis Kelamin: <span id="modalJk"></span></p>
            <p class="text-gray-600 text-sm">Ras: <span id="modalRas"></span></p>

            <div class="mt-5 p-4 bg-gray-50 rounded-xl border">
                <h3 class="font-semibold mb-2 text-gray-800">Syarat Adopsi</h3>
                <ul class="text-gray-600 text-sm space-y-1 list-disc ml-5">
                    <li>Menunjukkan identitas diri (KTP/SIM/Kartu Pelajar)</li>
                    <li>Tidak memiliki alergi terhadap hewan</li>
                    <li>Bersedia memberikan perawatan dan kasih sayang penuh</li>
                    <li>Lingkungan rumah aman & layak untuk hewan</li>
                    <li>Bersedia dilakukan survey jika dibutuhkan</li>
                    <li>Menyetujui syarat & ketentuan adopsi dari shelter</li>
                </ul>
            </div>

            <a id="modalAdopsiBtn"
               href="#"
               class="block text-center mt-4 bg-black text-white py-2 rounded-lg">
               Adopsi Sekarang
            </a>

            <button id="modalClose"
                class="mt-3 w-full py-2 border rounded-lg hover:bg-gray-100">
                Tutup
            </button>
        </div>
    </div>
</div>

@endsection
