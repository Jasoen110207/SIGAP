@extends('layouts.warga')

@section('title', 'Dashboard Warga')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
<style>
    #report-map { height: 250px; border-radius: .75rem; border: 1px solid #dfe6ee; margin-top: .75rem; z-index: 0; }
    .js-edit-map { height: 220px; border-radius: .75rem; border: 1px solid #dfe6ee; margin-top: .75rem; z-index: 0; }
    .petugas-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: .75rem; padding: .7rem .9rem; display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap; max-width: 100%; }
    .petugas-avatar { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0; border: 2px solid #0F294A; background: #0F294A; color: #fff; display: grid; place-items: center; font-weight: 700; font-size: 1rem; }
    .sigap-navy-header { background-color: #0F294A !important; color: #ffffff !important; border-top: 4px solid #1E3A5F; }
    .sigap-navy-btn { background-color: #0F294A !important; border-color: #0F294A !important; color: #ffffff !important; }
    .sigap-navy-btn:hover { background-color: #1E3A5F !important; border-color: #1E3A5F !important; color: #ffffff !important; }
    .sigap-form-card { border: 1px solid #cbd5e1 !important; border-top: 4px solid #0F294A !important; }

    /* Layout header kartu laporan: aman di mobile & laptop */
    .sigap-report-card { overflow-x: clip; max-width: 100%; }
    .sigap-report-head { display: flex; flex-direction: column; gap: .85rem; width: 100%; min-width: 0; }
    .sigap-report-info { display: flex; gap: .85rem; align-items: flex-start; min-width: 0; flex: 1 1 auto; }
    .sigap-report-text { min-width: 0; flex: 1 1 auto; }
    .sigap-report-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem; width: 100%; flex-shrink: 0; }
    .sigap-report-btns { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .4rem; }
    @media (min-width: 768px) {
        .sigap-report-head { flex-direction: row; align-items: flex-start; justify-content: space-between; gap: 1rem; }
        .sigap-report-actions { flex-direction: column; align-items: flex-end; justify-content: flex-start; width: auto; max-width: 240px; }
    }

    .sigap-step-row { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .35rem; font-size: .75rem; width: 100%; }
    .sigap-step-row span { min-width: 0; overflow-wrap: anywhere; text-align: center; }
    .sigap-pagination-wrap .pagination { flex-wrap: wrap; gap: .35rem; margin-bottom: 0; }
    @media (max-width: 575.98px) {
        .sigap-pagination-wrap nav[aria-label="Pagination Navigation"] .d-sm-none { display: flex !important; width: 100%; gap: .5rem; }
        .sigap-pagination-wrap nav[aria-label="Pagination Navigation"] .d-sm-none .page-link { flex: 1 1 0; min-width: 0; border-radius: .5rem !important; padding: .45rem .6rem; font-size: .82rem; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    }
</style>
@endpush

@section('content')
@php
    $statusStyles = [
        'warning' => ['class' => 'text-bg-warning', 'progress' => 'bg-warning'],
        'info' => ['class' => 'text-bg-info', 'progress' => 'bg-info'],
        'primary' => ['class' => 'text-bg-primary', 'progress' => 'bg-primary'],
        'success' => ['class' => 'text-bg-success', 'progress' => 'bg-success'],
        'danger' => ['class' => 'text-bg-danger', 'progress' => 'bg-danger'],
        'secondary' => ['class' => 'text-bg-secondary', 'progress' => 'bg-secondary'],
    ];
    $statusTabs = [
        'semua' => 'Semua',
        'verifikasi' => 'Verifikasi',
        'proses' => 'Proses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];
    $stepLabels = ['Dikirim', 'Divalidasi', 'Dikerjakan', 'Selesai'];
    $fallbackPhoto = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360"><rect width="600" height="360" fill="#e2e8f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="Arial, sans-serif" font-size="18">Foto tidak tersedia</text></svg>');
@endphp

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
        <div class="fw-semibold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i>Periksa kembali isian formulir:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    {{-- Form Buat Laporan --}}
    <div class="col-lg-4">
        <div class="card stat-card sigap-form-card shadow-sm rounded-4 overflow-hidden">
            <div class="card-header sigap-navy-header px-4 py-3 border-0 fw-bold d-flex align-items-center">
                <i class="fa-solid fa-pen-to-square me-2"></i>
                <span>Buat Laporan Baru</span>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold text-dark">Judul Laporan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror" maxlength="150" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold text-dark">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">— Pilih kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                        data-is-other="{{ $category->is_other ? '1' : '0' }}"
                                        @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3 d-none" id="other-category-wrap">
                        <label for="other_category_note" class="form-label fw-semibold text-dark">Usulan Kategori Lainnya</label>
                        <input type="text" id="other_category_note" name="other_category_note"
                               value="{{ old('other_category_note') }}" maxlength="100"
                               class="form-control @error('other_category_note') is-invalid @enderror"
                               placeholder="Contoh: Pohon Tumbang">
                        @error('other_category_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold text-dark">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label fw-semibold text-dark">Alamat / Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}"
                               class="form-control @error('location') is-invalid @enderror" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                        <button type="button" id="btn-geo" class="btn btn-sm btn-outline-secondary mt-2">
                            <i class="fa-solid fa-location-crosshairs me-1"></i>Gunakan lokasi saya
                        </button>
                        <small id="geo-status" class="text-muted ms-1"></small>
                        <div id="report-map"></div>
                    </div>

                    <div class="mb-3">
                        <label for="photo_before" class="form-label fw-semibold text-dark">Foto Bukti Awal</label>
                        <input type="file" id="photo_before" name="photo_before" accept="image/*"
                               class="form-control @error('photo_before') is-invalid @enderror" required>
                        @error('photo_before')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="mt-2 d-none" id="photo-before-preview-wrap">
                            <img id="photo-before-preview" src="" alt="Preview foto bukti awal"
                                 class="rounded-3 border object-fit-cover" style="width:100%;max-height:180px;">
                        </div>
                    </div>

                    <button type="submit" class="btn sigap-navy-btn w-100 fw-semibold py-2">
                        <i class="fa-solid fa-paper-plane me-1"></i>Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Daftar Laporan Warga --}}
    <div class="col-lg-8">
        <div class="card stat-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold border-bottom px-4 py-3 text-dark">
                <i class="fa-solid fa-list-check me-2" style="color:#0F294A;"></i>Laporanku
            </div>

            <div class="px-3 px-sm-4 pt-3 pb-3">
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($statusTabs as $value => $label)
                        @php
                            $isActive = $selectedStatus === $value;
                            $count = $tabCounts[$value] ?? 0;
                        @endphp
                        <a href="{{ route('dashboard', ['status' => $value]) }}"
                           class="btn btn-sm d-inline-flex align-items-center gap-2 rounded-pill {{ $isActive ? 'sigap-navy-btn' : 'btn-outline-secondary text-secondary' }}">
                            <span>{{ $label }}</span>
                            <span class="badge rounded-pill {{ $isActive ? 'bg-white text-dark' : 'bg-secondary-subtle text-secondary' }}">{{ $count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="px-3 px-sm-4 pb-4">
                <div class="d-flex flex-column gap-4">
                    @forelse ($reports as $report)
                        @php
                            $stepKeys = ['pending', 'validated', 'in_progress', 'completed'];
                            $stepIndex = array_search($report->status, $stepKeys, true);
                            $progress = $stepIndex === false ? 0 : (($stepIndex + 1) / count($stepKeys)) * 100;
                            $statusMeta = $statusStyles[$report->status_badge] ?? $statusStyles['secondary'];
                            $progressColor = match ($report->status_badge) {
                                'warning' => '#f59e0b',
                                'info' => '#0dcaf0',
                                'primary' => '#0d6efd',
                                'success' => '#198754',
                                'danger' => '#dc3545',
                                default => '#6c757d',
                            };
                            $beforeSrc = $report->photo_before_url ?: $fallbackPhoto;
                            $petugasPhotoSrc = $report->petugas_photo_url;
                            $initial = strtoupper(substr($report->petugas?->name ?? 'P', 0, 1));
                            $initialFallbackSvg = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="88" height="88" viewBox="0 0 88 88"><rect width="88" height="88" fill="#0F294A"/><text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="34" font-weight="700">' . e($initial) . '</text></svg>');
                        @endphp

                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-light-subtle sigap-report-card">
                            <div class="sigap-report-head">
                                <div class="sigap-report-info">
                                    <img src="{{ $beforeSrc }}"
                                         onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                         class="rounded-3 object-fit-cover shadow-sm flex-shrink-0"
                                         style="width:4rem;height:4rem;" alt="Foto laporan">
                                    <div class="sigap-report-text">
                                        <div class="fw-bold text-dark text-break">{{ $report->title }}</div>
                                        <div class="small text-muted d-flex flex-wrap align-items-center gap-2 mt-1">
                                            <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                            <span class="text-break">{{ $report->category->name }}</span>
                                            @if ($report->other_category_note)
                                                <span class="badge text-bg-info-subtle text-dark text-wrap text-start">Usulan: {{ $report->other_category_note }}</span>
                                            @endif
                                            <span>· {{ $report->created_at->format('d M Y H:i') }}</span>
                                        </div>
                                        @if ($report->eta_estimated_completion_at && $report->status !== 'completed' && $report->status !== 'rejected')
                                            <div class="small text-primary mt-1">
                                                <i class="fa-regular fa-clock me-1"></i>Estimasi selesai:
                                                <strong>{{ $report->eta_estimated_completion_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</strong>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="sigap-report-actions">
                                    <span class="badge {{ $statusMeta['class'] }} rounded-pill text-nowrap">{{ $report->status_label }}</span>
                                    <div class="sigap-report-btns">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#detail-{{ $report->id }}">
                                            <i class="fa-solid fa-eye me-1"></i>Detail
                                        </button>

                                        @if ($report->status === 'completed' && $report->rating === null)
                                            <button type="button" class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal" data-bs-target="#rate-{{ $report->id }}">
                                                <i class="fa-solid fa-star me-1"></i>Beri Rating
                                            </button>
                                        @endif

                                        @if (in_array($report->status, ['pending', 'rejected'], true))
                                            <button type="button" class="btn btn-sm {{ $report->status === 'rejected' ? 'btn-warning' : 'btn-outline-secondary' }}"
                                                    data-bs-toggle="modal" data-bs-target="#edit-{{ $report->id }}">
                                                <i class="fa-solid fa-pen me-1"></i>{{ $report->status === 'rejected' ? 'Ajukan Ulang' : 'Edit' }}
                                            </button>
                                            <form action="{{ route('reports.destroy', $report) }}" method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Hapus laporan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus laporan" aria-label="Hapus laporan">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if ($report->petugas && in_array($report->status, ['in_progress', 'completed'], true))
                                <div class="petugas-card mt-3">
                                    <div class="d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                                        @if ($petugasPhotoSrc)
                                            <img src="{{ $petugasPhotoSrc }}"
                                                 onerror="this.onerror=null;this.src='{{ $initialFallbackSvg }}';"
                                                 alt="Foto {{ $report->petugas->name }}" class="petugas-avatar">
                                        @else
                                            <div class="petugas-avatar">{{ $initial }}</div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="small text-muted" style="font-size:.75rem;">Ditangani oleh petugas</div>
                                            <div class="fw-bold text-dark text-break">{{ $report->petugas->name }}</div>
                                        </div>
                                    </div>
                                    @if ($report->rating !== null)
                                        <span class="badge text-bg-warning flex-shrink-0">
                                            <i class="fa-solid fa-star me-1"></i>{{ $report->rating }}/5
                                        </span>
                                    @endif
                                </div>
                            @endif

                            @if ($report->status !== 'rejected')
                                <div class="mt-3">
                                    <div class="progress mb-2" style="height:8px;">
                                        <div class="progress-bar" style="width:{{ $progress }}%;background-color:{{ $progressColor }};"></div>
                                    </div>
                                    <div class="sigap-step-row text-muted">
                                        @foreach ($stepLabels as $index => $label)
                                            <span class="{{ $index <= ($stepIndex === false ? -1 : $stepIndex) ? 'text-dark fw-semibold' : '' }}">
                                                {{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">Tidak ada laporan pada kategori ini.</div>
                    @endforelse
                </div>
            </div>

            @if ($reports->hasPages())
                <div class="card-footer bg-white border-0 px-3 px-sm-4 pb-3 pt-0 sigap-pagination-wrap">
                    {{ $reports->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modals Detail, Rating, dan Edit/Ajukan Ulang --}}
@foreach ($reports as $report)
    @php
        $modalBeforeSrc = $report->photo_before_url ?: $fallbackPhoto;
        $modalAfterSrc = $report->photo_after_url ?: $fallbackPhoto;
    @endphp

    <div class="modal fade" id="detail-{{ $report->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $report->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                        <span class="badge text-bg-secondary">{{ $report->category->name }}</span>
                        @if ($report->other_category_note)
                            <span class="badge text-bg-info-subtle text-dark">Usulan: {{ $report->other_category_note }}</span>
                        @endif
                    </div>
                    <p class="mb-2"><i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $report->location }}</p>
                    <p>{{ $report->description }}</p>

                    @if ($report->executor_name || $report->executor_note)
                        <div class="alert alert-success small">
                            <strong>Catatan pengerjaan:</strong>
                            @if ($report->executor_name)<div>Pelaksana: {{ $report->executor_name }}</div>@endif
                            @if ($report->executor_note)<div>{{ $report->executor_note }}</div>@endif
                        </div>
                    @endif

                    @if ($report->status === 'rejected')
                        <div class="alert alert-danger"><strong>Alasan penolakan:</strong><br>{{ $report->rejection_note }}</div>
                    @endif

                    @if ($report->rating !== null)
                        <div class="alert alert-light border small">
                            <strong>Rating Anda:</strong> {{ $report->rating }}/5
                            @if ($report->review) — "{{ $report->review }}"@endif
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">Foto Sebelum</div>
                            <img src="{{ $modalBeforeSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                 class="img-fluid rounded" alt="Foto sebelum">
                        </div>
                        @if ($report->photo_after)
                            <div class="col-md-6">
                                <div class="small text-muted mb-1">Foto Sesudah</div>
                                <img src="{{ $modalAfterSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                     class="img-fluid rounded" alt="Foto sesudah">
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @if ($report->status === 'completed' && $report->rating === null)
        <div class="modal fade" id="rate-{{ $report->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('reports.rate', $report) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Beri Penilaian #{{ $report->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Rating (1–5)</label>
                            <select name="rating" class="form-select" required>
                                <option value="">— Pilih rating —</option>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Bintang</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ulasan (opsional)</label>
                            <textarea name="review" rows="3" class="form-control" maxlength="1000"
                                      placeholder="Bagaimana penanganan petugas?"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Rating</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if (in_array($report->status, ['pending', 'rejected'], true))
        <div class="modal fade" id="edit-{{ $report->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <form action="{{ route('reports.update', $report) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $report->status === 'rejected' ? 'Ajukan Ulang Laporan' : 'Edit Laporan' }} #{{ $report->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @if ($report->status === 'rejected' && $report->rejection_note)
                            <div class="alert alert-warning small"><strong>Catatan penolakan:</strong> {{ $report->rejection_note }}</div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Judul Laporan</label>
                            <input type="text" name="title" value="{{ old('title', $report->title) }}" class="form-control" maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select js-edit-category" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                            data-is-other="{{ $category->is_other ? '1' : '0' }}"
                                            @selected(old('category_id', $report->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 js-edit-other-wrap {{ $report->category?->is_other ? '' : 'd-none' }}">
                            <label class="form-label">Usulan Kategori Lainnya</label>
                            <input type="text" name="other_category_note" value="{{ old('other_category_note', $report->other_category_note) }}"
                                   class="form-control js-edit-other-note" maxlength="100" placeholder="Contoh: Pohon Tumbang">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat / Lokasi</label>
                            <input type="text" name="location" value="{{ old('location', $report->location) }}"
                                   class="form-control js-edit-location" required>
                            <input type="hidden" name="latitude" value="{{ old('latitude', $report->latitude) }}" class="js-edit-lat">
                            <input type="hidden" name="longitude" value="{{ old('longitude', $report->longitude) }}" class="js-edit-lng">
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary js-edit-geo">
                                    <i class="fa-solid fa-location-crosshairs me-1"></i>Gunakan lokasi saya
                                </button>
                                <small class="text-muted js-edit-geo-status"></small>
                            </div>
                            <div class="js-edit-map"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" rows="3" class="form-control" required>{{ old('description', $report->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ganti Foto Bukti Awal (opsional)</label>
                            <input type="file" name="photo_before" accept="image/*" class="form-control js-edit-photo">
                            <div class="mt-2 js-edit-photo-preview-wrap">
                                <div class="small text-muted mb-1 js-edit-photo-label">Foto saat ini</div>
                                <img src="{{ $modalBeforeSrc }}"
                                     data-original-src="{{ $modalBeforeSrc }}"
                                     onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                     alt="Preview foto laporan"
                                     class="rounded-3 border object-fit-cover js-edit-photo-preview"
                                     style="max-width:260px;max-height:160px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">{{ $report->status === 'rejected' ? 'Kirim Banding' : 'Simpan Perubahan' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
    (function () {
        const catSelect = document.getElementById('category_id');
        const otherWrap = document.getElementById('other-category-wrap');
        const otherInput = document.getElementById('other_category_note');

        function syncOtherCategory() {
            const opt = catSelect?.options[catSelect.selectedIndex];
            const isOther = opt?.dataset.isOther === '1';
            otherWrap?.classList.toggle('d-none', !isOther);
            if (otherInput) otherInput.required = Boolean(isOther);
        }
        catSelect?.addEventListener('change', syncOtherCategory);
        syncOtherCategory();

        const createPhotoInput = document.getElementById('photo_before');
        const createPreviewWrap = document.getElementById('photo-before-preview-wrap');
        const createPreviewImg = document.getElementById('photo-before-preview');
        let createObjectUrl = null;

        createPhotoInput?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (createObjectUrl) {
                URL.revokeObjectURL(createObjectUrl);
                createObjectUrl = null;
            }
            if (!file) {
                createPreviewWrap?.classList.add('d-none');
                if (createPreviewImg) createPreviewImg.removeAttribute('src');
                return;
            }
            createObjectUrl = URL.createObjectURL(file);
            if (createPreviewImg) createPreviewImg.src = createObjectUrl;
            createPreviewWrap?.classList.remove('d-none');
        });

        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const locationInput = document.getElementById('location');
        const status = document.getElementById('geo-status');
        const defaultCenter = [-7.5470, 110.8420];
        const hasOld = latInput.value !== '' && lngInput.value !== '';
        const start = hasOld ? [parseFloat(latInput.value), parseFloat(lngInput.value)] : defaultCenter;

        const map = L.map('report-map').setView(start, hasOld ? 17 : 14);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap' }).addTo(map);

        let marker = null, syncingFromMap = false, syncingFromInput = false, geocodeTimer = null, activeController = null;

        function formatAddress(data) {
            const addr = data?.address || {};
            const parts = [
                addr.road || addr.pedestrian || addr.footway || addr.hamlet || '',
                addr.house_number ? `No. ${addr.house_number}` : '',
                addr.village || addr.suburb || addr.neighbourhood || '',
                addr.city || addr.county || addr.regency || '',
            ].filter(Boolean);
            return parts.length ? parts.join(', ') : (data?.display_name || '').split(',').slice(0, 3).join(',').trim();
        }

        async function reverseGeocode(lat, lng) {
            if (activeController) activeController.abort();
            activeController = new AbortController();
            status.textContent = 'Mencari nama jalan...';
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&zoom=18&addressdetails=1`, { signal: activeController.signal, headers: { 'Accept-Language': 'id' } });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const formatted = formatAddress(await res.json());
                if (formatted && locationInput) {
                    syncingFromMap = true;
                    locationInput.value = formatted;
                    queueMicrotask(() => { syncingFromMap = false; });
                }
                status.textContent = 'Titik lokasi & alamat tersinkron.';
            } catch (err) {
                if (err.name !== 'AbortError') status.textContent = 'Titik tersimpan.';
            }
        }

        async function forwardGeocode(query) {
            if (activeController) activeController.abort();
            activeController = new AbortController();
            status.textContent = 'Mencari titik di peta...';
            try {
                const q = /surakarta|solo|klaten|mojosongo/i.test(query) ? query : `${query}, Surakarta, Jawa Tengah`;
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&countrycodes=id&limit=1&q=${encodeURIComponent(q)}`, { signal: activeController.signal, headers: { 'Accept-Language': 'id' } });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const list = await res.json();
                if (!Array.isArray(list) || !list.length) return;
                syncingFromInput = true;
                setPoint(parseFloat(list[0].lat), parseFloat(list[0].lon), true, false);
                queueMicrotask(() => { syncingFromInput = false; });
                status.textContent = 'Pin diarahkan ke alamat.';
            } catch (err) {
                if (err.name !== 'AbortError') status.textContent = 'Pencarian peta gagal.';
            }
        }

        function setPoint(lat, lng, pan, shouldReverse = true) {
            latInput.value = lat.toFixed(8);
            lngInput.value = lng.toFixed(8);
            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', (e) => setPoint(e.target.getLatLng().lat, e.target.getLatLng().lng, false, true));
            } else {
                marker.setLatLng([lat, lng]);
            }
            if (pan) map.setView([lat, lng], Math.max(map.getZoom(), 17));
            if (shouldReverse) reverseGeocode(lat, lng);
        }

        if (hasOld) setPoint(start[0], start[1], false, false);
        map.on('click', (e) => setPoint(e.latlng.lat, e.latlng.lng, false, true));

        locationInput?.addEventListener('input', () => {
            if (syncingFromMap || syncingFromInput) return;
            clearTimeout(geocodeTimer);
            const val = locationInput.value.trim();
            if (val.length < 5) return;
            geocodeTimer = setTimeout(() => forwardGeocode(val), 700);
        });

        document.getElementById('btn-geo').addEventListener('click', function () {
            const btn = this;
            if (!navigator.geolocation) return;
            btn.disabled = true;
            status.textContent = 'Mencari lokasi...';
            navigator.geolocation.getCurrentPosition(
                (pos) => { btn.disabled = false; setPoint(pos.coords.latitude, pos.coords.longitude, true, true); },
                () => { btn.disabled = false; status.textContent = 'Gagal mengambil lokasi.'; },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 10000 }
            );
        });

        window.addEventListener('resize', () => {
            clearTimeout(window.__sigapResizeTimer);
            window.__sigapResizeTimer = setTimeout(() => map.invalidateSize(), 150);
        });
    })();

    (function () {
        const defaultCenter = [-7.5470, 110.8420];
        let editMap = null, editMarker = null, activeModal = null;
        let syncingFromMap = false, syncingFromInput = false, geocodeTimer = null, activeController = null;

        function formatAddress(data) {
            const addr = data?.address || {};
            const parts = [
                addr.road || addr.pedestrian || addr.footway || addr.hamlet || '',
                addr.house_number ? `No. ${addr.house_number}` : '',
                addr.village || addr.suburb || addr.neighbourhood || '',
                addr.city || addr.county || addr.regency || '',
            ].filter(Boolean);
            return parts.length ? parts.join(', ') : (data?.display_name || '').split(',').slice(0, 3).join(',').trim();
        }

        function getEls(modal) {
            return {
                catSelect: modal.querySelector('.js-edit-category'),
                otherWrap: modal.querySelector('.js-edit-other-wrap'),
                otherNote: modal.querySelector('.js-edit-other-note'),
                latInput: modal.querySelector('.js-edit-lat'),
                lngInput: modal.querySelector('.js-edit-lng'),
                locInput: modal.querySelector('.js-edit-location'),
                status: modal.querySelector('.js-edit-geo-status'),
                mapEl: modal.querySelector('.js-edit-map'),
                geoBtn: modal.querySelector('.js-edit-geo'),
                photoInput: modal.querySelector('.js-edit-photo'),
                photoImg: modal.querySelector('.js-edit-photo-preview'),
                photoLabel: modal.querySelector('.js-edit-photo-label'),
            };
        }

        function syncEditOther(els) {
            const opt = els.catSelect?.options[els.catSelect.selectedIndex];
            const isOther = opt?.dataset.isOther === '1';
            els.otherWrap?.classList.toggle('d-none', !isOther);
            if (els.otherNote) els.otherNote.required = Boolean(isOther);
        }

        async function reverseGeocode(lat, lng, els) {
            if (activeController) activeController.abort();
            activeController = new AbortController();
            if (els.status) els.status.textContent = 'Mencari nama jalan...';
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&zoom=18&addressdetails=1`, {
                    signal: activeController.signal,
                    headers: { 'Accept-Language': 'id' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const formatted = formatAddress(await res.json());
                if (formatted && els.locInput) {
                    syncingFromMap = true;
                    els.locInput.value = formatted;
                    queueMicrotask(() => { syncingFromMap = false; });
                }
                if (els.status) els.status.textContent = 'Titik lokasi & alamat tersinkron.';
            } catch (err) {
                if (err.name !== 'AbortError' && els.status) els.status.textContent = 'Titik tersimpan.';
            }
        }

        async function forwardGeocode(query, els) {
            if (activeController) activeController.abort();
            activeController = new AbortController();
            if (els.status) els.status.textContent = 'Mencari titik di peta...';
            try {
                const q = /surakarta|solo|klaten|mojosongo/i.test(query) ? query : `${query}, Surakarta, Jawa Tengah`;
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&countrycodes=id&limit=1&q=${encodeURIComponent(q)}`, {
                    signal: activeController.signal,
                    headers: { 'Accept-Language': 'id' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const list = await res.json();
                if (!Array.isArray(list) || !list.length) return;
                syncingFromInput = true;
                setEditPoint(parseFloat(list[0].lat), parseFloat(list[0].lon), true, false, els);
                queueMicrotask(() => { syncingFromInput = false; });
                if (els.status) els.status.textContent = 'Pin diarahkan ke alamat.';
            } catch (err) {
                if (err.name !== 'AbortError' && els.status) els.status.textContent = 'Pencarian peta gagal.';
            }
        }

        function setEditPoint(lat, lng, pan, shouldReverse, els) {
            if (els.latInput) els.latInput.value = lat.toFixed(8);
            if (els.lngInput) els.lngInput.value = lng.toFixed(8);
            if (!editMarker) {
                editMarker = L.marker([lat, lng], { draggable: true }).addTo(editMap);
                editMarker.on('dragend', (e) => {
                    if (!activeModal) return;
                    setEditPoint(e.target.getLatLng().lat, e.target.getLatLng().lng, false, true, getEls(activeModal));
                });
            } else {
                editMarker.setLatLng([lat, lng]);
            }
            if (pan) editMap.setView([lat, lng], Math.max(editMap.getZoom(), 17));
            if (shouldReverse) reverseGeocode(lat, lng, els);
        }

        document.querySelectorAll('.modal[id^="edit-"]').forEach((modal) => {
            const els = getEls(modal);
            let editObjectUrl = null;

            els.catSelect?.addEventListener('change', () => syncEditOther(els));

            els.photoInput?.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (editObjectUrl) {
                    URL.revokeObjectURL(editObjectUrl);
                    editObjectUrl = null;
                }
                if (!file) {
                    if (els.photoImg && els.photoImg.dataset.originalSrc) els.photoImg.src = els.photoImg.dataset.originalSrc;
                    if (els.photoLabel) els.photoLabel.textContent = 'Foto saat ini';
                    return;
                }
                editObjectUrl = URL.createObjectURL(file);
                if (els.photoImg) els.photoImg.src = editObjectUrl;
                if (els.photoLabel) els.photoLabel.textContent = 'Preview foto baru';
            });

            els.locInput?.addEventListener('input', () => {
                if (!activeModal || activeModal !== modal || syncingFromMap || syncingFromInput) return;
                clearTimeout(geocodeTimer);
                const val = els.locInput.value.trim();
                if (val.length < 5) return;
                geocodeTimer = setTimeout(() => forwardGeocode(val, els), 700);
            });

            els.geoBtn?.addEventListener('click', () => {
                if (!navigator.geolocation || !activeModal) return;
                els.geoBtn.disabled = true;
                if (els.status) els.status.textContent = 'Mencari lokasi...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        els.geoBtn.disabled = false;
                        setEditPoint(pos.coords.latitude, pos.coords.longitude, true, true, els);
                    },
                    () => {
                        els.geoBtn.disabled = false;
                        if (els.status) els.status.textContent = 'Gagal mengambil lokasi.';
                    },
                    { enableHighAccuracy: true, timeout: 8000, maximumAge: 10000 }
                );
            });

            modal.addEventListener('shown.bs.modal', () => {
                activeModal = modal;
                syncEditOther(els);
                if (!els.mapEl) return;

                if (editMap) {
                    editMap.remove();
                    editMap = null;
                    editMarker = null;
                }

                const hasCoords = els.latInput?.value !== '' && els.lngInput?.value !== '';
                const start = hasCoords ? [parseFloat(els.latInput.value), parseFloat(els.lngInput.value)] : defaultCenter;

                editMap = L.map(els.mapEl).setView(start, hasCoords ? 17 : 14);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(editMap);

                if (hasCoords) setEditPoint(start[0], start[1], false, false, els);

                editMap.on('click', (e) => {
                    setEditPoint(e.latlng.lat, e.latlng.lng, false, true, els);
                });

                setTimeout(() => editMap?.invalidateSize(), 120);
            });

            modal.addEventListener('hidden.bs.modal', () => {
                if (editObjectUrl) {
                    URL.revokeObjectURL(editObjectUrl);
                    editObjectUrl = null;
                }
                if (els.photoInput) els.photoInput.value = '';
                if (els.photoImg && els.photoImg.dataset.originalSrc) els.photoImg.src = els.photoImg.dataset.originalSrc;
                if (els.photoLabel) els.photoLabel.textContent = 'Foto saat ini';
            });
        });
    })();
</script>
@endpush
