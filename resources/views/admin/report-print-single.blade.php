<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan #{{ $report->id }} — SIGAP</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #0f172a;
            background: #fff;
            line-height: 1.5;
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

        .doc-header {
            border-bottom: 3px solid #0F294A;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .doc-header h1 {
            margin: 0;
            font-size: 19px;
            color: #0F294A;
        }

        .doc-header .sub {
            margin: 2px 0 0;
            color: #475569;
            font-size: 11px;
        }

        .ticket-badge {
            background: #0F294A;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #0F294A;
            background: #f1f5f9;
            border-left: 4px solid #0F294A;
            padding: 6px 10px;
            margin: 16px 0 10px;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.info-table th,
        table.info-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 10px;
            text-align: left;
            vertical-align: top;
        }

        table.info-table th {
            width: 28%;
            background: #f8fafc;
            color: #334155;
            font-weight: 600;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-top: 10px;
        }

        .photo-box {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px;
            text-align: center;
            page-break-inside: avoid;
        }

        .photo-box img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
            margin-bottom: 6px;
        }

        .photo-box .caption {
            font-size: 11px;
            font-weight: 600;
            color: #334155;
        }

        .photo-placeholder {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: #64748b;
            border-radius: 4px;
            margin-bottom: 6px;
            font-style: italic;
        }

        .signature {
            margin-top: 28px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .signature-box {
            width: 230px;
            text-align: center;
        }

        .signature-space {
            height: 64px;
        }

        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
            .ticket-badge, .section-title, table.info-table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>

    <div class="doc-header">
        <div>
            <h1>Lembar Detail Pengaduan Warga</h1>
            <div class="sub">
                Platform SIGAP — Kelurahan Mojosongo, Jebres, Surakarta ·
                Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
        <div class="ticket-badge">Tiket #{{ $report->id }}</div>
    </div>

    <div class="section-title">A. Informasi Pengaduan</div>
    <table class="info-table">
        <tr>
            <th>Judul Laporan</th>
            <td><strong>{{ $report->title }}</strong></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $report->category?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td><strong>{{ $report->status_label }}</strong></td>
        </tr>
        <tr>
            <th>Tanggal Masuk</th>
            <td>{{ $report->created_at->format('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Nama Pelapor</th>
            <td>
                {{ $report->user?->name ?? '-' }}
                @if ($report->user?->phone)
                    ({{ $report->user->phone }})
                @endif
            </td>
        </tr>
        <tr>
            <th>Lokasi Kejadian</th>
            <td>
                {{ $report->location }}
                @if ($report->latitude && $report->longitude)
                    <br><small style="color:#475569;">Koordinat: {{ $report->latitude }}, {{ $report->longitude }}</small>
                @endif
            </td>
        </tr>
        <tr>
            <th>Uraian Keluhan</th>
            <td style="white-space: pre-line;">{{ $report->description }}</td>
        </tr>
    </table>

    <div class="section-title">B. Tindak Lanjut & Evaluasi</div>
    <table class="info-table">
        <tr>
            <th>Petugas Penanggung Jawab</th>
            <td>{{ $report->petugas?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Pelaksana Lapangan</th>
            <td>{{ $report->executor_name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Catatan Penanganan</th>
            <td>{{ $report->executor_note ?? ($report->rejection_note ? 'Ditolak: ' . $report->rejection_note : '-') }}</td>
        </tr>
        <tr>
            <th>Penilaian Warga</th>
            <td>
                @if ($report->rating)
                    <strong>{{ $report->rating }} / 5</strong>
                    @if ($report->review)
                        — <em>"{{ $report->review }}"</em>
                    @endif
                @else
                    Belum dinilai
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">C. Dokumentasi Lapangan</div>
    <div class="photo-grid">
        <div class="photo-box">
            @if ($report->photo_before)
                <img src="{{ $report->photo_before_url }}" alt="Foto Sebelum Penanganan">
            @else
                <div class="photo-placeholder">Tidak ada foto awal</div>
            @endif
            <div class="caption">Kondisi Awal (Sebelum Ditangani)</div>
        </div>
        <div class="photo-box">
            @if ($report->photo_after)
                <img src="{{ $report->photo_after_url }}" alt="Foto Sesudah Penanganan">
            @else
                <div class="photo-placeholder">Belum ada foto hasil penanganan</div>
            @endif
            <div class="caption">Kondisi Akhir (Sesudah Ditangani)</div>
        </div>
    </div>

    <div class="signature">
        <div class="signature-box">
            <div>Surakarta, {{ now()->format('d/m/Y') }}</div>
            <div>Admin Kelurahan Mojosongo</div>
            <div class="signature-space"></div>
            <div><strong>{{ auth()->user()->name }}</strong></div>
        </div>
    </div>
</body>
</html>