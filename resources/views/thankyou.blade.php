<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Terima Kasih</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="max-w-lg w-full bg-white rounded-xl shadow p-8 text-center">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Terima kasih!</h1>
    <p class="text-gray-600 mb-6">Reservasi Anda telah berhasil dikirim. Silakan tunggu konfirmasi dari admin melalui email.</p>
    <p class="text-sm text-gray-500 mb-6">Anda akan diarahkan kembali ke halaman utama dalam <span id="countdown">5</span> detik.</p>
    <a href="{{ route('home') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded-lg">Kembali ke Halaman Utama</a>
  </div>

  <script>
    (function(){
      let t = 5;
      const el = document.getElementById('countdown');
      const iv = setInterval(() => {
        t -= 1;
        if (el) el.textContent = t;
        if (t <= 0) {
          clearInterval(iv);
          window.location.href = '{{ route('home') }}';
        }
      }, 1000);
    })();
  </script>
</body>
</html>