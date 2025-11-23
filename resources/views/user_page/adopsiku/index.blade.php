@extends('layouts.user-layout')

@section('title', 'Adopsiku - Riwayat Pengajuan')

@section('content')

<div class="max-w-4xl mx-auto my-10 px-4 font-sans">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Adopsiku</h1>
            <p class="text-gray-500 mt-1">Pantau status pengajuan adopsi hewan kesayanganmu.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-black underline">
            Kembali ke Beranda
        </a>
    </div>

    <div class="space-y-4">
        @forelse($adoptions as $adoption)
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col md:flex-row gap-6 items-start md:items-center">
                
                {{-- 1. Animal Image --}}
                <div class="w-full md:w-32 h-32 shrink-0 rounded-xl overflow-hidden bg-gray-100">
                    <img src="{{ asset('storage/'.$adoption->animals->foto) }}" 
                         alt="{{ $adoption->animals->name }}" 
                         class="w-full h-full object-cover">
                </div>

                {{-- 2. Details --}}
                <div class="grow">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start mb-2">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">{{ $adoption->animals->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $adoption->animals->race }} • {{ $adoption->animals->age }}</p>
                        </div>
                        
                        {{-- STATUS BADGE --}}
                        <div class="mt-2 md:mt-0">
                            @php
                                $statusConfig = [
                                    4 => ['bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'label' => 'Menunggu Konfirmasi', 'icon' => 'fa-clock'],
                                    5 => ['bg' => 'bg-green-50 text-green-700 border-green-200', 'label' => 'Disetujui', 'icon' => 'fa-check-circle'],
                                    6 => ['bg' => 'bg-red-50 text-red-700 border-red-200', 'label' => 'Ditolak', 'icon' => 'fa-circle-xmark'],
                                    7 => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'label' => 'Selesai (Diadopsi)', 'icon' => 'fa-house-chimney'],
                                ];
                                $current = $statusConfig[$adoption->statuses->id_status] ?? ['bg' => 'bg-gray-50 text-gray-600', 'label' => 'Unknown', 'icon' => 'fa-question'];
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
                                <p class="text-xs text-gray-400">Diajukan pada</p>
                                <p class="font-medium">{{ \Carbon\Carbon::parse($adoption->created_at)->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 text-gray-400">
                                <i class="fa-solid fa-truck-pickup"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Rencana Jemput</p>
                                <p class="font-medium text-blue-600">
                                    {{ \Carbon\Carbon::parse($adoption->adoption_date)->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            {{-- EMPTY STATE --}}
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100 border-dashed">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 text-gray-300">
                    <i class="fa-solid fa-paw text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Belum ada pengajuan</h3>
                <p class="text-gray-500 max-w-xs mx-auto mt-1 mb-6">Kamu belum pernah mengajukan adopsi hewan apapun.</p>
                <a href="{{ route('home') }}" class="px-6 py-2.5 bg-black text-white rounded-xl text-sm font-bold hover:bg-gray-800 transition">
                    Cari Hewan Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection