@extends('layouts.user-layout')
@section('title', 'Formulir Adopsi - AdoPets')
@section('content')

<div class="font-sans max-w-5xl mx-auto my-10 px-4">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-900 mb-4 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Dashboard
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Formulir Pengajuan Adopsi</h1>
        <p class="text-gray-600 mt-1">Lengkapi data di bawah ini untuk membawa pulang sahabat barumu.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- COL 1: ANIMAL SUMMARY CARD --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden sticky top-10">
                {{-- Animal Image --}}
                <div class="relative h-64 bg-gray-100">
                    <img src="{{ asset('storage/'.$animal->foto) }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h2 class="text-2xl font-extrabold">{{ $animal->name }}</h2>
                        <span class="px-2 py-0.5 bg-white/20 backdrop-blur-md border border-white/30 rounded text-[10px] font-bold uppercase tracking-wider">
                            {{ $animal->animal_types->name_type ?? 'Hewan' }}
                        </span>
                    </div>
                </div>

                {{-- Animal Stats --}}
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b border-gray-100">
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Umur</p>
                            <p class="font-semibold text-gray-800">{{ $animal->age }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Gender</p>
                            <p class="font-semibold text-gray-800">{{ ucfirst($animal->gender) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Ras</p>
                            <p class="font-semibold text-gray-800">{{ $animal->race }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <p class="text-xs text-blue-800 font-semibold mb-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                            Catatan
                        </p>
                        <p class="text-xs text-blue-600 leading-relaxed">
                            Pastikan Anda sudah membaca syarat dan ketentuan adopsi sebelum melanjutkan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- COL 2: THE FORM --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 sm:p-8">
                
                <form action="{{ route('adoption.store') }}" method="POST">
                    @csrf
                    {{-- Hidden Input for Animal ID --}}
                    <input type="hidden" name="fk_animal" value="{{ $animal->id_animal }}">

                    <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-black text-white text-xs">1</span>
                        Data Diri Adopter
                    </h3>

                    {{-- User Data (Pre-filled & Readonly or Editable) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $user->name }}" readonly
                                   class="w-full bg-gray-50 text-gray-500 border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ $user->email }}" readonly
                                   class="w-full bg-gray-50 text-gray-500 border border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon / WA <span class="text-red-500">*</span></label>
                            <input type="text" name="telp_number" value="{{ $user->telp_number }}" required
                                   class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Rencana Jemput <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="adoption_date" required
                                   class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition">
                            <p class="text-[10px] text-gray-400 mt-1">Pilih tanggal dan jam kedatangan Anda.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="address" rows="2" required
                                      class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition">{{ $user->address }}</textarea>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 my-6"></div>

                    <h3 class="text-lg font-bold text-gray-900 mb-5 flex items-center gap-2">
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-black text-white text-xs">2</span>
                        Alasan Adopsi
                    </h3>

                    {{-- Adoption Details --}}
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Mengapa Anda ingin mengadopsi <span class="font-bold">{{ $animal->name }}</span>? <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="4" placeholder="Ceritakan pengalaman Anda memelihara hewan dan alasan memilih hewan ini..." required
                                      class="w-full bg-white border border-gray-300 rounded-xl px-4 py-2.5 focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition"></textarea>
                        </div>

                        <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="flex h-5 items-center">
                                <input id="terms" name="terms" type="checkbox" required class="h-4 w-4 rounded border-gray-300 text-black focus:ring-black">
                            </div>
                            <div class="text-sm">
                                <label for="terms" class="font-medium text-gray-900">Saya menyetujui Syarat & Ketentuan</label>
                                <p class="text-gray-500">Saya berjanji akan merawat hewan ini dengan baik, memberikan tempat tinggal yang layak, dan tidak akan menelantarkannya.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-8 flex items-center justify-end gap-4">
                        <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-8 py-3 rounded-xl bg-gray-900 text-white font-bold shadow-lg shadow-gray-900/20 hover:bg-black hover:-translate-y-0.5 transition-all">
                            Kirim Permohonan
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection