@extends('layouts.admin-layout')
@section('title', 'Dashboard')

@section('content')
<div class="h-auto font-fredoka">
    
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Dashboard Overview</h1>
        <p class="text-gray-500">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 {{ auth()->user()->fk_role == 1 ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-4 mt-4">
        
        {{-- Card 1: Users (ADMIN ONLY) --}}
        @if(auth()->user()->fk_role == 1)
        <div class="p-4 bg-blue-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Total Pengguna</p>
                <p class="text-3xl font-bold">{{ $userCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-regular fa-user"></i>
            </div>
        </div>
        @endif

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
                <p class="text-md font-light opacity-90">Adopsi Berhasil</p>
                <p class="text-3xl font-bold">{{ $adoptionCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-solid fa-paw"></i>
            </div>
        </div>

        {{-- Card 4: Reports --}}
        <div class="p-4 bg-yellow-500 rounded-xl shadow-lg text-white flex items-center justify-between">
            <div>
                <p class="text-md font-light opacity-90">Laporan Masuk</p>
                <p class="text-3xl font-bold">{{ $reportCount }}</p>
            </div>
            <div class="text-4xl opacity-50">
                <i class="fa-regular fa-file-lines"></i>
            </div>
        </div>
    </div>

    {{-- TABLES GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 mt-8 gap-6">
        
        {{-- TABLE 1: RECENT ADOPTIONS --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Adopsi Terbaru</h2>
                <a href="{{ route('admin.adoption-data.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua
                </a>
            </div>
            
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100 text-xs uppercase tracking-wider">
                            <th class="py-3">User</th>
                            <th class="py-3">Hewan</th>
                            <th class="py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600">
                        @foreach ($adoptions as $adoption)
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">
                                <td class="py-3 font-medium text-gray-800">{{ $adoption->users->name }}</td>
                                <td class="py-3">{{ $adoption->animals->name }}</td>
                                <td class="py-3 text-right">
                                    @php
                                        // Colors based on Status ID (Adjust IDs as needed)
                                        $colors = [
                                            4 => 'bg-yellow-100 text-yellow-700', // Pending
                                            5 => 'bg-green-100 text-green-700',  // Approved
                                            6 => 'bg-red-100 text-red-700',      // Rejected
                                            7 => 'bg-blue-100 text-blue-700'     // Completed
                                        ];
                                        $style = $colors[$adoption->statuses->id_status] ?? 'bg-gray-100 text-gray-600';
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $style }}">
                                        {{ $adoption->statuses->name_status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        @if($adoptions->isEmpty())
                            <tr>
                                <td colspan="3" class="py-4 text-center text-gray-400 text-sm">Belum ada data adopsi.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TABLE 2: RECENT REPORTS --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Laporan Terbaru</h2>
                <a href="{{ route('admin.report-data.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100 text-xs uppercase tracking-wider">
                            <th class="py-3">Foto</th>
                            <th class="py-3">Pelapor</th>
                            <th class="py-3">Lokasi</th>
                            <th class="py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600">
                        @foreach ($reports as $report)
                            <tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">
                                <td class="py-3">
                                    <div class="h-8 w-8 rounded-lg overflow-hidden bg-gray-100 border border-gray-200">
                                        {{-- Ensure your storage link is set: php artisan storage:link --}}
                                        <img src="{{ asset('storage/reports/'.$report->photo) }}" 
                                             class="h-full w-full object-cover"
                                             onerror="this.src='https://placehold.co/100?text=No+Img'">
                                    </div>
                                </td>
                                <td class="py-3 font-medium text-gray-800">{{ $report->users->name }}</td>
                                <td class="py-3">
                                    {{-- FIXED GOOGLE MAPS LINK --}}
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($report->location) }}" target="_blank" class="text-blue-500 hover:text-blue-700 text-xs font-medium flex items-center">
                                        <i class="fa-solid fa-map-location-dot mr-1.5"></i> Maps
                                    </a>
                                </td>
                                <td class="py-3 text-right">
                                    @php
                                        $colors = [
                                            8 => 'bg-red-100 text-red-700',    // Waiting
                                            9 => 'bg-orange-100 text-orange-700', // Process
                                            10 => 'bg-green-100 text-green-700'   // Resolved
                                        ];
                                        $style = $colors[$report->statuses->id_status] ?? 'bg-gray-100 text-gray-600';
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $style }}">
                                        {{ $report->statuses->name_status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        @if($reports->isEmpty())
                            <tr>
                                <td colspan="4" class="py-4 text-center text-gray-400 text-sm">Belum ada laporan masuk.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection