<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Export Reservasi</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #e5e7eb; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9fafb; }
        h2 { color: #1f2937; }
        .info { margin-bottom: 10px; color: #6b7280; font-size: 10px; }
    </style>
</head>
<body>
    <h2>Daftar Reservasi Kunjungan</h2>
    <p class="info">Tanggal Export: {{ now()->format('d M Y H:i:s') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Personil</th>
                <th>Perusahaan</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Jumlah</th>
                <th>Tanggal Kunjungan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $key => $r)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $r->nama_personil ?? '-' }}</td>
                <td>{{ $r->perusahaan ?? '-' }}</td>
                <td>{{ $r->email ?? '-' }}</td>
                <td>{{ $r->telepon ?? '-' }}</td>
                <td>{{ $r->jumlah_personil ?? '-' }}</td>
                <td>{{ $r->tanggal_kunjungan ? \Carbon\Carbon::parse($r->tanggal_kunjungan)->format('d M Y H:i') : '-' }}</td>
                <td>{{ ucfirst($r->status ?? '-') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data reservasi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>