<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservasi Buku Tamu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    html { scroll-behavior: smooth; }
  </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 text-gray-800">

  <!-- Header -->
  <header class="fixed top-0 left-0 w-full z-50 bg-white/70 backdrop-blur-md shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-blue-700 tracking-tight">Reservasi Buku Tamu</h1>
      <nav class="hidden md:flex space-x-6">
        <a href="#hero" class="text-gray-700 hover:text-blue-700 transition">Beranda</a>
        <a href="#tentang" class="text-gray-700 hover:text-blue-700 transition">Tentang</a>
        <a href="#reservasi" class="text-gray-700 hover:text-blue-700 transition">Reservasi</a>
        <a href="#kontak" class="text-gray-700 hover:text-blue-700 transition">Kontak</a>
        <a href="{{ route('admin.login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Login
        </a>

      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="hero" class="h-screen flex flex-col justify-center items-center text-center px-6 bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
    <h2 class="text-5xl md:text-6xl font-extrabold mb-4 leading-tight animate-fade-in">
      Selamat Datang di <br><span class="text-blue-200">Portal Kunjungan</span>
    </h2>
    <p class="text-lg md:text-xl text-blue-100 max-w-2xl mb-8">
      Lakukan reservasi kunjungan Anda dengan mudah, cepat, dan efisien secara online.
    </p>
    <a href="#reservasi" class="bg-white text-blue-700 font-semibold px-8 py-3 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition">
      Mulai Reservasi
    </a>
  </section>

  <!-- Tentang -->
  <section id="tentang" class="max-w-5xl mx-auto py-24 px-6">
    <div class="text-center mb-10">
      <h3 class="text-3xl font-bold text-gray-800 mb-4">Tentang Sistem Reservasi</h3>
      <div class="w-20 h-1 bg-blue-600 mx-auto rounded-full mb-6"></div>
      <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto">
        Sistem ini dirancang untuk mempermudah proses kunjungan ke instansi atau perusahaan.  
        Pengunjung dapat mengisi data secara online, mengunggah foto, dan memilih waktu kunjungan yang diinginkan dengan proses yang lebih efisien.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8 mt-12">
      <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <div class="text-blue-600 text-4xl mb-4">💻</div>
        <h4 class="text-xl font-semibold mb-2">Online & Praktis</h4>
        <p class="text-gray-600">Isi formulir kunjungan kapan saja tanpa perlu datang langsung.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <div class="text-indigo-600 text-4xl mb-4">⚡</div>
        <h4 class="text-xl font-semibold mb-2">Cepat & Efisien</h4>
        <p class="text-gray-600">Data langsung diproses untuk memastikan waktu kunjungan Anda tercatat.</p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition">
        <div class="text-blue-700 text-4xl mb-4">🔒</div>
        <h4 class="text-xl font-semibold mb-2">Aman & Terpercaya</h4>
        <p class="text-gray-600">Informasi Anda disimpan dengan aman sesuai standar privasi.</p>
      </div>
    </div>
  </section>

  <!-- Reservasi CTA -->
  <section id="reservasi" class="bg-gradient-to-r from-blue-600 to-indigo-700 py-24 text-center text-white px-6">
    <h3 class="text-3xl font-bold mb-4">Reservasi Sekarang</h3>
    <p class="text-blue-100 mb-8 max-w-2xl mx-auto text-lg">
      Isi formulir kunjungan dan dapatkan konfirmasi secara instan melalui email atau WhatsApp.
    </p>
    <a href="{{ url('/test') }}" class="bg-white text-blue-700 font-semibold px-8 py-3 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition">
      Isi Formulir
    </a>
  </section>

  <!-- Kontak / Footer -->
  <footer id="kontak" class="bg-gray-900 text-gray-300 py-12 px-6">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8 text-center md:text-left">
      <div>
        <h4 class="text-lg font-semibold text-white mb-3">Tentang Kami</h4>
        <p class="text-gray-400 text-sm leading-relaxed">
          Sistem Buku Tamu digital untuk mempermudah proses kunjungan dan reservasi tamu secara online.
        </p>
      </div>
      <div>
        <h4 class="text-lg font-semibold text-white mb-3">Navigasi</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#hero" class="hover:text-white transition">Beranda</a></li>
          <li><a href="#tentang" class="hover:text-white transition">Tentang</a></li>
          <li><a href="#reservasi" class="hover:text-white transition">Reservasi</a></li>
          <li><a href="#kontak" class="hover:text-white transition">Kontak</a></li>
         
        </ul>
      </div>
      <div>
        <h4 class="text-lg font-semibold text-white mb-3">Hubungi Kami</h4>
        <p class="text-gray-400 text-sm">📧 yansyahryy@gmail.com</p>
        <p class="text-gray-400 text-sm">📞 +62 896-8445-1898</p>
      </div>
    </div>

    <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500 text-sm">
      © 2025 Sistem Buku Tamu 
    </div>
  </footer>

  <!-- Animasi ringan -->
  <script>
    document.addEventListener("scroll", () => {
      const header = document.querySelector("header");
      if (window.scrollY > 10) {
        header.classList.add("shadow-md");
      } else {
        header.classList.remove("shadow-md");
      }
    });
  </script>

</body>
</html>