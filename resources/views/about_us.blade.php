@extends('layouts.user-layout')

@section('title', 'About Us - AdoPets')

@section('content')
<body class="bg-white text-gray-800 overflow-y-auto">

  <!-- BAGIAN 1: MISI KAMI -->
  <section class="max-w-7xl mx-auto py-20 px-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

      <!-- Kolom Gambar -->
      <div class="flex gap-4">
        <!-- Gambar pertama agak ke bawah -->
        <img src="{{ asset('images/cataboutus1.jpg') }}"
             alt="Kucing 1"
             class="w-70 h-120 object-cover rounded-lg shadow-lg mt-20">

        <!-- Gambar kedua agak ke atas -->
        <img src="{{ asset('images/cataboutus2.jpg') }}"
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
      <img src="{{ asset('images/cat1.jpg') }}" class="w-72 h-72 object-cover rounded-lg shadow-md" alt="Kucing 1">
      <img src="{{ asset('images/cat2.jpg') }}" class="w-72 h-72 object-cover rounded-lg shadow-md" alt="Kucing 2">
      <img src="{{ asset('images/cat3.jpg') }}" class="w-72 h-72 object-cover rounded-lg shadow-md" alt="Kucing 3">
    </div>
  </section>

  <!-- BAGIAN 3: FOUNDER ADOPETS -->
  <section class="text-center py-16 bg-gray-50">
    <h2 class="text-3xl font-bold mb-2">Founder Adopets</h2>
    <p class="text-gray-600 mb-10">
      Satu langkah kecil menyelamatkan satu nyawa. Adopets membuktikan bahwa kepedulian bisa mengubah dunia.
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 justify-items-center px-8">
      <img src="{{ asset('images/founder1.jpg') }}" class="w-56 h-65 object-cover rounded-lg shadow-lg" alt="Founder 1">
      <img src="{{ asset('images/founder2.jpeg') }}" class="w-56 h-65 object-cover rounded-lg shadow-lg" alt="Founder 2">
      <img src="{{ asset('images/founder3.jpg') }}" class="w-56 h-65 object-cover rounded-lg shadow-lg" alt="Founder 3">
      <img src="{{ asset('images/founder4.jpg') }}" class="w-56 h-65 object-cover rounded-lg shadow-lg" alt="Founder 4">
    </div>
  </section>

</body>
@endsection
