@extends('layouts.admin-layout')
@section('title', 'Data Pengguna')

@section('content')
<div class="h-auto font-fredoka">
    @if(session('success'))
        <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 shadow-sm rounded-md flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check mr-2 text-xl"></i>
                <span class="block sm:inline font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 mt-8 gap-4">
        <div class="grid grid-cols-1 gap-1 w-auto p-6 text-black bg-white shadow-md rounded-xl border border-gray-100">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Manajemen Pengguna</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola data pengguna dan hak akses (Role).</p>
                </div>
            </div>

            <div class="overflow-visible min-h-[400px]" style="overflow: visible !important;">
                <table id="user-data-tables" class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-l-lg">User</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                            <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-20 rounded-r-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-gray-200 overflow-hidden mr-3 border border-gray-200">
                                            @if($user->photo_profile)
                                                <img src="{{ asset('storage/profile/'.$user->photo_profile) }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="h-full w-full flex items-center justify-center text-gray-500 font-bold">{{ substr($user->name, 0, 1) }}</div>
                                            @endif
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                            <span class="text-xs text-gray-500">{{ $user->username }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm text-gray-700"><i class="fa-regular fa-envelope mr-1 opacity-50"></i> {{ $user->email }}</span>
                                        <span class="text-xs text-gray-500 mt-0.5"><i class="fa-solid fa-phone mr-1 opacity-50"></i> {{ $user->telp_number ?? '-' }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $roleConfig = [
                                            1 => ['bg' => 'bg-purple-50 text-purple-700 border-purple-200', 'icon' => 'fa-crown'],
                                            2 => ['bg' => 'bg-blue-50 text-blue-700 border-blue-200', 'icon' => 'fa-briefcase'],
                                            3 => ['bg' => 'bg-gray-50 text-gray-600 border-gray-200', 'icon' => 'fa-user'],
                                        ];
                                        $current = $roleConfig[$user->fk_role] ?? $roleConfig[3];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $current['bg'] }}">
                                        <i class="fa-solid {{ $current['icon'] }} mr-1.5 opacity-75"></i>
                                        {{ $user->roles->name_role ?? 'User' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right relative">
                                    <div class="relative inline-block text-left">
                                        <button type="button" class="action-dropdown-toggle p-2 rounded-lg text-gray-400 hover:text-gray-900 hover:bg-gray-100 transition focus:outline-none">
                                            <i class="fa-solid fa-ellipsis text-lg"></i>
                                        </button>

                                        <div class="action-dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl z-50 border border-gray-100 origin-top-right">
                                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50 rounded-t-xl">
                                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ubah Role</p>
                                            </div>
                                            <form action="{{ route('admin.user-data.change-role', ['id' => $user->id_user]) }}" method="post" class="p-1">
                                                @csrf 
                                                <button type="submit" name="role_id" value="1" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-700 rounded-lg">Admin</button>
                                                <button type="submit" name="role_id" value="2" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg">Employee</button>
                                                <button type="submit" name="role_id" value="3" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 rounded-lg">User</button>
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
</div>
@endsection