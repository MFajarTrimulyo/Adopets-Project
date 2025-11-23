@extends('layouts.user-layout')

@section('title', 'Laporanku - Status Pelaporan')

@section('content')

<div class="max-w-4xl mx-auto my-10 px-4 font-sans">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Laporanku</h1>
            <p class="text-gray-500 mt-1">Pantau status penanganan laporan hewan yang Anda ajukan.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-black underline">
            Kembali ke Beranda
        </a>
    </div>

    <div class="space-y-4">
        @forelse($reports as $report)
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col md:flex-row gap-6 items-start md:items-center">
                
                {{-- 1. Report Image --}}
                <div class="w-full md:w-32 h-32 shrink-0 rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                    <img src="{{ asset('storage/reports/'.$report->photo) }}" 
                         alt="Foto Laporan" 
                         class="w-full h-full object-cover">
                </div>

                {{-- 2. Details and Status --}}
                <div class="grow">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-2">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                Laporan #{{ $report->id_report }}
                            </h3>
                            <p class="text-sm text-gray-500">
                                Jenis: {{ $report->animal_types->name_type ?? 'Unknown' }}
                            </p>
                        </div>
                        
                        {{-- STATUS BADGE --}}
                        <div class="mt-2 md:mt-0">
                            @php
                                $statusConfig = [
                                    8 => ['bg' => 'bg-red-50 text-red-700 border-red-200', 'label' => 'Menunggu Tindakan', 'icon' => 'fa-bell'],
                                    9 => ['bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'label' => 'Dalam Penanganan', 'icon' => 'fa-person-running'],
                                    10 => ['bg' => 'bg-green-50 text-green-700 border-green-200', 'label' => 'Selesai', 'icon' => 'fa-check-double'],
                                ];
                                $current = $statusConfig[$report->statuses->id_status] ?? ['bg' => 'bg-gray-50 text-gray-600', 'label' => 'Unknown', 'icon' => 'fa-question'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $current['bg'] }}">
                                <i class="fa-solid {{ $current['icon'] }} mr-2"></i>
                                {{ $current['label'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Meta Data --}}
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center text-gray-600">
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 text-gray-400">
                                <i class="fa-regular fa-calendar"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Dilaporkan pada</p>
                                <p class="font-medium">{{ \Carbon\Carbon::parse($report->reported_at)->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 text-gray-400">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Lokasi</p>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $report->location }}" target="_blank" class="text-blue-600 hover:underline font-medium">
                                    Lihat di Map
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            {{-- EMPTY STATE --}}
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 border-dashed">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 text-gray-300">
                    <i class="fa-solid fa-file-pen text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Belum ada laporan yang Anda ajukan.</h3>
                <p class="text-gray-500 max-w-xs mx-auto mt-1 mb-6">Jika Anda menemukan hewan terlantar, segera laporkan!</p>
                <a href="{{ route('pelaporan') }}" class="px-6 py-2.5 bg-black text-white rounded-xl text-sm font-bold hover:bg-gray-800 transition">
                    Laporkan Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection