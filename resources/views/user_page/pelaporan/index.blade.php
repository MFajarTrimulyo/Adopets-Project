@extends('layouts.user-layout')
@section('title', 'Pelaporan - AdoPets')

@section('content')

<div class="w-full min-h-screen flex flex-col items-center justify-center px-4 py-10 font-sans">

    <div class="text-center mb-8 max-w-2xl">
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Laporkan Hewan Terlantar</h1>
        <p class="text-gray-500 mt-3 text-base leading-relaxed">
            Bantu kami menemukan dan menyelamatkan hewan yang membutuhkan pertolongan.
        </p>
    </div>

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-[40%_60%]">

            {{-- LEFT PANEL (Info) --}}
            <div class="bg-gray-50 p-8 flex flex-col items-center justify-center text-center border-r border-gray-100">
                <img src="{{ asset('images/catreport.jpeg') }}" class="w-64 h-64 object-contain mix-blend-multiply mb-6">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 w-full text-left">
                    <h3 class="font-bold text-gray-800 text-sm mb-2 flex items-center">
                        <i class="fa-solid fa-circle-info text-blue-500 mr-2"></i> Penting
                    </h3>
                    <ul class="text-xs text-gray-500 space-y-2 list-disc list-inside">
                        <li>Pastikan foto hewan terlihat jelas.</li>
                        <li>Aktifkan GPS untuk akurasi lokasi.</li>
                        <li>Tunggu hingga peta muncul untuk memastikan lokasi terkunci.</li>
                    </ul>
                </div>
            </div>

            {{-- RIGHT PANEL (Form) --}}
            <div class="p-8 lg:p-10">
                <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- 1. Jenis Hewan --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Hewan</label>
                        <div class="relative">
                            <select name="fk_animal_type" required
                                    class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 pr-10 focus:ring-2 focus:ring-black outline-none transition cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori Hewan</option>
                                @foreach($animalTypes as $type)
                                    <option value="{{ $type->id_animal_type }}">{{ $type->name_type }}</option>
                                @endforeach
                            </select>
                            @error('fk_animal_type')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Deskripsi --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi & Ciri-ciri</label>
                        <textarea name="information" rows="3" required
                                  class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl p-4 focus:ring-2 focus:ring-black outline-none transition resize-none"
                                  placeholder="Contoh: Kucing warna oren, kaki pincang..."></textarea>
                        @error('information')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 3. Upload Foto (MODIFIED) --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Foto Hewan</label>
                        
                        {{-- Input Box --}}
                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <div class="p-2 bg-white rounded-full shadow-sm mb-2 group-hover:scale-110 transition">
                                    <i class="fa-solid fa-camera text-gray-400"></i>
                                </div>
                                <p class="text-xs text-gray-500">Klik untuk upload foto</p>
                            </div>
                            <input type="file" name="photo" class="hidden" accept="image/*" onchange="previewImage(event)">
                        </label>

                        {{-- Preview Container (Shown Below) --}}
                        <div id="previewContainer" class="hidden mt-4">
                            <p class="text-xs font-semibold text-gray-500 mb-2">Preview Foto:</p>
                            <div class="relative w-full h-48 rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                                <img id="previewImg" class="w-full h-full object-cover">
                                {{-- Optional: Remove Button --}}
                                <button type="button" onclick="removeImage()" class="absolute top-2 right-2 bg-white/80 hover:bg-white text-red-500 p-1.5 rounded-full shadow-sm backdrop-blur-sm transition">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>
                        @error('photo')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 4. Lokasi --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Lokasi Penemuan</label>
                        
                        <input type="hidden" name="latitude" id="lat">
                        <input type="hidden" name="longitude" id="lng">

                        <button type="button" onclick="getLocation()" 
                                class="w-full flex items-center justify-center gap-2 py-3 bg-blue-50 text-blue-600 font-bold rounded-xl border border-blue-100 hover:bg-blue-100 transition mb-3">
                            <i class="fa-solid fa-location-crosshairs"></i> Ambil Lokasi Saya
                        </button>
                        
                        <p id="locationStatus" class="text-xs text-gray-400 mb-3 flex items-center">
                            <i class="fa-regular fa-circle mr-1.5 text-[10px]"></i> Belum ada lokasi diambil.
                        </p>

                        <div id="mapContainer" class="hidden w-full h-48 rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                            <iframe id="gmap_canvas" width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src=""></iframe>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-black text-white font-bold rounded-xl shadow-lg hover:bg-gray-900 hover:-translate-y-0.5 transition-all duration-200">
                        Kirim Laporan Sekarang
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
    function previewImage(event) {
        const input = event.target;
        const previewImg = document.getElementById('previewImg');
        const previewContainer = document.getElementById('previewContainer');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden'); // Show the container below
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        const input = document.querySelector('input[name="photo"]');
        const previewContainer = document.getElementById('previewContainer');
        const previewImg = document.getElementById('previewImg');

        input.value = ''; // Clear input
        previewImg.src = ''; // Clear src
        previewContainer.classList.add('hidden'); // Hide container
    }

    function getLocation() {
        const status = document.getElementById('locationStatus');
        const mapContainer = document.getElementById('mapContainer');
        const iframe = document.getElementById('gmap_canvas');
        
        if (!navigator.geolocation) {
            status.innerHTML = '<span class="text-red-500">Browser tidak support Geolocation.</span>';
            return;
        }

        status.innerHTML = '<span class="text-blue-500 animate-pulse">Sedang mengambil koordinat...</span>';

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById('lat').value = lat;
                document.getElementById('lng').value = lng;

                status.innerHTML = `
                    <span class="text-green-600 font-medium flex items-center">
                        <i class="fa-solid fa-check-circle mr-1"></i> 
                        Lokasi terkunci: ${lat.toFixed(5)}, ${lng.toFixed(5)}
                    </span>`;

                // Google Maps Embed
                iframe.src = `https://maps.google.com/maps?q=${lat},${lng}&hl=id&z=15&output=embed`;
                mapContainer.classList.remove('hidden');
            },
            (error) => {
                let msg = 'Gagal mengambil lokasi.';
                if(error.code === 1) msg = 'Izin lokasi ditolak. Mohon izinkan akses lokasi.';
                status.innerHTML = `<span class="text-red-500 flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> ${msg}</span>`;
            }
        );
    }
</script>

@endsection