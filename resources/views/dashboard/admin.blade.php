@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
<style>
    .chart-box { position: relative; height: 280px; }
    #overview-map { height: 390px; border-radius: .65rem; z-index: 1; }
    .map-legend-dot {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        margin-right: 4px;
    }
    .report-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: .5rem;
        display: block;
    }
    .report-summary {
        display: flex;
        flex-direction: column;
        gap: .35rem;
        min-width: 0;
    }
    .report-desc {
        font-size: .85rem;
        color: #475569;
    }
    @media (max-width: 767.98px) {
        #overview-map { height: 270px; }
        .chart-box { height: 230px; }
        .verification-table thead { display: none; }
        .verification-table,
        .verification-table tbody,
        .verification-table tr,
        .verification-table td {
            display: block;
            width: 100%;
        }
        .verification-table tr {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .verification-table td {
            padding: .35rem 0;
            border: 0;
            text-align: left !important;
            white-space: normal !important;
        }
        .verification-table td.report-photo-cell .report-thumb {
            width: 100%;
            height: 180px;
        }
        .verification-table td:last-child {
            display: flex;
            flex-wrap: wrap;
            gap: .45rem;
            padding-top: .65rem;
        }
        .verification-table td:last-child .btn,
        .verification-table td:last-child > span {
            flex: 1 1 auto;
        }
        .verification-table td:last-child > span .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $fallbackPhoto = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360"><rect width="600" height="360" fill="#e2e8f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="Arial, sans-serif" font-size="18">Foto tidak tersedia</text></svg>');
@endphp

<h4 class="fw-bold mb-3"><i class="fa-solid fa-chart-line me-2 text-primary"></i>Dashboard Admin Kelurahan</h4>

<div id="dashboard-json-data" hidden
     data-map-reports="{{ json_encode($mapReports, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
     data-chart="{{ json_encode($chart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"></div>

{{-- KPI --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100">
            <div class="card-body">
                <div class="text-muted small">Total Laporan</div>
                <div class="h3 fw-bold mb-0">{{ $kpi['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100 border-start border-4 border-warning">
            <div class="card-body">
                <div class="text-muted small">Menunggu Verifikasi</div>
                <div class="h3 fw-bold mb-0 text-warning">{{ $kpi['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small">Sedang Diproses</div>
                <div class="h3 fw-bold mb-0 text-primary">{{ $kpi['processing'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small">Selesai</div>
                <div class="h3 fw-bold mb-0 text-success">{{ $kpi['completed'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100 border-start border-4 border-danger">
            <div class="card-body">
                <div class="text-muted small">Ditolak</div>
                <div class="h3 fw-bold mb-0 text-danger">{{ $kpi['rejected'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card stat-card text-center h-100">
            <div class="card-body">
                <div class="text-muted small">Rating Rata-rata</div>
                <div class="h3 fw-bold mb-0 text-warning">
                    <i class="fa-solid fa-star"></i> {{ $kpi['avg_rating'] > 0 ? number_format($kpi['avg_rating'], 1) : '-' }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Peta Sebaran Aduan Wilayah --}}
<div class="card stat-card mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="fw-bold">
            <i class="fa-solid fa-map-location-dot me-1 text-danger"></i>Peta Sebaran Aduan Wilayah
            <span class="badge text-bg-light border text-dark ms-1" id="map-visible-count">{{ $mapReports->count() }} titik</span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <select id="map-status-filter" class="form-select form-select-sm" style="width: auto;">
                <option value="all">Semua Status</option>
                <option value="pending">Menunggu Verifikasi</option>
                <option value="processing">Sedang Diproses</option>
                <option value="completed">Selesai</option>
                <option value="rejected">Ditolak</option>
            </select>
        </div>
    </div>
    <div class="card-body">
        <div id="overview-map"></div>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 small text-muted">
            <div class="d-flex flex-wrap gap-3">
                <span><span class="map-legend-dot" style="background:#f59e0b;"></span>Menunggu Verifikasi</span>
                <span><span class="map-legend-dot" style="background:#0d6efd;"></span>Sedang Diproses</span>
                <span><span class="map-legend-dot" style="background:#198754;"></span>Selesai</span>
                <span><span class="map-legend-dot" style="background:#dc3545;"></span>Ditolak</span>
            </div>
            <span>Klik pin pada peta untuk melihat detail & cetak laporan</span>
        </div>
    </div>
</div>

{{-- Grafik Baris 1 --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-chart-column me-1 text-primary"></i>Laporan Masuk per Bulan
                <span class="text-muted fw-normal small ms-1">(6 bulan terakhir)</span>
            </div>
            <div class="card-body">
                <div class="chart-box"><canvas id="chartMonthly"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-chart-pie me-1 text-primary"></i>Komposisi Status
            </div>
            <div class="card-body">
                <div class="chart-box"><canvas id="chartStatus"></canvas></div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Baris 2 & Ekspor --}}
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-chart-bar me-1 text-primary"></i>Laporan per Kategori
            </div>
            <div class="card-body">
                <div class="chart-box"><canvas id="chartCategory"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-file-export me-1 text-success"></i>Ekspor & Cetak Laporan
            </div>
            <div class="card-body">
                <p class="small text-muted mb-2">
                    Unduh rekap laporan bulanan atau cetak lembar detail untuk 1 laporan tertentu.
                </p>
                <form method="GET" action="{{ route('admin.reports.export') }}" class="row g-2">
                    <div class="col-6">
                        <label for="export-from" class="form-label small mb-1">Dari tanggal</label>
                        <input type="date" id="export-from" name="from" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label for="export-to" class="form-label small mb-1">Sampai tanggal</label>
                        <input type="date" id="export-to" name="to" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label for="export-status" class="form-label small mb-1">Status</label>
                        <select id="export-status" name="status" class="form-select form-select-sm">
                            <option value="">Semua status</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="validated">Menunggu Petugas</option>
                            <option value="in_progress">Sedang Dikerjakan</option>
                            <option value="completed">Selesai</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-file-excel me-1"></i>Unduh Excel (CSV)
                        </button>
                        <button type="submit" formaction="{{ route('admin.reports.print') }}" formtarget="_blank"
                                class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-file-pdf me-1"></i>Cetak Rekap / PDF
                        </button>
                    </div>
                </form>

                <hr class="my-3">

                <div class="row g-2 align-items-end">
                    <div class="col-12 col-sm-8">
                        <label for="single-report-input" class="form-label small fw-semibold mb-1">Cetak 1 Laporan Spesifik</label>
                        <input type="text" id="single-report-input" list="single-report-list"
                               class="form-control form-control-sm"
                               placeholder="Ketik No. Aduan, judul, atau pelapor..."
                               autocomplete="off">
                        <datalist id="single-report-list">
                            @foreach ($allReportsForPrint as $item)
                                <option value="{{ $item->report_code }} — {{ \Illuminate\Support\Str::limit($item->title, 32) }} | {{ $item->user?->name ?? 'Warga' }} ({{ $item->created_at->format('d/m/Y') }})"
                                        data-url="{{ route('admin.reports.print-single', $item) }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="col-12 col-sm-4">
                        <button type="button" id="btn-print-single" class="btn btn-primary btn-sm w-100">
                            <i class="fa-solid fa-print me-1"></i>Cetak 1
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Antrean Verifikasi --}}
<div class="card stat-card mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-inbox me-1 text-warning"></i>Antrean Verifikasi
        <span class="badge text-bg-warning ms-1">{{ $pendingReports->total() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 verification-table">
            <thead class="table-light">
                <tr>
                    <th class="report-photo-cell">Foto</th>
                    <th>Laporan</th>
                    <th>Pelapor</th>
                    <th>Lokasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendingReports as $report)
                    @php $beforeSrc = $report->photo_before_url ?: $fallbackPhoto; @endphp
                    <tr>
                        <td class="report-photo-cell">
                            <a href="{{ $beforeSrc }}" target="_blank" rel="noopener" class="report-thumb-link">
                                <img src="{{ $beforeSrc }}"
                                     onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                     class="report-thumb"
                                     alt="Foto laporan {{ $report->title }}">
                            </a>
                        </td>
                        <td>
                            <div class="report-summary">
                                <div class="fw-semibold report-title text-break">{{ $report->title }}</div>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                    <span class="badge text-bg-secondary">{{ $report->category->name }}</span>
                                    @if ($report->other_category_note)
                                        <span class="badge text-bg-info-subtle text-dark text-wrap text-start">Usulan: {{ $report->other_category_note }}</span>
                                    @endif
                                    @php
                                        $adminHoursAge = $report->created_at->diffInHours(now());
                                        $adminSlaClass = $adminHoursAge >= 48 ? 'text-bg-danger' : ($adminHoursAge >= 24 ? 'text-bg-warning' : 'text-bg-light border text-secondary');
                                    @endphp
                                    <span class="badge {{ $adminSlaClass }}">
                                        <i class="fa-regular fa-clock me-1"></i>{{ $report->created_at->locale('id')->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="report-desc mb-0 text-break">{{ \Illuminate\Support\Str::limit($report->description, 110) }}</p>
                                <div class="small text-muted">{{ $report->created_at->format('d M Y H:i') }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-medium text-break">{{ $report->user->name }}</div>
                            @if ($report->user->phone)
                                <div class="small text-muted">{{ $report->user->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="small fw-medium text-break">{{ $report->location }}</div>
                            @if ($report->latitude && $report->longitude)
                                <div class="mt-1">
                                    <button type="button" class="btn btn-link btn-sm p-0 small"
                                            data-bs-toggle="modal" data-bs-target="#mapModal"
                                            data-lat="{{ $report->latitude }}"
                                            data-lng="{{ $report->longitude }}"
                                            data-title="{{ $report->title }}"
                                            data-location="{{ $report->location }}">
                                        <i class="fa-solid fa-map-location-dot me-1"></i>Lihat peta
                                    </button>
                                </div>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reports.print-single', $report) }}" target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-primary" title="Cetak detail laporan ini">
                                <i class="fa-solid fa-print"></i><span class="d-md-none ms-1">Cetak</span>
                            </a>
                            @if (in_array($report->category_id, $coveredCategoryIds, true))
                                <button type="button" class="btn btn-sm btn-success"
                                        data-bs-toggle="modal" data-bs-target="#acceptModal"
                                        data-url="{{ route('reports.verify', $report) }}"
                                        data-title="{{ $report->title }}"
                                        data-category="{{ $report->category->name }}">
                                    <i class="fa-solid fa-check me-1"></i>Terima
                                </button>
                            @else
                                <span class="d-inline-block" tabindex="0" title="Belum ada petugas untuk kategori ini">
                                    <button type="button" class="btn btn-sm btn-success" disabled>
                                        <i class="fa-solid fa-check me-1"></i>Terima
                                    </button>
                                </span>
                            @endif
                            <button type="button" class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                    data-url="{{ route('reports.verify', $report) }}"
                                    data-title="{{ $report->title }}">
                                <i class="fa-solid fa-xmark me-1"></i>Tolak
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fa-solid fa-circle-check fa-2x text-success d-block mb-2"></i>
                            Tidak ada laporan yang menunggu verifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($pendingReports->hasPages())
        <div class="card-footer bg-white">
            {{ $pendingReports->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

{{-- Rekap & Ulasan --}}
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-table me-1 text-primary"></i>Rekapitulasi Kinerja per Kategori
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="min-width: 520px;">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th class="text-center">Petugas</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Selesai</th>
                            <th class="text-center">Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categoryRecap as $row)
                            <tr>
                                <td>{{ $row->name }}</td>
                                <td class="text-center">
                                    @if ($row->petugas_count > 0)
                                        {{ $row->petugas_count }}
                                    @else
                                        <span class="badge text-bg-danger">Belum ada</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $row->reports_count }}</td>
                                <td class="text-center">{{ $row->completed_count }}</td>
                                <td class="text-center">
                                    @if ($row->reports_avg_rating)
                                        <i class="fa-solid fa-star text-warning"></i> {{ number_format($row->reports_avg_rating, 1) }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card stat-card h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-comments me-1 text-warning"></i>Ulasan Kepuasan Terbaru
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($latestReviews as $item)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between gap-2">
                            <strong class="small text-break">{{ $item->title }}</strong>
                            <span class="small flex-shrink-0">@include('partials.stars', ['value' => $item->rating])</span>
                        </div>
                        <div class="small text-muted text-break">{{ $item->user->name }} · {{ $item->category->name }}</div>
                        @if ($item->review)
                            <div class="small fst-italic mt-1 text-break">"{{ \Illuminate\Support\Str::limit($item->review, 120) }}"</div>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Belum ada ulasan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Usulan Kategori Otomatis --}}
<div class="card stat-card mt-4">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-wand-magic-sparkles me-1 text-primary"></i>Usulan Kategori Otomatis (dari "Lainnya")
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="min-width: 560px;">
            <thead class="table-light">
                <tr>
                    <th>Nama Usulan</th>
                    <th>Keterangan</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promotedCategories as $promo)
                    <tr>
                        <td class="fw-semibold">{{ $promo->name }}</td>
                        <td class="small text-muted">{{ $promo->description }}</td>
                        <td class="text-center">
                            <span class="badge {{ $promo->is_active ? 'text-bg-success' : 'text-bg-warning' }}">
                                {{ $promo->is_active ? 'Aktif' : 'Draft (Assign Petugas)' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if (! $promo->is_active)
                                <form action="{{ route('admin.categories.activate', $promo) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                                </form>
                            @else
                                <span class="text-muted small me-1">Aktif</span>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('admin.petugas.create'))
                                <a href="{{ route('admin.petugas.create', ['category_id' => $promo->id]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-user-plus me-1"></i>Assign Petugas
                                </a>
                            @elseif (\Illuminate\Support\Facades\Route::has('admin.petugas.index'))
                                <a href="{{ route('admin.petugas.index') }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-users-gear me-1"></i>Kelola Petugas
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada kategori yang dipromosikan otomatis.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Peta Lokasi --}}
<div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-location-dot text-danger me-1"></i>Lokasi Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="fw-semibold js-map-title"></div>
                <div class="small text-muted mb-2 js-map-location"></div>
                <div id="admin-map" style="height: 380px; border-radius: .5rem;"></div>
            </div>
            <div class="modal-footer">
                <a href="#" target="_blank" rel="noopener" class="btn btn-outline-secondary js-map-gmaps">
                    <i class="fa-solid fa-up-right-from-square me-1"></i>Buka di Google Maps
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Terima --}}
<div class="modal fade js-action-modal" id="acceptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="validate">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-check text-success me-1"></i>Setujui Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Setujui laporan <strong class="js-title"></strong>?
                Laporan akan masuk ke antrean petugas kategori
                <span class="badge text-bg-secondary js-category"></span>
                (status <span class="badge text-bg-info">VALIDATED</span>) dan menunggu diambil oleh salah satu petugas.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Ya, Setujui</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Tolak --}}
<div class="modal fade js-action-modal" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <input type="hidden" name="action" value="reject">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-xmark text-danger me-1"></i>Tolak Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Tolak laporan <strong class="js-title"></strong>?</p>
                <div class="d-flex flex-wrap gap-1 mb-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary js-reject-chip"
                            data-reason="Laporan duplikat dengan aduan yang sudah masuk.">Duplikat</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary js-reject-chip"
                            data-reason="Foto bukti buram atau tidak menunjukkan kondisi lokasi dengan jelas.">Foto buram</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary js-reject-chip"
                            data-reason="Lokasi aduan berada di luar wilayah administrasi kelurahan.">Di luar wilayah</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary js-reject-chip"
                            data-reason="Indikasi laporan tidak valid / palsu setelah pemeriksaan awal.">Indikasi palsu</button>
                </div>
                <label for="rejection_note" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                <textarea id="rejection_note" name="rejection_note" rows="3" class="form-control" maxlength="1000"
                          placeholder="Contoh: Laporan duplikat / di luar wilayah kelurahan" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Tolak Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const allPoints = JSON.parse(document.getElementById('dashboard-json-data').dataset.mapReports);
        const defaultCenter = [-7.5470, 110.8420];
        const overviewMap = L.map('overview-map').setView(defaultCenter, 14);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(overviewMap);

        const markerLayer = L.layerGroup().addTo(overviewMap);
        const countBadge = document.getElementById('map-visible-count');
        const filterSelect = document.getElementById('map-status-filter');

        function statusColor(status) {
            if (status === 'completed') return '#198754';
            if (status === 'validated' || status === 'in_progress') return '#0d6efd';
            if (status === 'rejected') return '#dc3545';
            return '#f59e0b';
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function renderMarkers(filterValue) {
            markerLayer.clearLayers();
            const filtered = allPoints.filter(p => {
                if (filterValue === 'all') return true;
                if (filterValue === 'processing') return p.status === 'validated' || p.status === 'in_progress';
                return p.status === filterValue;
            });

            if (countBadge) countBadge.textContent = filtered.length + ' titik';
            const bounds = [];

            filtered.forEach(p => {
                const marker = L.circleMarker([p.lat, p.lng], {
                    radius: 9,
                    fillColor: statusColor(p.status),
                    color: '#ffffff',
                    weight: 2.5,
                    opacity: 1,
                    fillOpacity: 0.92
                });

                const popupHtml = `
                    <div style="min-width:210px;font-family:inherit;">
                        <div style="font-weight:700;color:#1E3A5F;font-size:12px;">${escapeHtml(p.code)} · ${escapeHtml(p.category)}</div>
                        <div style="font-weight:700;margin:3px 0;font-size:13px;">${escapeHtml(p.title)}</div>
                        <div style="font-size:11px;color:#475569;margin-bottom:4px;">${escapeHtml(p.location)}</div>
                        <div style="font-size:11px;margin-bottom:6px;">
                            Status: <strong>${escapeHtml(p.status_label)}</strong><br>
                            Pelapor: ${escapeHtml(p.pelapor)} (${escapeHtml(p.date)})
                        </div>
                        <a href="${p.print_url}" target="_blank" rel="noopener"
                           style="display:inline-block;padding:4px 10px;background:#1E3A5F;color:#fff;border-radius:4px;font-size:11px;text-decoration:none;font-weight:600;">
                            Cetak Detail Laporan
                        </a>
                    </div>
                `;
                marker.bindPopup(popupHtml);
                marker.addTo(markerLayer);
                bounds.push([p.lat, p.lng]);
            });

            if (bounds.length > 0) {
                overviewMap.fitBounds(bounds, { padding: [36, 36], maxZoom: 16 });
            } else {
                overviewMap.setView(defaultCenter, 14);
            }
        }

        renderMarkers('all');
        filterSelect?.addEventListener('change', function () { renderMarkers(this.value); });
    })();

    document.getElementById('btn-print-single')?.addEventListener('click', function () {
        const inputVal = document.getElementById('single-report-input')?.value.trim();
        if (!inputVal) {
            alert('Silakan cari dan pilih laporan yang ingin dicetak terlebih dahulu.');
            return;
        }
        const options = Array.from(document.querySelectorAll('#single-report-list option'));
        const matched = options.find(opt => opt.value === inputVal)
            || options.find(opt => opt.value.toLowerCase().includes(inputVal.toLowerCase()));
        if (!matched) {
            alert('Laporan tidak ditemukan. Pilih dari daftar yang muncul saat mengetik.');
            return;
        }
        window.open(matched.dataset.url, '_blank', 'noopener');
    });

    document.querySelectorAll('.js-action-modal').forEach(function (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            modal.querySelector('form').action = button.dataset.url;
            modal.querySelector('.js-title').textContent = button.dataset.title;
            const category = modal.querySelector('.js-category');
            if (category) category.textContent = button.dataset.category || '';
            const note = modal.querySelector('#rejection_note');
            if (note) note.value = '';
        });
    });

    document.querySelectorAll('#rejectModal .js-reject-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            const note = document.getElementById('rejection_note');
            if (!note) return;
            note.value = this.dataset.reason || '';
            note.focus();
        });
    });

    (function () {
        const mapModal = document.getElementById('mapModal');
        let map = null, marker = null, current = null;

        mapModal.addEventListener('show.bs.modal', function (event) {
            const b = event.relatedTarget;
            current = { lat: parseFloat(b.dataset.lat), lng: parseFloat(b.dataset.lng) };
            mapModal.querySelector('.js-map-title').textContent = b.dataset.title || '';
            mapModal.querySelector('.js-map-location').textContent = b.dataset.location || '';
            mapModal.querySelector('.js-map-gmaps').href = 'https://www.google.com/maps?q=' + current.lat + ',' + current.lng;
        });

        mapModal.addEventListener('shown.bs.modal', function () {
            if (!current) return;
            if (!map) {
                map = L.map('admin-map');
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);
            }
            map.setView([current.lat, current.lng], 17);
            if (marker) marker.setLatLng([current.lat, current.lng]);
            else marker = L.marker([current.lat, current.lng]).addTo(map);
            map.invalidateSize();
        });
    })();

    (function () {
        const chart = JSON.parse(document.getElementById('dashboard-json-data').dataset.chart);
        const colors = { completed: '#198754', processing: '#0d6efd', pending: '#f59e0b', rejected: '#dc3545' };
        Chart.defaults.font.family = "'Plus Jakarta Sans', 'Public Sans', system-ui, sans-serif";

        new Chart(document.getElementById('chartMonthly'), {
            type: 'bar',
            data: {
                labels: chart.months,
                datasets: [
                    { label: 'Selesai', data: chart.monthly.completed, backgroundColor: colors.completed },
                    { label: 'Diproses', data: chart.monthly.processing, backgroundColor: colors.processing },
                    { label: 'Menunggu', data: chart.monthly.pending, backgroundColor: colors.pending },
                    { label: 'Ditolak', data: chart.monthly.rejected, backgroundColor: colors.rejected }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { position: 'bottom' } }
            }
        });

        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'],
                datasets: [{ data: chart.status, backgroundColor: [colors.pending, colors.processing, colors.completed, colors.rejected] }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });

        new Chart(document.getElementById('chartCategory'), {
            type: 'bar',
            data: {
                labels: chart.categories.labels,
                datasets: [
                    { label: 'Total laporan', data: chart.categories.total, backgroundColor: '#1E3A5F' },
                    { label: 'Selesai', data: chart.categories.completed, backgroundColor: colors.completed }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    })();
</script>
@endpush