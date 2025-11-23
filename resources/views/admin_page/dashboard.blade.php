@extends('layouts.admin-layout')
@section('title', 'Dashboard')

@section('content')
<div class="h-auto font-fredoka">
    
    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
        {{-- Card 1: Users --}}
        <div class="p-4 bg-blue-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Total Pengguna</p>
                <p class="text-3xl font-bold">{{ $userCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-regular fa-user"></i>
            </div>
        </div>

        {{-- Card 2: Pets --}}
        <div class="p-4 bg-red-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Total Hewan</p>
                <p class="text-3xl font-bold">{{ $petCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-solid fa-shield-cat"></i>
            </div>
        </div>

        {{-- Card 3: Adoptions --}}
        <div class="p-4 bg-green-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Total Diadopsi</p>
                <p class="text-3xl font-bold">{{ $adoptionCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-solid fa-paw"></i>
            </div>
        </div>

        {{-- Card 4: Reports --}}
        <div class="p-4 bg-yellow-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Total Dilaporkan</p>
                <p class="text-3xl font-bold">{{ $reportCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-regular fa-file-lines"></i>
            </div>
        </div>
    </div>

    {{-- TABLES GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 mt-8 gap-6">
        
        {{-- TABLE 1: ADOPTION --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Tabel Adopsi</h2>
                <a href="{{ route('admin.adoption-data.index') }}" class="text-md text-blue-600 hover:text-blue-800 hover:underline">
                    Lihat Semua
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="dashboard-data-tables w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100 text-xs uppercase tracking-wider">
                            <th class="py-3 font-semibold">User</th>
                            <th class="py-3 font-semibold">Hewan</th>
                            <th class="py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-md text-gray-600">
                        @foreach ($adoptions as $adoption)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                <td class="py-3 font-medium text-gray-800">{{ $adoption->users->name }}</td>
                                <td class="py-3">{{ $adoption->animals->name }}</td>
                                <td class="py-3">
                                    @php
                                        $statusConfig = [
                                            4 => ['bg' => 'bg-yellow-100 text-yellow-700', 'label' => 'Pending'],
                                            5 => ['bg' => 'bg-green-100 text-green-700', 'label' => 'Approved'],
                                            6 => ['bg' => 'bg-red-100 text-red-700', 'label' => 'Rejected'],
                                            7 => ['bg' => 'bg-blue-100 text-blue-700', 'label' => 'Completed'],
                                        ];
                                        $current = $statusConfig[$adoption->statuses->id_status] ?? ['bg' => 'bg-gray-100', 'label' => 'Unknown'];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $current['bg'] }}">
                                        {{ $adoption->statuses->name_status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TABLE 2: REPORT --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Tabel Laporan</h2>
                <a href="{{ route('admin.report-data.index') }}" class="text-md text-blue-600 hover:text-blue-800 hover:underline">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="dashboard-data-tables w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100 text-xs uppercase tracking-wider">
                            <th class="py-3 font-semibold">Foto</th>
                            <th class="py-3 font-semibold">Pelapor</th>
                            <th class="py-3 font-semibold">Lokasi</th>
                            <th class="py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-md text-gray-600">
                        @foreach ($reports as $report)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                <td class="py-3">
                                    <div class="h-8 w-8 rounded overflow-hidden bg-gray-100">
                                        {{-- FIXED: Use $report (singular) and correct path --}}
                                        <img src="{{ asset('storage/reports/'.$report->photo) }}" class="h-full w-full object-cover">
                                    </div>
                                </td>
                                <td class="py-3 font-medium text-gray-800">{{ $report->users->name }}</td>
                                <td class="py-3">
                                    <a href="http://maps.google.com/?q={{ $report->location }}" target="_blank" class="text-blue-500 hover:underline text-xs">
                                        <i class="fa-solid fa-map-pin mr-1"></i> Maps
                                    </a>
                                </td>
                                <td class="py-3">
                                    @php
                                        $statusConfig = [
                                            8 => ['bg' => 'bg-red-100 text-red-700', 'label' => 'Waiting'],
                                            9 => ['bg' => 'bg-yellow-100 text-yellow-700', 'label' => 'In Progress'],
                                            10 => ['bg' => 'bg-green-100 text-green-700', 'label' => 'Resolved'],
                                        ];
                                        $current = $statusConfig[$report->statuses->id_status] ?? ['bg' => 'bg-gray-100', 'label' => 'Unknown'];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $current['bg'] }}">
                                        {{ $report->statuses->name_status }}
                                    </span>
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