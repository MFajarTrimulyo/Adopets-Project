@extends('layouts.admin-layout')
@section('title', 'Laporan Hewan')

@section('content')
<div class="h-auto font-fredoka">
    @if(session('success'))
        <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm rounded-md flex items-center justify-between" role="alert">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'" class="text-green-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- SECTION 1: ACTIVE REPORTS (Waiting / In Progress) --}}
    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Laporan Aktif</h1>
                    <p class="text-sm text-gray-500 mt-1">Laporan yang memerlukan tindakan segera dari petugas.</p>
                </div>
            </div>

            <div class="overflow-visible min-h-[200px]" style="overflow: visible !important;">
                {{-- NOTE: Using a generic class here, or a unique ID if needed --}}
                <table id="report-data-tables" class="min-w-full divide-y divide-gray-200 mb-8">
                    <thead>
                        <tr class="bg-blue-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider rounded-l-lg">Pelapor</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Foto/Lokasi</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-blue-800 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-blue-800 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($activeReports as $report)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ $report->users->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $report->users->email }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded bg-gray-100 overflow-hidden mr-3 border border-gray-200 group relative">
                                            <img src="{{ asset('storage/reports/'.$report->photo) }}" class="h-full w-full object-cover">
                                        </div>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $report->location }}" target="_blank" class="text-xs text-blue-600 hover:underline font-medium">
                                            <i class="fa-solid fa-map-location-dot mr-1"></i> Buka Maps
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($report->reported_at)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            8 => ['bg' => 'bg-red-50 text-red-700 border-red-200', 'icon' => 'fa-bell'],
                                            9 => ['bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'icon' => 'fa-person-running'],
                                        ];
                                        $current = $statusConfig[$report->statuses->id_status] ?? ['bg' => 'bg-gray-50', 'icon' => 'fa-question'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $current['bg'] }}">
                                        <i class="fa-solid {{ $current['icon'] }} mr-1.5 opacity-75"></i>
                                        {{ $report->statuses->name_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 italic">
                                    "{{ Str::limit($report->information, 20) }}"
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    <div class="relative inline-block text-left">
                                        <button type="button" class="action-dropdown-toggle p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition focus:outline-none">
                                            <i class="fa-solid fa-ellipsis text-lg"></i>
                                        </button>
                                        <div class="action-dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl z-50 border border-gray-100 origin-top-right">
                                            @if ($report->fk_status != 10)
                                                <a href="{{ route('admin.animal-data.create-from-report', $report->id_report) }}" 
                                                   class="flex w-full items-center px-4 py-2 text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-t-xl">
                                                    <i class="fa-solid fa-plus-circle w-6"></i> Proses Jadi Hewan
                                                </a>
                                            @endif
                                            
                                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 rounded-t-xl">
                                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Update Status</p>
                                            </div>
                                            
                                            <form action="{{ route('admin.report-data.change-status', ['id' => $report->id_report]) }}" method="post" class="p-1">
                                                @csrf 
                                                <button type="submit" name="status_id" value="8" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 rounded-lg">Waiting</button>
                                                <button type="submit" name="status_id" value="9" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 rounded-lg">In Progress</button>
                                                <button type="submit" name="status_id" value="10" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg">Resolved</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="h-px bg-gray-300 w-full my-6"></div>

    {{-- SECTION 2: HISTORY REPORTS (Resolved) --}}
    <div class="grid grid-cols-1 mt-8 gap-4 mb-10">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-xl font-semibold text-gray-600">Riwayat Laporan</h1>
                    <p class="text-sm text-gray-400 mt-1">Laporan yang sudah diselesaikan dan ditutup.</p>
                </div>
            </div>

            <div class="overflow-visible min-h-[200px]" style="overflow: visible !important;">
                <table id="report-history-tables" class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-l-lg">Pelapor</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto/Lokasi</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($historyReports as $report)
                            <tr class="hover:bg-gray-50 transition-colors duration-200 opacity-90">
                                {{-- 1. Pelapor --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ $report->users->name }}</span>
                                        <span class="text-xs text-gray-500">{{ $report->users->email }}</span>
                                    </div>
                                </td>

                                {{-- 2. Foto/Lokasi --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded bg-gray-100 overflow-hidden mr-3 border border-gray-200 group relative">
                                            {{-- Use asset storage link --}}
                                            <img src="{{ asset('storage/reports/'.$report->photo) }}" class="h-full w-full object-cover">
                                        </div>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $report->location }}" target="_blank" class="text-xs text-blue-600 hover:underline font-medium">
                                            <i class="fa-solid fa-map-location-dot mr-1"></i> Buka Maps
                                        </a>
                                    </div>
                                </td>

                                {{-- 3. Tanggal --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($report->reported_at)->format('d M Y') }}
                                </td>

                                {{-- 4. Status --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-green-50 text-green-700 border-green-200">
                                        <i class="fa-solid fa-check-double mr-1.5 opacity-75"></i>
                                        {{ $report->statuses->name_status }}
                                    </span>
                                </td>

                                {{-- 5. Keterangan --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 italic">
                                    "{{ Str::limit($report->information, 20) }}"
                                </td>

                                {{-- 6. Aksi (DROPDOWN MENU ADDED HERE) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    <div class="relative inline-block text-left">
                                        
                                        {{-- Toggle Button --}}
                                        <button type="button" class="action-dropdown-toggle p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition focus:outline-none">
                                            <i class="fa-solid fa-ellipsis text-lg"></i>
                                        </button>

                                        {{-- Dropdown Menu --}}
                                        <div class="action-dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl z-50 border border-gray-100 origin-top-right">
                                            
                                            {{-- OPTION 1: PROSES JADI HEWAN --}}
                                            <a href="{{ route('admin.animal-data.create-from-report', $report->id_report) }}" 
                                            class="flex w-full items-center px-4 py-2 text-sm text-white bg-green-600 hover:bg-green-700 rounded-t-xl">
                                                <i class="fa-solid fa-plus-circle pl-2 w-5 mr-3"></i> Buat Data Hewan
                                            </a>
                                            
                                            <div class="border-t border-gray-100 my-1"></div>

                                            {{-- OPTION 2: DELETE PERMANENTLY --}}
                                            <div class="p-1">
                                                <form action="{{ route('admin.report-data.destroy', ['id' => $report->id_report]) }}" method="post" onsubmit="return confirm('Hapus permanen laporan ini? Data tidak bisa dikembalikan.')">
                                                    @csrf 
                                                    @method('DELETE')
                                                    <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors">
                                                        <i class="fa-regular fa-trash-can w-5 opacity-50 mr-2"></i> Hapus Permanen
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection