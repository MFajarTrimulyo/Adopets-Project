@extends('layouts.user-layout')
@section('title', 'Daftar Hewan - AdoPets')
@section('content')

<h2 class="text-center text-3xl font-bold mt-10">Temukan Sahabat Barumu</h2>
<p class="text-center text-gray-600 mt-2">Jelajahi hewan-hewan yang siap diadopsi</p>

{{-- FILTER SECTION --}}
<div class="w-full flex justify-center mt-8 px-4">
    <div class="bg-white shadow-lg border border-gray-100 rounded-2xl p-6 w-full max-w-4xl">
        <div class="flex flex-col md:flex-row gap-4">
            
            {{-- 1. SEARCH INPUT --}}
            <div class="w-full md:w-1/3 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="searchInput" placeholder="Cari nama hewan..." 
                       class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl pl-10 pr-4 py-3 focus:ring-2 focus:ring-gray-900 focus:border-transparent outline-none transition placeholder-gray-400">
            </div>

            {{-- 2. CUSTOM DROPDOWN: JENIS HEWAN --}}
            <div class="w-full md:w-1/3 relative group">
                {{-- Hidden Input to store value for JavaScript --}}
                <input type="hidden" id="hewanSelect" value="all">
                
                {{-- The Visible Button --}}
                <button type="button" onclick="toggleCustomDropdown('dropdownListType', 'arrowType')"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 flex justify-between items-center focus:ring-2 focus:ring-gray-900 outline-none transition">
                    <span id="labelType">Semua Jenis</span>
                    <i id="arrowType" class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                </button>

                {{-- The Dropdown List (Hidden by default) --}}
                <div id="dropdownListType" class="hidden absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                    <div onclick="selectOption('hewanSelect', 'all', 'Semua Jenis', 'dropdownListType', 'labelType', 'arrowType')" 
                         class="px-4 py-2.5 hover:bg-gray-50 cursor-pointer text-gray-700 text-sm border-b border-gray-50">
                        Semua Jenis
                    </div>
                    @foreach($groupedAnimals as $type => $animals)
                        <div onclick="selectOption('hewanSelect', '{{ strtolower($type) }}', '{{ ucfirst($type) }}', 'dropdownListType', 'labelType', 'arrowType')" 
                             class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer text-gray-700 text-sm">
                            {{ ucfirst($type) }}
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 3. CUSTOM DROPDOWN: RAS --}}
            <div class="w-full md:w-1/3 relative group">
                {{-- Hidden Input --}}
                <input type="hidden" id="rasSelect" value="all">
                
                {{-- Visible Button --}}
                <button type="button" onclick="toggleCustomDropdown('dropdownListRas', 'arrowRas')"
                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 flex justify-between items-center focus:ring-2 focus:ring-gray-900 outline-none transition">
                    <span id="labelRas">Semua Ras</span>
                    <i id="arrowRas" class="fa-solid fa-chevron-down text-xs text-gray-500 transition-transform duration-200"></i>
                </button>

                {{-- List --}}
                <div id="dropdownListRas" class="hidden absolute z-50 mt-2 w-full bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                    <div onclick="selectOption('rasSelect', 'all', 'Semua Ras', 'dropdownListRas', 'labelRas', 'arrowRas')" 
                         class="px-4 py-2.5 hover:bg-gray-50 cursor-pointer text-gray-700 text-sm border-b border-gray-50">
                        Semua Ras
                    </div>
                    @foreach($allRaces as $race)
                        <div onclick="selectOption('rasSelect', '{{ strtolower($race) }}', '{{ $race }}', 'dropdownListRas', 'labelRas', 'arrowRas')" 
                             class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer text-gray-700 text-sm">
                            {{ $race }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button onclick="applyFilter()" class="px-8 py-3 bg-gray-900 text-white font-semibold rounded-xl hover:bg-black transition shadow-lg hover:shadow-xl active:scale-95 flex items-center gap-2">
                <i class="fa-solid fa-filter"></i> Terapkan Filter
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
                        data-ras="{{ strtolower($item->race) }}"
                        data-nama="{{ strtolower($item->name) }}">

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
                            <li>Menunjukkan kartu identitas (KTP/SIM) ketika penjemputan</li>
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

    function toggleCustomDropdown(listId, arrowId) {
        const list = document.getElementById(listId);
        const arrow = document.getElementById(arrowId);
        
        // Close others first (Optional)
        document.querySelectorAll('[id^="dropdownList"]').forEach(el => {
            if (el.id !== listId) el.classList.add('hidden');
        });

        list.classList.toggle('hidden');
        
        // Rotate Arrow
        if (list.classList.contains('hidden')) {
            arrow.classList.remove('rotate-180');
        } else {
            arrow.classList.add('rotate-180');
        }
    }

    function selectOption(inputId, value, text, listId, labelId, arrowId) {
        // 1. Update Hidden Input Value (used by applyFilter)
        document.getElementById(inputId).value = value;
        
        // 2. Update Visual Label
        document.getElementById(labelId).innerText = text;
        
        // 3. Close Dropdown
        document.getElementById(listId).classList.add('hidden');
        document.getElementById(arrowId).classList.remove('rotate-180');
    }

    // Close dropdowns if clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.relative.group')) {
            document.querySelectorAll('[id^="dropdownList"]').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('[id^="arrow"]').forEach(el => el.classList.remove('rotate-180'));
        }
    });

    function applyFilter() {
        // 1. Get Values
        const searchVal   = document.getElementById('searchInput').value.toLowerCase();
        const selectedType = document.getElementById('hewanSelect').value.toLowerCase();
        const selectedRas  = document.getElementById('rasSelect').value.toLowerCase();
        
        const sections = document.querySelectorAll('.animal-section');
        const cards    = document.querySelectorAll('.animal-card');

        // 2. Filter Individual Cards
        let visibleCount = 0; // Track if we found anything

        cards.forEach(card => {
            const cardName = card.getAttribute('data-nama');
            const cardType = card.getAttribute('data-hewan');
            const cardRas  = card.getAttribute('data-ras');
            
            // LOGIC: Check Name AND Type AND Race
            const nameMatch = cardName.includes(searchVal);
            const typeMatch = (selectedType === 'all' || cardType === selectedType);
            const rasMatch  = (selectedRas === 'all'  || cardRas === selectedRas);

            if (nameMatch && typeMatch && rasMatch) {
                card.style.display = 'block'; 
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // 3. Hide Empty Sections
        // If all cards in a "Kucing" section are hidden, hide the "Kucing" header too.
        sections.forEach(section => {
            // Check if this section has any visible cards
            const visibleCardsInSection = section.querySelectorAll('.animal-card[style="display: block;"]');
            
            // If we haven't filtered yet (initial load), display block is usually empty string in JS
            // So we check if ANY card inside is NOT none.
            let hasVisible = false;
            const sectionCards = section.querySelectorAll('.animal-card');
            sectionCards.forEach(c => {
                if(c.style.display !== 'none') hasVisible = true;
            });

            if (hasVisible) {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        });
    }
    
    // Optional: Allow pressing "Enter" in search box to trigger filter
    document.getElementById('searchInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            applyFilter();
        }
    });
</script>

@endsection