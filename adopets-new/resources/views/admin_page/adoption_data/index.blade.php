@extends('layouts.admin-layout')
@section('title', 'Data Adopsi Hewan')
@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4 ">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            <div class="flex justify-between">
                <label class="mb-4 text-xl font-medium">Tabel @yield('title')</label>
                <a href="#" class="flex w-auto px-4  border border-gray-300 bg-blue-500 text-white rounded 
                    justify-content-center items-center
                    hover:bg-blue-700 
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                    transition-colors duration-150 ease-in-out">
                    <span class="text-sm">Tambah Data</span>
                </a>
            </div>
            <table id="adoption-data-tables" class="table w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="text-sm py-2 font-medium">ID_Adoption</th>
                        <th class="text-sm py-2 font-medium">Pelanggan</th>
                        <th class="text-sm py-2 font-medium">Hewan</th>
                        <th class="text-sm py-2 font-medium">Tanggal Diadopsi</th>
                        <th class="text-sm py-2 font-medium">Status</th>
                        <th class="text-sm py-2 font-medium">Catatan</th>
                        <th class="text-sm py-2 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($adoptions as $adoption)
                    <tr class="border-y border-gray-300 font-light">
                        <td class="text-sm py-4 font-medium">{{ $adoption->id_adoption }}</td>
                        <td class="text-sm py-4 font-medium">{{ $adoption->users->name }}</td>
                        <td class="text-sm py-4 font-medium">{{ $adoption->animals->name }}</td>
                        <td class="text-sm py-4 font-medium">{{ $adoption->adoption_date }}</td>
                        <td class="text-sm py-4 font-medium">
                            @if ($adoption->statuses->id_status == 4)
                                <span class="py-2 px-4 bg-green-500 text-white rounded-full">{{ $adoption->statuses->name_status }}</span>
                            @elseif ($adoption->statuses->id_status == 5)
                                <span class="py-2 px-4 bg-yellow-500 text-white rounded-full">{{ $adoption->statuses->name_status }}</span>
                            @elseif ($adoption->statuses->id_status == 6) 
                                <span class="py-2 px-4 bg-red-500 text-white rounded-full">{{ $adoption->statuses->name_status }}</span>
                            @elseif ($adoption->statuses->id_status == 7) 
                                <span class="py-2 px-4 bg-gray-500 text-white rounded-full">{{ $adoption->statuses->name_status }}</span>
                            @endif
                        </td>
                        <td class="text-sm py-4 font-medium">{{ $adoption->description }}</td>
                        <td class="text-sm py-4 font-medium">
                            <div class="relative">
                                <!-- Toggle Button -->
                                <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="action-dropdown-menu absolute right-0 top-10 w-48 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                    <form action="{{ route('admin.adoption-data.change-status', ['id' => $adoption->id_adoption]) }}" method="post">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" name="status_id" value="4" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Pending
                                        </button>
                                        <button type="submit" name="status_id" value="5" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Approved
                                        </button>
                                        <button type="submit" name="status_id" value="6" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Rejected
                                        </button>
                                        <button type="submit" name="status_id" value="7" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Completed
                                        </button>
                                    </form>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Edit Adopsi
                                    </a>
                                    <div class="my-1 border-t border-gray-100"></div>
                                    <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        Delete Adopsi
                                    </a>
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
