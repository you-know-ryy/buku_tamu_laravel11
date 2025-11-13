<!DOCTYPE html>
<html>
  <body>
    <h2>Halo {{ $reservation->nama ?? 'Pengguna' }},</h2>
    <p>Mohon maaf, reservasi kamu pada tanggal <b>{{ $reservation->tanggal_kunjungan }}</b> telah <span style="color:red;">ditolak</span>.</p>

    @if($reason)
        <p>Alasan penolakan: <em>{{ $reason }}</em></p>
    @endif

    <p>Silakan ajukan ulang jika diperlukan.</p>
    <p>Terima kasih.</p>
  </body>
</html>
