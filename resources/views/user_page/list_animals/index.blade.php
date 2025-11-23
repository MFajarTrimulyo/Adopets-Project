@extends('layouts.user-layout')
@section('title', 'Daftar Hewan - AdoPets')
@section('content')

<h2 class="text-center text-3xl font-bold mt-10">Temukan Sahabat Barumu</h2>
<p class="text-center text-gray-600 mt-2">Jelajahi hewan-hewan yang siap diadopsi</p>

<div class="w-full flex justify-center mt-8 px-4">
    <div class="bg-white shadow-lg border border-gray-100 rounded-2xl p-5 w-full max-w-3xl">
        <div class="flex flex-col sm:flex-row gap-4">
            <select id="hewanSelect" class="w-full sm:w-1/2 border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-800 focus:border-gray-800 outline-none transition">
                <option value="all">Semua Hewan</option>
                @foreach($groupedAnimals as $type => $animals)
                    <option value="{{ strtolower($type) }}">{{ ucfirst($type) }}</option>
                @endforeach
            </select>

            <select id="rasSelect" class="w-full sm:w-1/2 border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-800 focus:border-gray-800 outline-none transition">
                <option value="all">Semua Ras</option>
                @foreach($allRaces as $race)
                    <option value="{{ strtolower($race) }}">{{ $race }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end mt-4">
            <button onclick="applyFilter()" class="px-6 py-2.5 bg-gray-900 text-white font-medium rounded-xl hover:bg-black transition shadow-md active:scale-95">
                Cari Hewan
            </button>
        </div>
    </div>
</div>

<div id="animalContainer" class="pb-20">
    @foreach($groupedAnimals as $type => $items)
        <div class="animal-section mt-12" data-type="{{ strtolower($type) }}">
            
            <div class="flex items-center justify-center gap-4 mb-6">
                <div class="h-px bg-gray-300 w-12"></div>
                <h2 class="text-2xl font-extrabold uppercase tracking-wider text-gray-800">{{ $type }}</h2>
                <div class="h-px bg-gray-300 w-12"></div>
            </div>

            <div class="flex overflow-x-auto gap-6 px-6 pb-8 scrollbar-hide">
                @foreach($items as $item)
                    <div class="animal-card min-w-[280px] w-[280px] bg-white shadow-lg hover:shadow-xl border border-gray-100 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1"
                         data-hewan="{{ strtolower($type) }}"
                         data-ras="{{ strtolower($item->race) }}">

                        <div class="relative h-56 w-full">
                            <img src="{{ asset('storage/'.$item->foto) }}" 
                                 alt="{{ $item->name }}" 
                                 class="w-full h-full object-cover">

                            <div class="absolute top-3 right-3 z-10">
                                @if($item->fk_status == 1)
                                    <span class="bg-green-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm tracking-wider">
                                        AVAILABLE
                                    </span>
                                @elseif($item->fk_status == 2)
                                    <span class="bg-yellow-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm tracking-wider">
                                        BOOKED
                                    </span>
                                @elseif($item->fk_status == 3)
                                    <span class="bg-gray-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm tracking-wider">
                                        ADOPTED
                                    </span>
                                @endif
                            </div>

                            <div class="absolute bottom-0 left-0 w-full h-1/2 bg-linear-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-3 left-4 text-white">
                                <h3 class="text-xl font-bold">{{ $item->name }}</h3>
                                <p class="text-xs opacity-90">{{ $item->race }}</p>
                            </div>
                        </div>
                        
                        <div class="p-5">
                            <div class="flex justify-between items-center text-sm text-gray-600 mb-4">
                                <div class="flex items-center gap-1">
                                    <span class="bg-gray-100 px-2 py-1 rounded-md text-xs font-semibold">
                                        {{ $item->age }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="bg-gray-100 px-2 py-1 rounded-md text-xs font-semibold">
                                        {{ ucfirst($item->gender) }}
                                    </span>
                                </div>
                            </div>

                            @if($item->fk_status == 1)
                                {{-- AVAILABLE --}}
                                <button class="w-full bg-white border-2 border-gray-900 text-gray-900 py-2.5 rounded-xl font-bold text-sm hover:bg-gray-900 hover:text-white transition-colors duration-300"
                                   onclick="openModal(this)"
                                   data-json="{{ json_encode($item) }}"
                                   data-type="{{ ucfirst($type) }}">
                                   Lihat Detail
                                </button>

                            @elseif($item->fk_status == 2)
                                {{-- PENDING --}}
                                <button disabled class="w-full bg-yellow-100 border-2 border-yellow-200 text-yellow-600 py-2.5 rounded-xl font-bold text-sm cursor-not-allowed">
                                    Sedang Dipesan
                                </button>

                            @elseif($item->fk_status == 3)
                                {{-- ADOPTED --}}
                                <button disabled class="w-full bg-gray-100 border-2 border-gray-200 text-gray-400 py-2.5 rounded-xl font-bold text-sm cursor-not-allowed">
                                    Sudah Diadopsi
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

{{-- MODAL --}}
<div id="modalDetail" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">

    <div class="fixed inset-0 bg-gray-900/75 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg font-sans">
                
                <div class="relative h-72 w-full">
                    <img id="modalGambar" src="" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-black/70 via-black/20 to-transparent"></div>
                    
                    <button onclick="closeModal()" class="absolute top-4 right-4 bg-black/30 hover:bg-black/50 text-white rounded-full p-2 backdrop-blur-md transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>

                    <div class="absolute bottom-4 left-5 text-white">
                        <div class="flex items-center gap-2 mb-1">
                            <h2 id="modalNama" class="text-3xl font-extrabold"></h2>
                            <span id="modalTypeBadge" class="px-2 py-0.5 rounded-md bg-white/20 border border-white/30 text-[10px] font-bold uppercase tracking-wider backdrop-blur-sm"></span>
                        </div>
                        <p id="modalRas" class="text-sm font-medium opacity-90"></p>
                    </div>
                </div>

                <div class="px-6 py-6">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 text-center">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Umur</p>
                            <p id="modalAge" class="text-lg font-bold text-gray-800"></p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 text-center">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Gender</p>
                            <p id="modalJk" class="text-lg font-bold text-gray-800"></p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-sm font-bold text-gray-900 mb-2">Tentang Hewan</h3>
                        <p id="modalDeskripsi" class="text-sm text-gray-600 leading-relaxed"></p>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 mb-6">
                        <h3 class="text-xs font-bold text-blue-800 uppercase mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            Syarat Adopsi
                        </h3>
                        <ul class="list-disc list-inside text-xs text-blue-700 space-y-1">
                            <li>Menunjukkan kartu identitas (KTP/SIM)</li>
                            <li>Lingkungan rumah aman dan layak</li>
                            <li>Bersedia disurvey oleh tim AdoPets</li>
                        </ul>
                    </div>

                    <a id="modalAdopsiBtn" href="#" class="block w-full bg-gray-900 text-white text-center py-3.5 rounded-xl font-bold text-sm hover:bg-black shadow-lg shadow-gray-900/20 transition-all active:scale-95">
                        Ajukan Adopsi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(element) {
        const modal = document.getElementById('modalDetail');
        
        let data = {};
        try {
            data = JSON.parse(element.getAttribute('data-json'));
        } catch (e) {
            console.error("Error parsing animal data", e);
            return;
        }
        const typeName = element.getAttribute('data-type');

        document.getElementById('modalGambar').src = "/storage/" + data.foto;
        document.getElementById('modalNama').innerText = data.name;
        document.getElementById('modalAge').innerText = data.age;
        document.getElementById('modalJk').innerText = data.gender.charAt(0).toUpperCase() + data.gender.slice(1);
        document.getElementById('modalRas').innerText = data.race;
        document.getElementById('modalDeskripsi').innerText = data.description;
        document.getElementById('modalTypeBadge').innerText = typeName;
        
        const btnAdopsi = document.getElementById('modalAdopsiBtn');
        
        // Check fk_status for Modal Button
        if (data.fk_status == 1) {
            btnAdopsi.href = "/adopsi/form/" + data.id_animal;
            btnAdopsi.classList.remove('hidden');
        } else {
            btnAdopsi.href = "#";
            btnAdopsi.classList.add('hidden');
        }

        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalDetail').classList.add('hidden');
    }

    function applyFilter() {
        const selectedType = document.getElementById('hewanSelect').value.toLowerCase();
        const selectedRas = document.getElementById('rasSelect').value.toLowerCase();
        
        const sections = document.querySelectorAll('.animal-section');
        const cards = document.querySelectorAll('.animal-card');

        sections.forEach(section => {
            const sectionType = section.getAttribute('data-type');
            section.style.display = (selectedType === 'all' || sectionType === selectedType) ? 'block' : 'none';
        });

        cards.forEach(card => {
            const cardType = card.getAttribute('data-hewan');
            const cardRas = card.getAttribute('data-ras');
            
            let typeMatch = (selectedType === 'all' || cardType === selectedType);
            let rasMatch = (selectedRas === 'all' || cardRas === selectedRas);

            card.style.display = (typeMatch && rasMatch) ? 'block' : 'none';
        });
    }
</script>

@endsection