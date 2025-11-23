@extends('layouts.admin-layout')
@section('title', 'Data Adopsi Hewan')

@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-medium">Tabel @yield('title')</h1>
                <a href="#" class="flex w-auto px-4 py-2 border border-gray-300 bg-blue-500 text-white rounded hover:bg-blue-700 transition-colors duration-150">
                    <span>Tambah Data</span>
                </a>
            </div>

            <div class="overflow-visible min-h-[300px]">
                <table id="adoption-data-tables" class="min-w-full divide-y divide-gray-200">
                    
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Hewan</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Catatan</th>
                            <th scope="col" class="px-6 py-4 text-right text-sm font-bold text-gray-500 uppercase tracking-wider w-24">Action</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($adoptions as $adoption)
                            <tr class="hover:bg-gray-50 transition-colors duration-150 ease-in-out">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $adoption->id_adoption }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $adoption->users->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $adoption->animals->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $adoption->adoption_date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium">
                                    @php
                                        $statusClass = match($adoption->statuses->id_status) {
                                            4 => 'bg-green-500', // Pending (example color)
                                            5 => 'bg-yellow-500', // Approved
                                            6 => 'bg-red-500', // Rejected
                                            7 => 'bg-gray-500', // Completed
                                            default => 'bg-gray-500'
                                        };
                                    @endphp
                                    <span class="py-1 px-3 text-xs text-white rounded-full {{ $statusClass }}">
                                        {{ $adoption->statuses->name_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ Str::limit($adoption->description, 20) }}</td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                    <div class="relative inline-block text-left dropdown-container">
                                        <button type="button" class="dropdown-trigger p-2 h-9 w-9 rounded-full text-gray-400 hover:text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all duration-200 focus:outline-none">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg pointer-events-none"></i>
                                        </button>

                                        <div class="dropdown-menu absolute right-0 top-full mt-1 w-48 bg-white shadow-xl rounded-lg py-1 hidden z-50 border border-gray-100 origin-top-right ring-1 ring-gray-400 ring-opacity-5">
                                            <!-- Status Actions -->
                                            <form action="{{ route('admin.adoption-data.change-status', ['id' => $adoption->id_adoption]) }}" method="post">
                                                @csrf @method('POST')
                                                <button type="submit" name="status_id" value="4" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Pending</button>
                                                <button type="submit" name="status_id" value="5" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Approved</button>
                                                <button type="submit" name="status_id" value="6" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Rejected</button>
                                                <button type="submit" name="status_id" value="7" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Completed</button>
                                            </form>
                                            
                                            <div class="my-1 border-t border-gray-100"></div>
                                            
                                            <a href="#" class="group flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700">
                                                <i class="fa-regular fa-pen-to-square mr-3 text-gray-400 group-hover:text-blue-500"></i> Edit
                                            </a>
                                            <a href="#" class="group flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700">
                                                <i class="fa-regular fa-trash-can mr-3 text-red-400 group-hover:text-red-600"></i> Delete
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
</div>
@endsection