<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Reservasi Buku Tamu</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-8">
  <div class="max-w-6xl mx-auto px-4">
    <!-- Header -->
    <div class="text-center mb-10">
      <h1 class="text-4xl font-bold text-gray-800 mb-3">Form Reservasi Buku Tamu</h1>
      <p class="text-gray-600 text-lg">Silakan lengkapi formulir di bawah untuk melakukan reservasi kunjungan</p>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
      <div class="md:flex">
        <!-- Form Section -->
        <div class="md:w-2/3 p-8">
          <form action="{{ route('reservations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Nama Personil -->
            <div class="mb-6">
              <label class="block font-bold text-gray-800 mb-2">Nama Personil</label>
              <div class="relative">
                <i class="fas fa-user absolute left-3 top-3 text-gray-400"></i>
                <input type="text" name="nama_personil" required placeholder="Masukkan nama lengkap"
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              </div>
            </div>

            <!-- Perusahaan -->
            <div class="mb-6">
              <label class="block font-bold text-gray-800 mb-2">Perusahaan Terkait</label>
              <div class="relative">
                <i class="fas fa-building absolute left-3 top-3 text-gray-400"></i>
                <input type="text" name="perusahaan" required placeholder="Nama perusahaan"
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              </div>
            </div>

            <!-- Telepon -->
            <div class="mb-6">
              <label class="block font-bold text-gray-800 mb-2">Nomor Telepon</label>
              <div class="relative">
                <i class="fas fa-phone absolute left-3 top-3 text-gray-400"></i>
                <input type="tel" name="telepon" required placeholder="Contoh: 081234567890"
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              </div>
            </div>

            <!-- Email -->
            <div class="mb-6">
              <label class="block font-bold text-gray-800 mb-2">Email</label>
              <div class="relative">
                <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                <input type="email" name="email" required placeholder="email@contoh.com"
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
              </div>
            </div>
            <!-- Jumlah Personil -->
            <div class="mb-6 relative">
              <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Personil Kunjungan</label>
              <i class="fas fa-users absolute left-3 top-10 text-gray-400"></i>
              <input type="number" id="jumlah-personil" name="jumlah_personil"
                     class="w-full border border-gray-300 rounded-lg pl-10 pr-3 py-2 text-gray-700"
                     min="1" placeholder="Masukkan jumlah personil">
              <div id="personil-warning" class="mt-2 text-red-600 text-sm hidden">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span id="personil-warning-text"></span>
              </div>
            </div>
            <!-- Tanggal & Waktu -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
              <div>
                <label class="block font-bold text-gray-800 mb-2">Tanggal Kunjungan</label>
                <div class="relative">
                  <i class="fas fa-calendar absolute left-3 top-3 text-gray-400"></i>
                  <input type="date" name="tanggal_kunjungan" required
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
              </div>
              <div>
                <label class="block font-bold text-gray-800 mb-2">Waktu Kunjungan</label>
                <div class="relative">
                  <i class="fas fa-clock absolute left-3 top-3 text-gray-400"></i>
                  <input type="time" name="waktu_kunjungan" required
                         class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
              </div>
            </div>

            <!-- Foto -->
            <div class="mb-8">
              <label class="block font-bold text-gray-800 mb-4">Foto Personil</label>
              <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/2">
                  <label class="flex items-center justify-center w-full h-48 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                      <i class="fas fa-camera text-3xl text-gray-400 mb-3"></i>
                      <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk ambil foto</span></p>
                      <p class="text-xs text-gray-500">Gunakan kamera perangkat Anda</p>
                    </div>
                    <input id="foto" name="foto" type="file" class="hidden" accept="image/*" capture="camera">
                  </label>
                  <p class="text-sm text-gray-500 mt-2 ml-1">gambar akan muncul di samping kanan</p>
                </div>

                <div class="md:w-1/2">
                  <div class="w-full h-48 border-2 border-gray-300 rounded-lg bg-gray-50 flex items-center justify-center overflow-hidden" id="previewArea">
                    <div class="text-center text-gray-500" id="previewPlaceholder">
                      <i class="fas fa-image text-4xl mb-2"></i>
                      <p class="text-sm">Preview foto akan muncul di sini</p>
                    </div>
                    <img id="previewImage" class="hidden w-full h-full object-cover">
                  </div>
                </div>
              </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end mt-10">
              <button type="submit"
                      class="px-8 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition flex items-center shadow-md">
                <i class="fas fa-paper-plane mr-2"></i>
                Kirim Reservasi
              </button>
            </div>
          </form>
        </div>

        <!-- Info Section -->
        <div class="md:w-1/3 bg-gradient-to-b from-blue-600 to-indigo-700 p-8 text-white">
          <h2 class="text-2xl font-bold mb-4">Informasi Reservasi</h2>
          <p class="mb-4">Pastikan data Anda benar sebelum mengirimkan formulir.</p>
          <ul class="space-y-3">
            <li><i class="fas fa-check-circle text-green-300 mr-2"></i>Reservasi diproses 1x24 jam</li>
            <li><i class="fas fa-check-circle text-green-300 mr-2"></i>Konfirmasi dikirim via email</li>
            <li><i class="fas fa-check-circle text-green-300 mr-2"></i>Bawa identitas saat kunjungan</li>
          </ul>
          <div class="bg-blue-500 bg-opacity-30 rounded-lg p-4 mt-8">
            <h3 class="font-bold mb-2">Butuh Bantuan?</h3>
            <p class="text-sm">Hubungi admin di <span class="font-semibold">+62 896-8445-1898</span></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS Preview Foto -->
  <script>
    const fotoInput = document.getElementById('foto');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    fotoInput.addEventListener('change', e => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = ev => {
          previewImage.src = ev.target.result;
          previewImage.classList.remove('hidden');
          previewPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>
