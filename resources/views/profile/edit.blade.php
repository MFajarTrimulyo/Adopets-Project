<!DOCTYPE html>
<html lang="en" class="bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - AdoPets</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="w-full flex items-center justify-between px-10 py-4 bg-white shadow-sm">
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8">
                <span class="font-bold text-lg">AdoPets</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-700">Hi, {{ $user->username }}</span>
            <a href="{{ route('home') }}"
               class="text-xs px-3 py-1 rounded-full border border-gray-300 hover:bg-gray-100">
                Kembali ke Home
            </a>
        </div>
    </nav>

    {{-- CONTENT --}}
    <div class="max-w-3xl mx-auto mt-10 mb-16">
        <div class="bg-white shadow-md rounded-2xl p-8">

            <h1 class="text-2xl font-semibold mb-1 text-gray-800">Edit Profil</h1>
            <p class="text-sm text-gray-500 mb-6">
                Perbarui informasi akun kamu di sini.
            </p>

            {{-- ALERT SUKSES --}}
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-2 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ALERT ERROR --}}
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-2 text-sm text-red-700">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="grid grid-cols-1 md:grid-cols-[200px,1fr] gap-8 mt-4">
                @csrf

                {{-- KOLOM KIRI: FOTO PROFIL --}}
                <div class="flex flex-col items-center">
                    <div class="relative">
                        @if (Auth::user()->photo_profile == null)
                            <span class="border text-4xl font-bold text-gray-500 border-gray-200 rounded-full w-32 h-32 flex items-center justify-center">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                        @else
                            <img src="{{ asset('storage/profile/' . Auth::user()->photo_profile) }}"
                            alt="Foto Profil"
                            class="w-32 h-32 rounded-full object-cover border border-gray-300">
                        @endif
                    </div>

                    <p class="mt-3 text-sm text-gray-500 text-center">
                        Foto profil
                    </p>

                    <label class="mt-3 inline-block cursor-pointer text-xs px-4 py-2 rounded-full border border-gray-300 hover:bg-gray-100">
                        Ubah foto
                        <input type="file" name="photo_profile" class="hidden" accept="image/*">
                    </label>

                    <p class="mt-2 text-[11px] text-gray-400 text-center">
                        Format: JPG, PNG. Maks 2MB.
                    </p>
                </div>

                {{-- KOLOM KANAN: FORM --}}
                <div class="space-y-4">

                    {{-- NAMA --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama lengkap
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">
                    </div>

                    {{-- USERNAME + EMAIL --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Username
                            </label>
                            <input type="text"
                                   name="username"
                                   value="{{ old('username', $user->username) }}"
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Email
                            </label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">
                        </div>
                    </div>

                    {{-- NOMOR TELEPON --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon
                        </label>
                        <input type="text"
                               name="telp_number"
                               value="{{ old('telp_number', $user->telp_number) }}"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">
                    </div>

                    {{-- ALAMAT --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat
                        </label>
                        <textarea name="address"
                                  rows="3"
                                  class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">{{ old('address', $user->address) }}</textarea>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="border-t pt-4 mt-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">
                            Ubah Password (opsional)
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">
                                    Password baru
                                </label>
                                <input type="password"
                                       name="password"
                                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm"
                                       placeholder="Biarkan kosong jika tidak ingin mengubah">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">
                                    Konfirmasi password baru
                                </label>
                                <input type="password"
                                       name="password_confirmation"
                                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-500 text-sm">
                            </div>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('home') }}"
                           class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 text-sm rounded-lg bg-gray-800 text-white hover:bg-gray-700">
                            Simpan Perubahan
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</body>
</html>
