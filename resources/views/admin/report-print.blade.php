<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Laporan SIGAP</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #0f172a;
            background: #fff;
        }

        .toolbar {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .toolbar button,
        .toolbar a {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #0F294A;
            background: #0F294A;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar a {
            background: #fff;
            color: #0F294A;
        }

        h1 { margin: 0; font-size: 20px; color: #0F294A; }
        .meta { margin: 4px 0 16px; color: #475569; }

        .summary {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }

        .summary div {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 10px;
        }

        .summary strong { display: block; font-size: 18px; }
        .summary span { color: #64748b; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #0F294A; color: #fff; font-size: 11px; }
        tr:nth-child(even) td { background: #f8fafc; }
        tr { page-break-inside: avoid; }

        .empty { padding: 24px; text-align: center; color: #64748b; }

        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>

    <h1>Rekapitulasi Laporan SIGAP</h1>
    <div class="meta">
        Periode:
        {{ !empty($filters['from']) ? \Carbon\Carbon::parse($filters['from'])->format('d/m/Y') : 'awal' }}
        s.d.
        {{ !empty($filters['to']) ? \Carbon\Carbon::parse($filters['to'])->format('d/m/Y') : 'sekarang' }}
        @if (!empty($filters['status']))
            &middot; Status: {{ (new \App\Models\Report(['status' => $filters['status']]))->status_label }}
        @endif
        &middot; Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}
    </div>

    <div class="summary">
        <div><strong>{{ $summary['total'] }}</strong><span>Total laporan</span></div>
        <div><strong>{{ $summary['pending'] }}</strong><span>Menunggu verifikasi</span></div>
        <div><strong>{{ $summary['processing'] }}</strong><span>Diproses</span></div>
        <div><strong>{{ $summary['completed'] }}</strong><span>Selesai</span></div>
        <div><strong>{{ $summary['rejected'] }}</strong><span>Ditolak</span></div>
        <div><strong>{{ $summary['avg_rating'] > 0 ? number_format($summary['avg_rating'], 1) : '-' }}</strong><span>Rating rata-rata</span></div>
    </div>

    @if ($reports->isEmpty())
        <div class="empty">Tidak ada laporan pada periode ini.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tiket</th>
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
                        <td>#{{ $report->id }}</td>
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