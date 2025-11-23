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
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <a href="{{ route('admin.animal-type-data.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 shadow-sm transition">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection