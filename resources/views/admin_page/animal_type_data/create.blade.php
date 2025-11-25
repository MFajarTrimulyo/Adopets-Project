@extends('layouts.admin-layout')
@section('title', 'Tambah Hewan')
@section('content')
<div class="font-fredoka mt-8">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-medium mb-4">Form Tambah Hewan</h2>
        
        <form action="{{ route('admin.animal-type-data.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Hewan</label>
                    <input type="text" name="name_type" value="{{ old('name_type') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                    @error('name_type')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Foto / Ikon</label>
                    <input type="file" name="foto" class="mt-1 block w-full border border-gray-300 rounded-md p-2 bg-white text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                    @error('foto')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.animal-type-data.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection