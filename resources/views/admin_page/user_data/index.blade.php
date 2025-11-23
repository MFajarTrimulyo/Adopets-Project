@extends('layouts.admin-layout')
@section('title', 'Data Pengguna')

@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-medium">Tabel @yield('title')</h1>
                <a href="{{ route('register') }}" class="flex w-auto px-4 py-2 border border-gray-300 bg-blue-500 text-white rounded hover:bg-blue-700 transition-colors duration-150">
                    <span>Register Akun</span>
                </a>
            </div>

            <div class="overflow-visible min-h-[300px]">
                <table id="user-data-tables" class="min-w-full divide-y divide-gray-200">
                    
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Username</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">No Telepon</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Address</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-bold text-gray-500 uppercase tracking-wider">Roles</th>
                            <th scope="col" class="px-6 py-4 text-right text-sm font-bold text-gray-500 uppercase tracking-wider w-24">Action</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors duration-150 ease-in-out">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->id_user }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->username }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->telp_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 truncate max-w-[150px]">{{ $user->address }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium">
                                    <span class="py-1 px-3 text-sm bg-blue-700 text-white rounded-full">
                                        {{ $user->roles->name_role }}
                                    </span>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                    <div class="relative inline-block text-left dropdown-container">
                                        <button type="button" class="dropdown-trigger p-2 h-9 w-9 rounded-full text-gray-400 hover:text-blue-600 hover:bg-blue-50 flex items-center justify-center transition-all duration-200 focus:outline-none">
                                            <i class="fa-solid fa-ellipsis-vertical text-lg pointer-events-none"></i>
                                        </button>

                                        <div class="dropdown-menu absolute right-0 top-full mt-1 w-48 bg-white shadow-xl rounded-lg py-1 hidden z-50 border border-gray-100 origin-top-right ring-1 ring-gray-400 ring-opacity-5">
                                            <form action="{{ route('admin.user-data.change-role', ['id' => $user->id_user]) }}" method="post">
                                                @csrf @method('POST')
                                                <button type="submit" name="roles_id" value="1" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Admin</button>
                                                <button type="submit" name="roles_id" value="2" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set Petugas</button>
                                                <button type="submit" name="roles_id" value="3" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Set User</button>
                                            </form>
                                            
                                            <div class="my-1 border-t border-gray-100"></div>
                                            
                                            <a href="#" class="group flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 hover:text-red-700">
                                                <i class="fa-regular fa-trash-can mr-3 text-red-400 group-hover:text-red-600"></i> Delete User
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