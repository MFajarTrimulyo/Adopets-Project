@extends('layouts.admin-layout')
@section('title', 'Data Jenis Hewan')
@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4 ">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            <div class="flex justify-between">
                <label class="mb-4 text-xl font-medium">Tabel @yield('title')</label>
                <a href="{{ route('admin.animal-type-data.create') }}" class="flex w-auto px-4  border border-gray-300 bg-blue-500 text-white rounded 
                    justify-content-center items-center
                    hover:bg-blue-700 
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                    transition-colors duration-150 ease-in-out">
                    <span class="text-sm">Tambah Data</span>
                </a>
            </div>
            <table id="animal-type-data-tables" class="table w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="text-sm py-2 font-medium">Nama Jenis Hewan</th>
                        <th class="text-sm py-2 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($animal_types as $animal_type)
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium">{{ $animal_type->name_type }}</td>
                            <td class="text-sm py-4 font-medium">
                                <div class="relative">
                                    <!-- Toggle Button -->
                                    <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                        <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div class="action-dropdown-menu absolute right-52 top-10 w-40 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                        <a href="{{ route('admin.animal-type-data.edit', $animal_type->id_animal_type) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Edit Hewan
                                        </a>
                                        <div class="my-1 border-t border-gray-100"></div>
                                        <form action="{{ route('admin.animal-type-data.destroy', $animal_type->id_animal_type   ) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                Delete Jenis Hewan
                                            </button>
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
@endsection
