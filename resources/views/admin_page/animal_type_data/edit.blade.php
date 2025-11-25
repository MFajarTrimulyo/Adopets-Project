@extends('layouts.admin-layout')
@section('title', 'Edit Hewan')
@section('content')
<div class="font-fredoka mt-8">
    <div class="bg-white p-6 rounded shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-medium">Edit Data: {{ $animal_type->name_type }}</h2>
        </div>
        
        <form action="{{ route('admin.animal-type-data.update', $animal_type->id_animal_type) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan</label>
                    <input type="text" name="name_type" value="{{ old('name_type', $animal_type->name_type) }}" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('name_type')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto / Ikon</label>
                    
                    @if($animal_type->foto)
                        <div class="mb-2">
                            <span class="text-xs text-gray-500 block mb-1">Saat ini:</span>
                            <img src="{{ asset('storage/' . $animal_type->foto) }}" alt="Current Image" class="h-20 w-20 object-cover rounded border border-gray-300">
                        </div>
                    @endif

                    <input type="file" name="foto" class="w-full border border-gray-300 rounded-md p-2 bg-white text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
                    
                    @error('foto')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <a href="{{ route('admin.animal-type-data.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 shadow-sm transition">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection