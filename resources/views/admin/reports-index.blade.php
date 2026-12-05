@extends('layouts.admin')

@section('title', 'Data Laporan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0"><i class="fa-solid fa-folder-open me-2 text-primary"></i>Data Seluruh Laporan</h4>
    <span class="text-muted small">Total ditemukan: <strong>{{ $reports->total() }}</strong> laporan</span>
</div>

{{-- Filter & Pencarian --}}
<div class="card stat-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="filter-q" class="form-label small fw-semibold mb-1">Cari No. Aduan / Judul / Pelapor / Lokasi</label>
                <input type="text" id="filter-q" name="q" value="{{ $search }}" class="form-control form-control-sm"
                       placeholder="Contoh: SGP-2026-0001, Lampu mati, Budi...">
            </div>
            <div class="col-md-3">
                <label for="filter-status" class="form-label small fw-semibold mb-1">Status</label>
                <select id="filter-status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu Verifikasi</option>
                    <option value="validated" @selected($status === 'validated')>Menunggu Petugas</option>
                    <option value="in_progress" @selected($status === 'in_progress')>Sedang Dikerjakan</option>
                    <option value="completed" @selected($status === 'completed')>Selesai</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filter-cat" class="form-label small fw-semibold mb-1">Kategori</label>
                <select id="filter-cat" name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                    <i class="fa-solid fa-filter me-1"></i>Filter
                </button>
                @if ($search !== '' || $status !== '' || $categoryId !== '')
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data Laporan --}}
<div class="card stat-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 140px;">No. Aduan</th>
                    <th>Laporan</th>
                    <th>Pelapor</th>
                    <th>Status & Petugas</th>
                    <th>Rating</th>
                    <th class="text-end" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    @php
                        $badgeColor = match ($report->status) {
                            'pending' => 'warning',
                            'validated' => 'info',
                            'in_progress' => 'primary',
                            'completed' => 'success',
                            'rejected' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold text-primary text-nowrap">{{ $report->report_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $report->title }}</div>
                            <span class="badge text-bg-secondary">{{ $report->category?->name ?? '-' }}</span>
                            <div class="small text-muted mt-1">
                                <i class="fa-solid fa-location-dot me-1"></i>{{ \Illuminate\Support\Str::limit($report->location, 55) }}
                            </div>
                            <div class="small text-muted">{{ $report->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $report->user?->name ?? '-' }}</div>
                            @if ($report->user?->phone)
                                <div class="small text-muted">{{ $report->user->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $badgeColor }}">{{ $report->status_label }}</span>
                            @if ($report->petugas)
                                <div class="small text-muted mt-1">
                                    <i class="fa-solid fa-user-gear me-1"></i>{{ $report->petugas->name }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if ($report->rating)
                                <span class="text-warning fw-semibold">
                                    <i class="fa-solid fa-star"></i> {{ $report->rating }}/5
                                </span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                    data-bs-toggle="modal" data-bs-target="#detailModal-{{ $report->id }}"
                                    title="Lihat detail & foto">
                                <i class="fa-solid fa-eye me-1"></i>Detail
                            </button>
                            <a href="{{ route('admin.reports.print-single', $report) }}" target="_blank" rel="noopener"
                               class="btn btn-sm btn-primary" title="Cetak lembar laporan ini">
                                <i class="fa-solid fa-print"></i>
                            </a>
                        </td>
                    </tr>

                    {{-- Modal Detail Laporan --}}
                    <div class="modal fade" id="detailModal-{{ $report->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        Detail Laporan <span class="text-primary">{{ $report->report_code }}</span>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $report->title }}</h6>
                                            <span class="badge text-bg-secondary">{{ $report->category?->name ?? '-' }}</span>
                                            <span class="badge text-bg-{{ $badgeColor }}">{{ $report->status_label }}</span>
                                        </div>
                                        <small class="text-muted">Masuk: {{ $report->created_at->format('d M Y H:i') }}</small>
                                    </div>

                                    <p class="small bg-light p-3 rounded border mb-3" style="white-space: pre-line;">{{ $report->description }}</p>

                                    <div class="row g-2 small mb-3">
                                        <div class="col-md-6"><strong>Pelapor:</strong> {{ $report->user?->name ?? '-' }} ({{ $report->user?->phone ?? '-' }})</div>
                                        <div class="col-md-6"><strong>Lokasi:</strong> {{ $report->location }}</div>
                                        <div class="col-md-6"><strong>Petugas Akun:</strong> {{ $report->petugas?->name ?? '-' }}</div>
                                        <div class="col-md-6"><strong>Pelaksana Lapangan:</strong> {{ $report->executor_name ?? '-' }}</div>
                                    </div>

                                    @if ($report->executor_note)
                                        <div class="alert alert-success small py-2 mb-3">
                                            <strong>Catatan Penanganan:</strong> {{ $report->executor_note }}
                                        </div>
                                    @endif

                                    @if ($report->rejection_note)
                                        <div class="alert alert-danger small py-2 mb-3">
                                            <strong>Alasan Penolakan:</strong> {{ $report->rejection_note }}
                                        </div>
                                    @endif

                                    @if ($report->rating)
                                        <div class="alert alert-warning small py-2 mb-3">
                                            <strong>Penilaian Warga:</strong> {{ $report->rating }}/5
                                            @if ($report->review) — <em>"{{ $report->review }}"</em> @endif
                                        </div>
                                    @endif

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="fw-semibold small mb-1">Foto Sebelum (Pelapor)</div>
                                            @if ($report->photo_before)
                                                <a href="{{ $report->photo_before_url }}" target="_blank" rel="noopener">
                                                    <img src="{{ $report->photo_before_url }}" class="img-fluid rounded border w-100" style="max-height: 240px; object-fit: cover;" alt="Foto sebelum">
                                                </a>
                                            @else
                                                <div class="text-muted small border rounded p-4 text-center">Tidak ada foto</div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <div class="fw-semibold small mb-1">Foto Sesudah (Petugas)</div>
                                            @if ($report->photo_after)
                                                <a href="{{ $report->photo_after_url }}" target="_blank" rel="noopener">
                                                    <img src="{{ $report->photo_after_url }}" class="img-fluid rounded border w-100" style="max-height: 240px; object-fit: cover;" alt="Foto sesudah">
                                                </a>
                                            @else
                                                <div class="text-muted small border rounded p-4 text-center">Belum ada foto hasil</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="{{ route('admin.reports.print-single', $report) }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
                                        <i class="fa-solid fa-print me-1"></i>Cetak Lembar Laporan
                                    </a>
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Tidak ada data laporan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reports->hasPages())
        <div class="card-footer bg-white">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection