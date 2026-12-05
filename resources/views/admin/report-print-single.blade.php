<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan {{ $report->report_code }} — SIGAP</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            margin: 0;
            padding: 24px;
            font-size: 12px;
            line-height: 1.5;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f1f5f9;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 18px;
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
        .doc-header {
            border-bottom: 2px solid #0F294A;
            padding-bottom: 10px;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .doc-header h1 {
            font-size: 18px;
            margin: 0 0 2px;
            color: #0F294A;
        }
        .doc-header .sub {
            color: #4b5563;
            font-size: 11px;
        }
        .ticket-badge {
            font-size: 14px;
            font-weight: 700;
            border: 1.5px solid #0F294A;
            color: #0F294A;
            padding: 4px 10px;
            border-radius: 4px;
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            background: #f3f4f6;
            padding: 6px 10px;
            border-left: 4px solid #0F294A;
            margin: 16px 0 8px;
        }
        table.meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.meta th, table.meta td {
            border: 1px solid #d1d5db;
            padding: 7px 10px;
            text-align: left;
            vertical-align: top;
        }
        table.meta th {
            width: 24%;
            background: #f9fafb;
            color: #374151;
        }
        .desc-box {
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            border-radius: 4px;
            background: #ffffff;
            white-space: pre-line;
        }
        .photos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 8px;
        }
        .photo-card {
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 8px;
            text-align: center;
        }
        .photo-card .label {
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 11px;
            text-transform: uppercase;
            color: #374151;
        }
        .photo-card img {
            max-width: 100%;
            max-height: 230px;
            object-fit: contain;
            border-radius: 2px;
        }
        .no-photo {
            color: #6b7280;
            padding: 40px 10px;
            font-style: italic;
        }
        .sign-row {
            margin-top: 28px;
            display: flex;
            justify-content: flex-end;
        }
        .sign-box {
            width: 220px;
            text-align: center;
        }
        .sign-space {
            height: 64px;
        }

        @media print {
            .toolbar { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span>Klik <strong>Cetak / Simpan PDF</strong> untuk mencetak lembar aduan ini atau menyimpannya sebagai PDF.</span>
        <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="doc-header">
        <div>
            <h1>Lembar Detail Pengaduan Warga</h1>
            <div class="sub">
                Platform SIGAP — Kelurahan Mojosongo, Jebres, Surakarta ·
                Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y H:i') }}
            </div>
        </div>
        <div class="ticket-badge">{{ $report->report_code }}</div>
    </div>

    <div class="section-title">I. Informasi Umum Laporan</div>
    <table class="meta">
        <tr>
            <th>Judul Laporan</th>
            <td colspan="3"><strong>{{ $report->title }}</strong></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $report->category?->name ?? '-' }}</td>
            <th>Status Saat Ini</th>
            <td><strong>{{ $report->status_label }}</strong></td>
        </tr>
        <tr>
            <th>Tanggal Masuk</th>
            <td>{{ $report->created_at->format('d/m/Y H:i') }} WIB</td>
            <th>Terakhir Diperbarui</th>
            <td>{{ $report->updated_at->format('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <th>Nama Pelapor</th>
            <td>{{ $report->user?->name ?? '-' }}</td>
            <th>Kontak Pelapor</th>
            <td>{{ $report->user?->phone ?? $report->user?->email ?? '-' }}</td>
        </tr>
        <tr>
            <th>Lokasi Kejadian</th>
            <td colspan="3">
                {{ $report->location }}
                @if ($report->latitude && $report->longitude)
                    <br><small style="color:#4b5563;">Koordinat: {{ $report->latitude }}, {{ $report->longitude }}</small>
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">II. Uraian Pengaduan</div>
    <div class="desc-box">{{ $report->description }}</div>

    <div class="section-title">III. Tindak Lanjut & Penyelesaian</div>
    <table class="meta">
        <tr>
            <th>Petugas Penanggung Jawab</th>
            <td>{{ $report->petugas?->name ?? '-' }}</td>
            <th>Pelaksana Lapangan</th>
            <td>{{ $report->executor_name ?? '-' }}</td>
        </tr>
        @if ($report->rejection_note)
            <tr>
                <th>Alasan Penolakan</th>
                <td colspan="3">{{ $report->rejection_note }}</td>
            </tr>
        @endif
        <tr>
            <th>Catatan Penanganan</th>
            <td colspan="3">{{ $report->executor_note ?? '-' }}</td>
        </tr>
        <tr>
            <th>Penilaian Warga</th>
            <td colspan="3">
                @if ($report->rating)
                    <strong>{{ $report->rating }} / 5</strong>
                    @if ($report->review)
                        — "{{ $report->review }}"
                    @endif
                @else
                    Belum ada penilaian
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">IV. Dokumentasi Foto</div>
    <div class="photos">
        <div class="photo-card">
            <div class="label">Foto Sebelum Penanganan</div>
            @if ($report->photo_before)
                <img src="{{ $report->photo_before_url }}" alt="Foto sebelum">
            @else
                <div class="no-photo">Tidak ada foto</div>
            @endif
        </div>
        <div class="photo-card">
            <div class="label">Foto Sesudah Penanganan</div>
            @if ($report->photo_after)
                <img src="{{ $report->photo_after_url }}" alt="Foto sesudah">
            @else
                <div class="no-photo">Belum ada foto hasil penanganan</div>
            @endif
        </div>
    </div>

    <div class="sign-row">
        <div class="sign-box">
            <div>Surakarta, {{ now()->format('d/m/Y') }}</div>
            <div>Admin Kelurahan Mojosongo</div>
            <div class="sign-space"></div>
            <div><strong><u>{{ auth()->user()->name }}</u></strong></div>
        </div>
    </div>
</body>
</html>