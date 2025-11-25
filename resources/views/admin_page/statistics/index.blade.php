@extends('layouts.admin-layout')
@section('title', 'Laporan Statistik')

@section('content')
<div class="h-auto font-fredoka">
    
    <div class="flex justify-between items-center mt-8 mb-6 print:hidden">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Laporan Statistik & Monitoring</h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan data keseluruhan sistem AdoPets.</p>
        </div>
        <button onclick="window.print()" class="flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-black transition shadow-lg shadow-gray-900/20 text-sm font-medium">
            <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="hidden print:block mb-8 text-center border-b pb-4">
        <h1 class="text-3xl font-bold text-black">AdoPets - Laporan Statistik</h1>
        <p class="text-gray-600">Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="grid grid-cols-1 gap-6">

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-medium text-gray-800 mb-4 border-b border-gray-200 pb-2">Data Pengguna</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <div class="p-3 rounded-full bg-blue-200 text-blue-700 mr-4">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total User Terdaftar</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $users_count }}</p>
                    </div>
                </div>
                <div class="flex items-center p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                    <div class="p-3 rounded-full bg-indigo-200 text-indigo-700 mr-4">
                        <i class="fa-solid fa-user-shield text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Petugas</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $petugas_count }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-medium text-gray-800 mb-4 border-b border-gray-200 pb-2">Status Hewan</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Hewan Masuk</span>
                        <span class="font-bold text-gray-800">{{ $animals_total }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600"><i class="fa-solid fa-check-circle mr-2"></i>Berhasil Diadopsi</span>
                        <span class="font-bold text-green-700">{{ $animals_adopted }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-500"><i class="fa-solid fa-paw mr-2"></i>Siap Adopsi</span>
                        <span class="font-bold text-orange-600">{{ $animals_available }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-medium text-gray-800 mb-4 border-b border-gray-200 pb-2">Permintaan Adopsi</h3>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="p-3 bg-yellow-50 rounded-lg border border-yellow-100">
                        <p class="text-xs text-yellow-700 mb-1">Menunggu</p>
                        <p class="text-xl font-bold text-yellow-800">{{ $adoptions_pending }}</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg border border-green-100">
                        <p class="text-xs text-green-700 mb-1">Disetujui</p>
                        <p class="text-xl font-bold text-green-800">{{ $adoptions_approved }}</p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-lg border border-red-100">
                        <p class="text-xs text-red-700 mb-1">Ditolak</p>
                        <p class="text-xl font-bold text-red-800">{{ $adoptions_rejected }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-medium text-gray-800 mb-4 border-b border-gray-200 pb-2">Laporan Hewan Liar</h3>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                        <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Laporan Masuk</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $reports_total }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Diselesaikan</p>
                    <p class="text-xl font-bold text-green-600">{{ $reports_resolved }} <span class="text-xs font-normal text-gray-400">/ {{ $reports_total }}</span></p>
                </div>
            </div>
            
            <div class="w-full bg-gray-200 rounded-full h-2.5 mt-4">
                @php 
                    $percent = $reports_total > 0 ? ($reports_resolved / $reports_total) * 100 : 0; 
                @endphp
                <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
            </div>
        </div>

    </div>

    <div class="hidden print:block mt-8 text-center text-sm text-gray-400">
        <p>AdoPets System Report - Generated Automatically</p>
    </div>
</div>

{{-- CSS KHUSUS PRINT --}}
<style>
    @media print {
        /* Hide Sidebar, Navbar, and Buttons */
        nav, aside, header, .action-dropdown-menu, button, .no-print {
            display: none !important;
        }
        
        /* Reset margins/background for white paper look */
        body, .bg-gray-100 {
            background-color: white !important;
            margin: 0;
            padding: 0;
        }

        /* Ensure cards look good on paper */
        .bg-white {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        /* Expand layout to full width */
        .grid {
            display: block !important;
        }
        .grid > div {
            margin-bottom: 20px;
            width: 100%;
        }
    }
</style>
@endsection