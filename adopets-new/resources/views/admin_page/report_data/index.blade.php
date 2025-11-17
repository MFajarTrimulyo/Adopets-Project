@extends('layouts.admin-layout')
@section('title', 'Data Laporan Hewan')
@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4 ">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            <div class="flex justify-between">
                <label class="mb-4 text-xl font-medium">Tabel @yield('title') </label>
                <a href="#" class="flex w-auto px-4  border border-gray-300 bg-blue-500 text-white rounded 
                    justify-content-center items-center
                    hover:bg-blue-700 
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                    transition-colors duration-150 ease-in-out">
                    <span class="text-sm">Tambah Data</span>
                </a>
            </div>
            <table id="report-data-tables" class="table w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="text-sm py-2 font-medium">ID_Laporan</th>
                        <th class="text-sm py-2 font-medium">Foto</th>
                        <th class="text-sm py-2 font-medium">Pelanggan</th>
                        <th class="text-sm py-2 font-medium">Jenis Hewan</th>
                        <th class="text-sm py-2 font-medium">Lokasi</th>
                        <th class="text-sm py-2 font-medium">Tanggal Dilaporkan</th>
                        <th class="text-sm py-2 font-medium">Keterangan</th>
                        <th class="text-sm py-2 font-medium">Status</th>
                        <th class="text-sm py-2 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($reports as $report)
                    <tr class="border-y border-gray-300 font-light">
                        <td class="text-sm py-4 font-medium">{{ $report->id_report }}</td>
                        <td class="text-sm py-4 font-medium">
                                @if ($report->photo)
                                    <img src="{{ asset('storage/' . $report->photo) }}" alt="-" class="w-16 h-16 object-cover rounded-lg">
                                @endif
                            </td>
                        <td class="text-sm py-4 font-medium">{{ $report->users->name }}</td>
                        <td class="text-sm py-4 font-medium">{{ $report->animal_types->name_type }}</td>
                        <td class="text-sm py-4 font-medium">
                            <i class="fa fa-map-location" aria-hidden="true"></i>
                            Lihat Maps
                        </td>
                        <td class="text-sm py-4 font-medium">{{ Date::parse($report->reported_at)->format('d F Y') }}</td>
                        <td class="text-sm py-4 font-medium">{{ $report->information }}</td>
                        <td class="text-sm py-4 font-medium">
                            @if ($report->statuses->id_status == 8)
                                <span class="py-2 px-4 bg-green-500 text-white rounded-full">{{ $report->statuses->name_status }}</span>
                            @elseif ($report->statuses->id_status == 9)
                                <span class="py-2 px-4 bg-yellow-500 text-white rounded-full">{{ $report->statuses->name_status }}</span>
                            @elseif ($report->statuses->id_status == 10) 
                                <span class="py-2 px-4 bg-gray-500 text-white rounded-full">{{ $report->statuses->name_status }}</span>
                            @endif
                        </td>
                        <td class="text-sm py-4 font-medium">
                            <div class="relative">
                                <!-- Toggle Button -->
                                <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="action-dropdown-menu absolute right-0 top-10 w-44 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                    <form action="{{ route('admin.report-data.change-status', ['id' => $report->id_report]) }}" method="post">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" name="status_id" value="8" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Waiting
                                        </button>
                                        <button type="submit" name="status_id" value="9" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status In Progress
                                        </button>
                                        <button type="submit" name="status_id" value="10" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set Status Resolved
                                        </button>
                                    </form>
                                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Edit Laporan
                                        </a>
                                        <div class="my-1 border-t border-gray-100"></div>
                                        <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            Delete Laporan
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
