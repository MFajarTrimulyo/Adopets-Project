<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - AdoPets</title>
  @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/user.js'])
</head>

<body class="bg-white text-gray-800 overflow-y-auto">

  <!-- NAVBAR -->
    <nav class="w-full flex items-center justify-between px-10 py-4">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10">
            <span class="font-bold text-xl">AdoPets</span>
        </div>

        <ul class="hidden md:flex text-right gap-6 text-sm font-medium">
            <li><a href="{{ route('home') }}" class="hover:text-gray-600">Home</a></li>
            <li><a href="{{ route('about.us') }}" class="bg-gray-800 hover:bg-gray-500 text-white rounded-full px-4 py-1">Tentang kami</a></li>
            <li><a href="{{ route('daftar.hewan') }}" class="hover:text-gray-600">Daftar hewan</a></li>
            <li><a href="#" class="hover:text-gray-600">Pelaporan</a></li>
            <li><a href="#" class="hover:text-gray-600">Informasi</a></li>
        </ul>
        <div class="flex gap-3 items-center">
            @guest
                {{-- TAMPILAN UNTUK GUEST (belum login) --}}
                <a href="{{ route('login') }}"
                id="loginBtn"
                class="px-4 py-1 rounded-full border text-sm bg-white text-gray-800 transition-colors duration-300">
                    Log in
                </a>
                <a href="{{ route('register') }}"
                id="signupBtn"
                class="px-4 py-1 rounded-full border text-sm bg-gray-800 text-white transition-colors duration-300 hover:bg-gray-700">
                    Sign up
                </a>
            @endguest

            @auth
                <div class="relative">
                    <!-- FOTO PROFIL -->
                    <button id="profileMenuBtn" class="flex items-center">
                        <span class="text-1xl text-gray-700 mr-2">Hi, {{ Auth::user()->username }}</span>

                        <img src="{{ Auth::user()->photo_profile
                                ? asset('storage/profile/' . Auth::user()->photo_profile)
                                : asset('images/default-user.png') }}"
                            class="w-10 h-10 rounded-full object-cover border cursor-pointer">
                    </button>

                    <!-- DROPDOWN -->
                    <div id="profileMenu"
                        class="hidden absolute right-0 top-full mt-2 w-60 bg-white border border-gray-200 shadow-lg rounded-xl py-3 z-50">

                        <div class="px-4 pb-3 border-b">
                            <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm hover:bg-gray-100">
                            Edit Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

  <!-- BAGIAN 1: MISI KAMI -->
  <section class="max-w-7xl mx-auto py-20 px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

      <!-- Kolom Gambar -->
      <div class="flex gap-4">
        <!-- Gambar pertama agak ke bawah -->
        <img src="/images/cataboutus1.jpg"
             alt="Kucing 1"
             class="w-70 h-120 object-cover rounded-lg shadow-lg mt-20">

        <!-- Gambar kedua agak ke atas -->
        <img src="/images/cataboutus2.jpg"
             alt="Kucing 2"
             class="w-60 h-120 object-cover rounded-lg shadow-lg mt-3">
      </div>

      <!-- Kolom Teks -->
      <div class="leading-relaxed">
        <h2 class="text-3xl font-bold mb-3">Misi Kami</h2>
        <p class="mb-4">
          Adopets hadir sebagai platform adopsi hewan berbasis web yang membantu menghubungkan hewan terlantar
          dengan calon pengadopsi yang penuh kasih. Kami percaya setiap hewan berhak mendapatkan rumah yang aman,
          kasih sayang, dan perawatan layak.
        </p>

        <p class="mb-4">Misi kami adalah:</p>
        <ul class="list-disc pl-6 space-y-2">
          <li>🌿 <b>Meningkatkan kesejahteraan hewan</b> dengan menyediakan sistem adopsi yang mudah, aman, dan transparan.</li>
          <li>💌 <b>Mendukung komunitas penyelamat</b> hewan dengan alat digital untuk mencatat, melacak, dan mengelola proses adopsi.</li>
          <li>💛 <b>Membangun kesadaran masyarakat</b> tentang pentingnya adopsi dibandingkan pembelian hewan.</li>
        </ul>

        <p class="mt-4">
          Melalui AdoPets, kami berkomitmen menciptakan jembatan antara manusia dan hewan untuk masa depan yang lebih penuh kasih karena mereka juga butuh rumah.
        </p>

        <h2 class="text-3xl font-bold mt-8 mb-3">Visi Kami</h2>
        <p>
          Menjadi platform adopsi hewan terpercaya di Indonesia yang tidak hanya mempermudah proses adopsi,
          tetapi juga <b>membangun budaya peduli dan bertanggung jawab terhadap hewan</b>.
        </p>
      </div>
    </div>
  </section>

  <!-- BAGIAN 2: TEMUKAN MAKNA DI BALIK SETIAP ADOPSI -->
  <section class="text-center py-16">
    <h1 class="text-3xl font-bold mb-2">Temukan Makna di Balik Setiap Adopsi</h1>
    <p class="text-gray-600 mb-10">
      Adopets hadir untuk mempertemukan cinta dan kesempatan baru bagi hewan yang membutuhkan.
    </p>

    <div class="flex justify-center gap-4 px-8">
      <img src="/images/cat1.jpg" class="w-72 h-72 object-cover rounded-lg shadow-md">
      <img src="/images/cat2.jpg" class="w-72 h-72 object-cover rounded-lg shadow-md">
      <img src="/images/cat3.jpg" class="w-72 h-72 object-cover rounded-lg shadow-md">
    </div>
  </section>

  <!-- BAGIAN 3: FOUNDER ADOPETS -->
  <section class="text-center py-16 bg-gray-50">
    <h2 class="text-3xl font-bold mb-2">Founder Adopets</h2>
    <p class="text-gray-600 mb-10">
      Satu langkah kecil menyelamatkan satu nyawa. Adopets membuktikan bahwa kepedulian bisa mengubah dunia.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 justify-items-center px-8">
      <img src="/images/founder1.jpg" class="w-56 h-65 object-cover rounded-lg shadow-lg">
      <img src="/images/founder2.jpeg" class="w-56 h-65 object-cover rounded-lg shadow-lg">
      <img src="/images/founder3.jpg" class="w-56 h-65 object-cover rounded-lg shadow-lg">
      <img src="/images/founder4.jpg" class="w-56 h-65 object-cover rounded-lg shadow-lg">
    </div>
  </section>

</body>
</html>
