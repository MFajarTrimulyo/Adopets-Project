@extends('layouts.admin-layout')
@section('title', 'Tambah Hewan')
@section('content')
<div class="font-fredoka mt-8">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-medium mb-4">Form Tambah Hewan</h2>

        <form action="{{ route('admin.animal-data.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Hidden Input to link back to the Report --}}
            @if(isset($report))
                <input type="hidden" name="report_id" value="{{ $report->id_report }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Hewan</label>
                    <input type="text" name="name" value="{{ old('name') }}"  class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                    @error('name')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jenis Hewan</label>
                    <select name="fk_animal_type" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        <option selected disabled class="text-gray-400">Pilih Jenis Hewan</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id_animal_type }}" 
                                {{-- Select if it matches old input OR matches report type (if available) --}}
                                {{ old('fk_animal_type', isset($report) ? $report->fk_animal_type : '') == $type->id_animal_type ? 'selected' : '' }}>
                                {{ $type->name_type }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_animal_type')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Ras</label>
                    <input type="text" name="race" value="{{ old('race', '-')}}" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                    @error('race')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Umur (contoh: 2 Tahun)</label>
                    <input type="text" name="age" value="{{ old('age', '-') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
                    @error('age')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                    <select name="gender" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        <option selected disabled class="text-gray-400">Pilih Jenis Kelamin</option>
                        <option value="jantan" {{ old('gender') == 'jantan' ? 'selected' : '' }}>Jantan</option>
                        <option value="betina" {{ old('gender') == 'betina' ? 'selected' : '' }}>Betina</option>
                    </select>
                    @error('gender')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="fk_status" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        <option disabled class="text-gray-400">Pilih Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id_status }}" 
                                {{ old('fk_status', 1) == $status->id_status ? 'selected' : '' }}>
                                {{ $status->name_status }}
                            </option>
                        @endforeach
                    </select>
                    @error('fk_status')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md p-2">{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Hewan</label>
                @if(isset($report) && $report->photo)
                    <div class="flex items-center gap-4 mb-3 p-3 bg-gray-50 rounded border border-gray-200">
                        <img src="{{ asset('storage/reports/'.$report->photo) }}" class="h-16 w-16 object-cover rounded">
                        <div>
                            <p class="text-xs font-semibold text-gray-700">Gunakan Foto dari Laporan?</p>
                            <p class="text-xs text-gray-500">Biarkan input file kosong jika ingin menggunakan foto ini.</p>
                            <input type="hidden" name="report_photo" value="{{ $report->photo }}">
                        </div>
                    </div>
                @endif
                
                <input
                    type="file"
                    name="foto"
                    class="w-full overflow-hidden rounded-lg border border-gray-300 bg-white text-sm text-gray-500 
                    file:mr-4 file:border-0 file:border-r file:border-gray-200 file:bg-gray-50 
                    file:py-3 file:px-4 file:text-sm file:font-semibold file:text-gray-700 
                    hover:file:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG. Max: 2MB.</p>
                @error('foto')
                <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.animal-data.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection