@extends('layouts.admin-layout')
@section('title', 'Edit Hewan')
@section('content')
<div class="font-fredoka mt-8">
    <div class="bg-white p-6 rounded shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-medium">Edit Data: {{ $animal->name }}</h2>
        </div>
        
        <form action="{{ route('admin.animal-data.update', $animal->id_animal) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan</label>
                    <input type="text" name="name" value="{{ old('name', $animal->name) }}" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('name')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Hewan</label>
                    <select name="fk_animal_type" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($types as $type)
                            <option value="{{ $type->id_animal_type }}" {{ $animal->fk_animal_type == $type->id_animal_type ? 'selected' : '' }}>
                                {{ $type->name_type ?? $type->id_animal_type }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_animal_type')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ras</label>
                    <input type="text" name="race" value="{{ old('race', $animal->race) }}" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('race')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                    <input type="text" name="age" value="{{ old('age', $animal->age) }}" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500" required>
                    @error('age')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="gender" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="jantan" {{ $animal->gender == 'jantan' ? 'selected' : '' }}>Jantan</option>
                        <option value="betina" {{ $animal->gender == 'betina' ? 'selected' : '' }}>Betina</option>
                    </select>
                    @error('gender')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-md p-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $animal->description) }}</textarea>
                @error('description')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Update Foto</label>
                
                <div class="flex items-center gap-4 mb-3">
                    @if($animal->foto)
                        <div class="shrink-0">
                            <img src="{{ asset('storage/'.$animal->foto) }}" class="h-16 w-16 object-cover rounded-full border border-gray-200" alt="Current photo">
                        </div>
                    @endif
                    <div class="w-full">
                        <input 
                            type="file" 
                            name="foto"
                            class="w-full overflow-hidden rounded-lg border border-gray-300 bg-white text-sm text-gray-500 
                            file:mr-4 file:border-0 file:border-r file:border-gray-200 file:bg-gray-50 
                            file:py-3 file:px-4 file:text-sm file:font-semibold file:text-gray-700 
                            hover:file:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                        <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengganti foto.</p>
                        @error('foto')
                            <span class="text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <a href="{{ route('admin.animal-data.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 shadow-sm transition">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection