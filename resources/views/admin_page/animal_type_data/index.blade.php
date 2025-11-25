@extends('layouts.admin-layout')
@section('title', 'Data Jenis Hewan')

@section('content')
<div class="h-auto font-fredoka">
    
    @if(session('success'))
        <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm rounded-md flex items-center justify-between" role="alert">
            <span class="font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Manajemen Jenis Hewan</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola kategori hewan (Kucing, Anjing, dll).</p>
                </div>
                
                <a href="{{ route('admin.animal-type-data.create') }}" class="flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-black transition shadow-lg shadow-gray-900/20 text-sm font-medium">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Jenis
                </a>
            </div>

            <div class="overflow-visible min-h-[400px]" style="overflow: visible !important;">
                <table id="animal-type-data-tables" class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-l-lg w-20">No</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th> <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Jenis</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Pada</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($animal_types as $type)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($type->foto)
                                        @php
                                            $imagePath = Str::startsWith($type->foto, 'images/') 
                                                        ? asset($type->foto) 
                                                        : asset('storage/' . $type->foto);
                                        @endphp

                                        <img src="{{ $imagePath }}" 
                                            alt="Foto {{ $type->name_type }}" 
                                            class="h-12 w-12 object-cover rounded-md border border-gray-200">
                                    @else
                                        <span class="text-xs text-gray-400">No Image</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                        <i class="fa-solid fa-paw mr-2 opacity-50"></i>
                                        {{ $type->name_type }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($type->created_at)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    <div class="relative inline-block text-left">
                                        <button type="button" class="action-dropdown-toggle p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition focus:outline-none">
                                            <i class="fa-solid fa-ellipsis text-lg"></i>
                                        </button>
                                        <div class="action-dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl z-50 border border-gray-100 origin-top-right">
                                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 rounded-t-xl">
                                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pilihan</p>
                                            </div>
                                            <div class="p-1">
                                                <a href="{{ route('admin.animal-type-data.edit', $type->id_animal_type) }}" class="flex w-full items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors">
                                                    <i class="fa-regular fa-pen-to-square w-5 opacity-50 mr-2"></i> Edit
                                                </a>
                                                <form action="{{ route('admin.animal-type-data.destroy', $type->id_animal_type) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="flex w-full items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors">
                                                        <i class="fa-regular fa-trash-can w-5 opacity-50 mr-2"></i> Hapus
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