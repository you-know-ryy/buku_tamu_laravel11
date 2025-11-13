<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Reservasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .container {
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 5px;
            font-size: 18px;
        }
        .date-info {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead tr {
            background-color: #e5e7eb;
        }
        th {
            border: 1px solid #d1d5db;
            padding: 10px;
            text-align: left;
            font-weight: 600;
            color: #1f2937;
        }
        td {
            border: 1px solid #d1d5db;
            padding: 8px;
            color: #374151;
        }
        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .empty-row td {
            text-align: center;
            color: #9ca3af;
            font-style: italic;
        }
        .status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 500;
        }
        .status-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-disetujui {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-ditolak {
            background-color: #fee2e2;
            color: #7f1d1d;
        }
        .status-berkunjung {
            background-color: #dbeafe;
            color: #0c2d6b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Daftar Reservasi Kunjungan</h2>
        <div class="date-info">Tanggal Export: {{ now()->format('d M Y H:i:s') }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 15%;">Nama</th>
                    <th style="width: 15%;">Perusahaan</th>
                    <th style="width: 15%;">Email</th>
                    <th style="width: 12%;">Telepon</th>
                    <th style="width: 8%;">Jumlah</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 10%;">Waktu</th>
                    <th style="width: 12%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $key => $r)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $r->nama_personil ?? $r->nama ?? '-' }}</td>
                        <td>{{ $r->perusahaan ?? $r->instansi ?? '-' }}</td>
                        <td>{{ $r->email ?? '-' }}</td>
                        <td>{{ $r->telepon ?? '-' }}</td>
                        <td style="text-align: center;">{{ $r->jumlah_personil ?? $r->jumlah ?? '-' }}</td>
                        <td>{{ $r->tanggal_kunjungan ? \Carbon\Carbon::parse($r->tanggal_kunjungan)->format('d M Y') : '-' }}</td>
                        <td>{{ $r->waktu_kunjungan ?? $r->waktu ?? '-' }}</td>
                        <td>
                            <span class="status status-{{ $r->status ?? 'menunggu' }}">
                                {{ ucfirst(str_replace('_', ' ', $r->status ?? '-')) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="9">Tidak ada data reservasi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>