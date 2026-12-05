<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan Warga — SIGAP</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f1f5f9;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .btn {
            background: #0F294A;
            color: #fff;
            border: 0;
            padding: 8px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
        }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #4b5563; margin-bottom: 14px; }
        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }
        .summary div {
            border: 1px solid #d1d5db;
            padding: 6px 10px;
            border-radius: 4px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th { background: #f3f4f6; }
        .empty { text-align: center; color: #6b7280; padding: 24px; }

        @media print {
            .toolbar { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span>Gunakan tombol Cetak lalu pilih <strong>Simpan sebagai PDF</strong> bila ingin file PDF.</span>
        <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <h1>Rekapitulasi Pengaduan Warga — SIGAP</h1>
    <div class="sub">
        Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}
        @if (! empty($filters['from']) || ! empty($filters['to']))
            · Periode {{ $filters['from'] ?? '...' }} s.d. {{ $filters['to'] ?? '...' }}
        @endif
        @if (! empty($filters['status']))
            · Status: {{ strtoupper($filters['status']) }}
        @endif
    </div>

    <div class="summary">
        <div>Total: <strong>{{ $summary['total'] }}</strong></div>
        <div>Menunggu: <strong>{{ $summary['pending'] }}</strong></div>
        <div>Diproses: <strong>{{ $summary['processing'] }}</strong></div>
        <div>Selesai: <strong>{{ $summary['completed'] }}</strong></div>
        <div>Ditolak: <strong>{{ $summary['rejected'] }}</strong></div>
        <div>Rata-rata rating: <strong>{{ $summary['avg_rating'] ?: '-' }}</strong></div>
    </div>

    @if ($reports->isEmpty())
        <div class="empty">Tidak ada laporan pada filter ini.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>No. Aduan</th>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $report->report_code }}</td>
                        <td>{{ $report->created_at->format('d/m/Y') }}</td>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->category?->name }}</td>
                        <td>{{ $report->user?->name }}</td>
                        <td>{{ $report->location }}</td>
                        <td>{{ $report->status_label }}</td>
                        <td>{{ $report->petugas?->name ?? '-' }}</td>
                        <td>{{ $report->rating ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>