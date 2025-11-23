@extends('layouts.admin-layout')
@section('title', 'Data Pengguna')
@section('content')
<div class="h-auto font-fredoka">
    <div class="grid grid-cols-1 mt-8 gap-4 ">
        <div class="grid grid-cols-1 gap-1 w-auto p-4 text-black bg-white shadow-sm rounded">
            <div class="flex justify-between">
                <label class="mb-4 text-xl font-medium">Tabel @yield('title')</label>
                <a href="{{ route('register') }}" class="flex w-auto px-4  border border-gray-300 bg-blue-500 text-white rounded 
                    justify-content-center items-center
                    hover:bg-blue-700 
                    focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                    transition-colors duration-150 ease-in-out">
                    <span class="text-sm">Tambah Data</span>
                </a>
            </div>
            <table id="user-data-tables" class="table w-full">
                <thead>
                    <tr class="text-gray-500">
                        <th class="text-sm py-2 font-medium">ID_User</th>
                        <th class="text-sm py-2 font-medium">Nama</th>
                        <th class="text-sm py-2 font-medium">Email</th>
                        <th class="text-sm py-2 font-medium">Username</th>
                        <th class="text-sm py-2 font-medium">No Telepon</th>
                        <th class="text-sm py-2 font-medium">Address</th>
                        <th class="text-sm py-2 font-medium">Roles</th>
                        <th class="text-sm py-2 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($users as $user)
                    
                    <tr class="border-y border-gray-300 font-light">
                        <td class="text-sm py-4 font-medium">{{ $user->id_user }}</td>
                        <td class="text-sm py-4 font-medium">{{ $user->name }}</td>
                        <td class="text-sm py-4 font-medium">{{ $user->email }}</td>
                        <td class="text-sm py-4 font-medium">{{ $user->username }}</td>
                        <td class="text-sm py-4 font-medium">{{ $user->telp_number }}</td>
                        <td class="text-sm py-4 font-medium">{{ $user->address }}</td>
                        <td class="text-sm py-4 font-medium">
                            <span class="py-2 px-4 bg-blue-700 text-white rounded-full">{{ $user->roles->name_role }}</span>
                        </td>
                        <td class="text-sm py-4 font-medium">
                            <div class="relative">
                                <!-- Toggle Button -->
                                <button class="action-dropdown-toggle p-2 h-8 w-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                                    <i class="fa-solid fa-ellipsis-vertical text-gray-600"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="action-dropdown-menu absolute right-0 top-10 w-40 bg-white shadow-lg rounded-lg py-1 hidden z-10">
                                    <form action="{{ route('admin.user-data.change-role', ['id' => $user->id_user]) }}" method="post">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" name="roles_id" value="1" 
                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set as Admin
                                        </button>
                                        
                                        <button type="submit" name="roles_id" value="2" 
                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set as Petugas
                                        </button>
                                        
                                        <button type="submit" name="roles_id" value="3" 
                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                            Set as User
                                        </button>
                                    </form>
                                    {{-- <a href="" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Edit User
                                    </a> --}}
                                    <div class="my-1 border-t border-gray-100"></div>
                                    <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        Delete User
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
