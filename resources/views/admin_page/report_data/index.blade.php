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
            <table id="report-data-tables" class="table-fixed w-full">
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
                    <tr class="border-y border-gray-300 font-light">
                        <td class="text-sm py-4 font-medium">RPT1000</td>
                        <td class="text-sm py-4 font-medium"></td>
                        <td class="text-sm py-4 font-medium">Udin</td>
                        <td class="text-sm py-4 font-medium">Caty</td>
                        <td class="text-sm py-4 font-medium">
                            <i class="fa fa-map-location" aria-hidden="true"></i>
                            Lihat Maps
                        </td>
                        <td class="text-sm py-4 font-medium">14 November 2025</td>
                        <td class="text-sm py-4 font-medium">Kayaknya Sakit</td>
                        <td class="text-sm py-4 font-medium">
                            <span class="py-2 px-4 bg-gray-500 text-white rounded-full">Complete</span>
                        </td>
                        <td class="text-sm py-4 font-medium">
                            <div class="relative">
                                <!-- Toggle Button -->
                                <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="action-dropdown-menu absolute right-0 top-10 w-40 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Set Status Waiting
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Set Status In Progress
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Set Status Resolved
                                    </a>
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
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
