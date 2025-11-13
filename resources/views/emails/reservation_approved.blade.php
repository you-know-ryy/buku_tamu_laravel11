<!DOCTYPE html>
<html>
  <body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
      <h2 style="color: #2c3e50;">Halo {{ $reservation->nama_personil ?? 'Pengguna' }},</h2>
      
      <p>Reservasi kamu pada tanggal <b>{{ $reservation->tanggal_kunjungan }}</b> telah <span style="color: green; font-weight: bold;">DISETUJUI</span>.</p>
      
      <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #27ae60; margin: 20px 0;">
        <h3 style="margin-top: 0;">Detail Reservasi:</h3>
        <ul style="list-style: none; padding: 0;">
          <li><strong>Nama:</strong> {{ $reservation->nama_personil }}</li>
          <li><strong>Perusahaan:</strong> {{ $reservation->perusahaan }}</li>
          <li><strong>Tanggal:</strong> {{ $reservation->tanggal_kunjungan }}</li>
          <li><strong>Waktu:</strong> {{ $reservation->waktu_kunjungan }}</li>
          <li><strong>Jumlah Personil:</strong> {{ $reservation->jumlah_personil }}</li>
        </ul>
      </div>

      <p><strong>Berikut adalah QR code untuk keperluan kunjungan kamu:</strong></p>
      <p style="text-align: center;">
        <img src="cid:qr-code-reservasi.png" alt="QR Code" style="width: 250px; height: 250px; border: 2px solid #ddd; padding: 10px;">
      </p>

      <div style="background-color: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0;">
        <p><strong>⚠️ Penting:</strong> Silakan tunjukkan QR code ini atau bawa email ini saat datang ke lokasi.</p>
      </div>

      <p>Jika ada pertanyaan, hubungi kami segera.</p>
      <p style="color: #7f8c8d;">Terima kasih atas kunjungan Anda.</p>

      <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
      <p style="font-size: 12px; color: #95a5a6; text-align: center;">Email ini adalah konfirmasi otomatis. Silakan jangan balas email ini.</p>
    </div>
  </body>
</html>