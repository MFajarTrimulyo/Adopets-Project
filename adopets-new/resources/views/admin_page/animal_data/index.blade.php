@extends('layouts.admin-layout')
@section('title', 'Data Hewan')
@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4 ">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            <div class="flex justify-between">
                <label class="mb-4 text-xl font-medium">Tabel @yield('title')</label>
                <a href="{{ route('admin.animal-data.create') }}" class="flex w-auto px-4  border border-gray-300 bg-blue-500 text-white rounded 
                    justify-content-center items-center
                    hover:bg-blue-700 
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                    transition-colors duration-150 ease-in-out">
                    <span class="text-sm">Tambah Data</span>
                </a>
            </div>
            <table id="animal-data-tables" class="table w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="text-sm py-2 font-medium">ID_Animal</th>
                        <th class="text-sm py-2 font-medium">Foto</th>
                        <th class="text-sm py-2 font-medium">Nama</th>
                        <th class="text-sm py-2 font-medium">Jenis</th>
                        <th class="text-sm py-2 font-medium">Ras</th>
                        <th class="text-sm py-2 font-medium">Umur</th>
                        <th class="text-sm py-2 font-medium">Jenis Kelamin</th>
                        <th class="text-sm py-2 font-medium">Deskripsi</th>
                        <th class="text-sm py-2 font-medium">Status</th>
                        <th class="text-sm py-2 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($animals as $animal)
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium">{{ $animal->id_animal }}</td>
                            <td class="text-sm py-4 font-medium">
                                @if ($animal->foto)
                                    <img src="{{ asset('storage/' . $animal->foto) }}" alt="-" class="w-16 h-16 object-cover rounded-lg">
                                @endif
                            </td>
                            <td class="text-sm py-4 font-medium">{{ $animal->name }}</td>
                            <td class="text-sm py-4 font-medium">{{ $animal->animal_types->name_type }}</td>
                            <td class="text-sm py-4 font-medium">{{ $animal->race }}</td>
                            <td class="text-sm py-4 font-medium">{{ $animal->age }}</td>
                            <td class="text-sm py-4 font-medium">{{ $animal->gender }}</td>
                            <td class="text-sm py-4 font-medium">{{ Str::limit($animal->description, 50) }}</td>
                            <td class="text-sm py-4 font-medium">
                                @if ($animal->statuses->id_status == 1)
                                    <span class="py-2 px-4 bg-green-500 text-white rounded-full">{{ $animal->statuses->name_status }}</span>
                                @elseif ($animal->statuses->id_status == 2)
                                    <span class="py-2 px-4 bg-yellow-500 text-white rounded-full">{{ $animal->statuses->name_status }}</span>
                                @elseif ($animal->statuses->id_status == 3) 
                                    <span class="py-2 px-4 bg-gray-500 text-white rounded-full">{{ $animal->statuses->name_status }}</span>
                                @endif
                            </td>
                            <td class="text-sm py-4 font-medium">
                                <div class="relative">
                                    <!-- Toggle Button -->
                                    <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                        <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div class="action-dropdown-menu absolute right-0 top-10 w-40 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                        <form action="{{ route('admin.animal-data.change-status', ['id' => $animal->id_animal]) }}" method="post">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" name="status_id" value="1" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Set Status Available
                                            </button>
                                            <button type="submit" name="status_id" value="2" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Set Status Pending
                                            </button>
                                            <button type="submit" name="status_id" value="3" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Set Status Adopted
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.animal-data.edit', $animal->id_animal) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Edit Hewan
                                        </a>
                                        <div class="my-1 border-t border-gray-100"></div>
                                        <form action="{{ route('admin.animal-data.destroy', $animal->id_animal) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                Delete Hewan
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
