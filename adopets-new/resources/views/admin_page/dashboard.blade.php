@extends('layouts.admin-layout')
@section('title', 'Dashboard')
@section('content')
    <div class="h-auto font-fredoka">
        <div class="grid grid-cols-4 gap-4">
            <div class="grid grid-cols-4 gap-1 w-auto p-4 text-white bg-blue-500 shadow-sm rounded">
                <div class="grid grid-cols-1 col-span-3">
                    <label for="Total Pengguna" class="text-md font-light">Total Pengguna</label>
                    <span class="text-2xl font-medium">12</span>
                </div>
                <div class="text-3xl self-center">
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-1 w-auto p-4 text-white bg-red-500 shadow-sm rounded">
                <div class="grid grid-cols-1 col-span-3">
                    <label for="Total Hewan" class="text-md font-light">Total Hewan</label>
                    <span class="text-2xl font-medium">12</span>
                </div>
                <div class="text-3xl self-center">
                    <i class="fa fa-shield-cat" aria-hidden="true"></i>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-1 w-auto p-4 text-white bg-green-500 shadow-sm rounded">
                <div class="grid grid-cols-1 col-span-3">
                    <label for="Total Diadopsi" class="text-md font-light">Total Diadopsi</label>
                    <span class="text-2xl font-medium">12</span>
                </div>
                <div class="text-3xl self-center">
                    <i class="fa fa-paw" aria-hidden="true"></i>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-1 w-auto p-4 text-white bg-yellow-500 shadow-sm rounded">
                <div class="grid grid-cols-1 col-span-3">
                    <label for="Total Dilaporkan" class="text-md font-light">Total Dilaporkan</label>
                    <span class="text-2xl font-medium">12</span>
                </div>
                <div class="text-3xl self-center">
                    <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 mt-8 gap-4 ">
            <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
                <div class="flex justify-between col-span-3">
                    <label class="mb-4 text-xl font-medium">Tabel Adopsi</label>
                    <a href="" class="flex w-auto h-8 px-4  border border-gray-500 rounded justify-content-center items-center">
                        {{-- <i class="fa fa-list" aria-hidden="true"></i> --}}
                        <span class="text-sm">See All</span>
                    </a>
                </div>
                <table class="table-fixed w-full">
                    <thead>
                        <tr class="border-y border-gray-300 text-gray-500 text-left">
                            <th class="text-sm py-2 font-medium">User</th>
                            <th class="text-sm py-2 font-medium">Nama Hewan</th>
                            <th class="text-sm py-2 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
                <div class="flex justify-between col-span-3">
                    <label class="mb-4 text-xl font-medium">Tabel Laporan</label>
                    <a href="" class="flex w-auto h-8 px-4  border border-gray-500 rounded justify-content-center items-center">
                        {{-- <i class="fa fa-list" aria-hidden="true"></i> --}}
                        <span class="text-sm">See All</span>
                    </a>
                </div>
                <table class="table-fixed w-full">
                    <thead>
                        <tr class="border-y border-gray-300 text-gray-500 text-left">
                            <th class="text-sm py-2 font-medium">Photo</th>
                            <th class="text-sm py-2 font-medium">User</th>
                            <th class="text-sm py-2 font-medium">Jenis Hewan</th>
                            <th class="text-sm py-2 font-medium">Lokasi</th>
                            <th class="text-sm py-2 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium"><img src="" alt=""></td>
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">Malang</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium"><img src="" alt=""></td>
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">Malang</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                        <tr class="border-y border-gray-300 font-light">
                            <td class="text-sm py-4 font-medium"><img src="" alt=""></td>
                            <td class="text-sm py-4 font-medium">Budi</td>
                            <td class="text-sm py-4 font-medium">Kucing</td>
                            <td class="text-sm py-4 font-medium">Malang</td>
                            <td class="text-sm py-4 font-medium">
                                <span class="py-2 px-4 bg-green-300 text-green-700 rounded-full">Pending</span>
                                </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
