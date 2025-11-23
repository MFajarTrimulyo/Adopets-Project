@extends('layouts.admin-layout')
@section('title', 'Data Adopsi Hewan')

@section('content')
<div class="h-auto font-fredoka">
    @if(session('success'))
        <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm rounded-md flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check mr-2 text-xl"></i>
                <span class="block sm:inline font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    {{-- SECTION 1: ACTIVE ADOPTIONS --}}
    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Pengajuan Aktif</h1>
                    <p class="text-sm text-gray-500 mt-1">Daftar pengajuan yang perlu ditinjau atau sedang berjalan.</p>
                </div>
            </div>

            <div class="overflow-visible min-h-[200px]" style="overflow: visible !important;">
                <table class="min-w-full divide-y divide-gray-200 mb-8">
                    <thead>
                        <tr class="bg-blue-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider rounded-l-lg">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Pemohon</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Hewan</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Rencana Jemput</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-blue-800 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($activeAdoptions as $adoption)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-medium text-gray-700 bg-gray-100 px-2 py-1 rounded">{{ $adoption->id_adoption }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ $adoption->users->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $adoption->users->telp_number ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $adoption->animals->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($adoption->adoption_date)->format('d M Y') }}</span>
                                        <span class="text-xs text-gray-500 flex items-center mt-0.5">
                                            <i class="fa-regular fa-clock mr-1 text-[10px]"></i>
                                            {{ \Carbon\Carbon::parse($adoption->adoption_date)->format('H:i') }} WIB
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            4 => ['bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'icon' => 'fa-clock'],
                                            5 => ['bg' => 'bg-green-50 text-green-700 border-green-200', 'icon' => 'fa-check'],
                                        ];
                                        $current = $statusConfig[$adoption->statuses->id_status] ?? ['bg' => 'bg-gray-50', 'icon' => 'fa-question'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $current['bg'] }}">
                                        <i class="fa-solid {{ $current['icon'] }} mr-1.5 opacity-75"></i>
                                        {{ $adoption->statuses->name_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    @include('components.adoption-action-button', ['adoption' => $adoption])
                                </td>
                            </tr>
                        @endforeach
                        @if($activeAdoptions->isEmpty())
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 text-sm">Tidak ada pengajuan aktif saat ini.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SECTION 2: HISTORY (RIWAYAT) --}}
    <div class="grid grid-cols-1 mt-8 gap-4 mb-10">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-xl font-semibold text-gray-600">Riwayat Adopsi</h1>
                    <p class="text-sm text-gray-400 mt-1">Data pengajuan yang telah selesai atau dibatalkan.</p>
                </div>
            </div>

            <div class="overflow-visible min-h-[200px]" style="overflow: visible !important;">
                <table id="history-data-tables" class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-l-lg">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemohon</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hewan</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Proses</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Akhir</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($historyAdoptions as $adoption)
                            <tr class="hover:bg-gray-50 transition-colors duration-200 opacity-90">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $adoption->id_adoption }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-700">{{ $adoption->users->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">{{ $adoption->animals->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($adoption->updated_at)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            6 => ['bg' => 'bg-red-50 text-red-700 border-red-200', 'icon' => 'fa-xmark'],
                                            7 => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'icon' => 'fa-flag-checkered'],
                                        ];
                                        $current = $statusConfig[$adoption->statuses->id_status] ?? ['bg' => 'bg-gray-50', 'icon' => 'fa-question'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $current['bg'] }}">
                                        <i class="fa-solid {{ $current['icon'] }} mr-1.5 opacity-75"></i>
                                        {{ $adoption->statuses->name_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    @include('components.adoption-action-button', ['adoption' => $adoption])
                                </td>
                            </tr>
                        @endforeach
                        @if($historyAdoptions->isEmpty())
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400 text-sm">Belum ada riwayat adopsi.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- DETAIL MODAL (Keep same as before) --}}
<div id="adoptionDetailModal" class="fixed inset-0 z-60 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeDetailModal()"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg font-fredoka">
                
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900" id="modal-title">Detail Pengajuan</h3>
                    
                    <div class="flex items-center gap-2">
                        {{-- DELETE BUTTON FORM --}}
                        <form id="deleteForm" method="POST" onsubmit="return confirm('Hapus data ini permanen?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Data">
                                <i class="fa-regular fa-trash-can text-lg"></i>
                            </button>
                        </form>
                        <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 ml-2">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>
                </div>

                <div class="px-6 py-6">
                    <div class="flex gap-4 mb-6">
                        <img id="detailImg" src="" class="w-20 h-20 rounded-lg object-cover border border-gray-200">
                        <div>
                            <h4 id="detailAnimal" class="text-xl font-semibold text-gray-800"></h4>
                            <p class="text-xs text-gray-400 font-mono mt-1 mb-2" id="detailId"></p>
                            
                            <div class="flex flex-col gap-1">
                                <span class="text-xs text-gray-500">Diajukan: <span id="detailSubmitted" class="font-medium text-gray-800"></span></span>
                                <div class="inline-flex items-center bg-blue-50 px-2 py-1 rounded text-xs text-blue-700 font-medium">
                                    <i class="fa-regular fa-calendar-check mr-1.5"></i>
                                    Jemput: <span id="detailPickup" class="ml-1"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                            <p class="text-xs font-medium text-gray-400 uppercase mb-1">Data Pemohon</p>
                            <div class="grid grid-cols-1 gap-1 text-sm">
                                <p><i class="fa-regular fa-user w-6 text-gray-400"></i> <span id="detailUser" class="font-medium text-gray-800"></span></p>
                                <p><i class="fa-regular fa-envelope w-6 text-gray-400"></i> <span id="detailEmail" class="text-gray-600"></span></p>
                                <p><i class="fa-solid fa-phone w-6 text-gray-400"></i> <span id="detailPhone" class="text-gray-600"></span></p>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase mb-1">Alamat Pemohon</p>
                            <p id="detailAddress" class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-100 leading-relaxed"></p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400 uppercase mb-1">Alasan Adopsi</p>
                            <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                                <p id="detailReason" class="text-sm text-gray-700 italic leading-relaxed"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                    <p class="text-xs font-medium text-gray-400 uppercase mb-3 text-center">Tindakan</p>
                    <form id="detailForm" method="POST" class="grid grid-cols-4 gap-2">
                        @csrf
                        <button type="submit" name="status_id" value="6" class="col-span-1 flex flex-col items-center justify-center py-2 rounded-lg border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 transition">
                            <i class="fa-solid fa-xmark text-lg mb-1"></i>
                            <span class="text-[10px] font-medium uppercase">Tolak</span>
                        </button>
                        <button type="submit" name="status_id" value="4" class="col-span-1 flex flex-col items-center justify-center py-2 rounded-lg border border-yellow-200 bg-yellow-50 text-yellow-700 hover:bg-yellow-100 transition">
                            <i class="fa-solid fa-clock text-lg mb-1"></i>
                            <span class="text-[10px] font-medium uppercase">Pending</span>
                        </button>
                        <button type="submit" name="status_id" value="5" class="col-span-1 flex flex-col items-center justify-center py-2 rounded-lg border border-green-200 bg-green-50 text-green-700 hover:bg-green-100 transition">
                            <i class="fa-solid fa-check text-lg mb-1"></i>
                            <span class="text-[10px] font-medium uppercase">Setujui</span>
                        </button>
                        <button type="submit" name="status_id" value="7" class="col-span-1 flex flex-col items-center justify-center py-2 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                            <i class="fa-solid fa-flag-checkered text-lg mb-1"></i>
                            <span class="text-[10px] font-medium uppercase">Selesai</span>
                        </button>
                    </form>
                    <a id="detailWaLink" href="#" target="_blank" class="mt-3 flex items-center justify-center w-full py-2.5 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-black transition">
                        <i class="fa-brands fa-whatsapp mr-2 text-lg"></i> Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openDetailModal(button) {
        const data = JSON.parse(button.getAttribute('data-json'));
        
        document.getElementById('detailId').innerText = '#' + data.id;
        document.getElementById('detailUser').innerText = data.user_name;
        document.getElementById('detailEmail').innerText = data.user_email;
        document.getElementById('detailPhone').innerText = data.user_phone || '-';
        document.getElementById('detailAddress').innerText = data.user_address || 'Alamat tidak tersedia';
        document.getElementById('detailAnimal').innerText = data.animal_name;
        document.getElementById('detailImg').src = "/storage/" + data.animal_img;
        document.getElementById('detailReason').innerText = '"' + data.reason + '"';
        
        document.getElementById('detailPickup').innerText = data.pickup_date;
        document.getElementById('detailSubmitted').innerText = data.submitted_at;

        document.getElementById('detailForm').action = data.action_url;
        document.getElementById('deleteForm').action = data.delete_url;

        let phone = data.user_phone;
        if(phone && phone.startsWith('0')) { phone = '62' + phone.substring(1); }
        const waText = encodeURIComponent(`Halo ${data.user_name}, saya Admin AdoPets mengenai pengajuan adopsi ${data.animal_name}.`);
        document.getElementById('detailWaLink').href = `https://wa.me/${phone}?text=${waText}`;

        document.getElementById('adoptionDetailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('adoptionDetailModal').classList.add('hidden');
    }
</script>
@endsection