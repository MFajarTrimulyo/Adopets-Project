@extends('layouts.admin-layout')
@section('title', 'Data Hewan')

@section('content')
<div class="h-auto font-fredoka">
    @if(session('success'))
        <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm rounded-md flex items-center justify-between" role="alert">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'" class="text-green-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Manajemen Hewan</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola daftar hewan yang tersedia untuk diadopsi.</p>
                </div>
                <a href="{{ route('admin.animal-data.create') }}" class="flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-black transition shadow-lg shadow-gray-900/20 text-sm font-medium">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Hewan
                </a>
            </div>

            <div class="overflow-visible min-h-[400px]" style="overflow: visible !important;">
                <table id="animal-data-tables" class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-l-lg">Hewan</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ras/Umur</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($animals as $animal)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden mr-3 border border-gray-200">
                                            <img src="{{ asset('storage/'.$animal->foto) }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">{{ $animal->name }}</span>
                                            <span class="text-xs text-gray-500">ID: {{ $animal->id_animal }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $animal->animal_types->name_type }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-gray-900">{{ $animal->race }}</span>
                                        <span class="text-xs text-gray-500">{{ $animal->age }} • {{ ucfirst($animal->gender) }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            1 => ['bg' => 'bg-green-50 text-green-700 border-green-200', 'icon' => 'fa-check'],
                                            2 => ['bg' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'icon' => 'fa-clock'],
                                            3 => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'icon' => 'fa-house'],
                                        ];
                                        $current = $statusConfig[$animal->fk_status] ?? $statusConfig[1];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $current['bg'] }}">
                                        <i class="fa-solid {{ $current['icon'] }} mr-1.5 opacity-75"></i>
                                        {{ $animal->statuses->name_status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    <div class="relative inline-block text-left">
                                        <button type="button" class="action-dropdown-toggle p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition focus:outline-none">
                                            <i class="fa-solid fa-ellipsis text-lg"></i>
                                        </button>

                                        <div class="action-dropdown-menu hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl z-50 border border-gray-100 origin-top-right">
                                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 rounded-t-xl">
                                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ubah Status</p>
                                            </div>
                                            <form action="{{ route('admin.animal-data.change-status', ['id' => $animal->id_animal]) }}" method="post" class="p-1">
                                                @csrf 
                                                <button type="submit" name="status_id" value="1" class="flex w-full items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700 rounded-lg"><i class="fa-solid fa-check w-6 opacity-50"></i> Available</button>
                                                <button type="submit" name="status_id" value="2" class="flex w-full items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-yellow-50 hover:text-yellow-700 rounded-lg"><i class="fa-solid fa-clock w-6 opacity-50"></i> Pending</button>
                                                <button type="submit" name="status_id" value="3" class="flex w-full items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg"><i class="fa-solid fa-house w-6 opacity-50"></i> Adopted</button>
                                            </form>

                                            <div class="border-t border-gray-100 my-1"></div>
                                            <div class="p-1">
                                                <a href="{{ route('admin.animal-data.edit', $animal->id_animal) }}" class="flex w-full items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                                                    <i class="fa-regular fa-pen-to-square pl-1 w-6 opacity-50"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.animal-data.destroy', $animal->id_animal) }}" method="POST" onsubmit="return confirm('Hapus data hewan ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="flex w-full items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                                        <i class="fa-regular fa-trash-can w-6 opacity-50"></i> Hapus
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