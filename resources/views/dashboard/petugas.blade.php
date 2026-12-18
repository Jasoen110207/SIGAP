@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@push('styles')
<style>
    .petugas-summary-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: 1rem;
    }
    .petugas-summary-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .75rem;
        border-radius: 999px;
        font-size: .82rem;
        font-weight: 700;
        background: #e2e8f0;
        color: #1f2937;
        white-space: nowrap;
    }
    .photo-cover {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
        background: #e2e8f0;
    }
    .photo-compare {
        width: 100%;
        height: 190px;
        object-fit: cover;
        display: block;
        background: #e2e8f0;
    }
    .label-chip {
        position: absolute;
        top: 8px;
        left: 8px;
        z-index: 2;
        font-size: .7rem;
        letter-spacing: .04em;
    }
    .stat-card {
        overflow: hidden;
    }
</style>
@endpush

@section('content')
@php
    $activeTab = request('tab', 'tugas-saya');
    if ($activeTab === 'tugas-saya' && (request()->has('riwayat_page') || request()->has('page'))) {
        $activeTab = 'riwayat-selesai';
    }
    $allowedTabs = ['tugas-saya', 'antrean-kategori', 'riwayat-selesai'];
    if (! in_array($activeTab, $allowedTabs, true)) {
        $activeTab = 'tugas-saya';
    }
    $fallbackPhoto = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360" viewBox="0 0 600 360"><rect width="600" height="360" fill="#e2e8f0"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#64748b" font-family="Arial, sans-serif" font-size="18">Foto tidak tersedia</text></svg>');
@endphp

@if (! $category)
    <div class="alert alert-warning">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>
        Akun Anda belum memiliki kategori pekerjaan. Hubungi admin kelurahan untuk pengaturan akses.
    </div>
@else
    <div class="mb-4">
        <h4 class="fw-bold mb-2"><i class="fa-solid fa-helmet-safety me-2 text-primary"></i>Dashboard Petugas Lapangan</h4>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge text-bg-primary"><i class="fa-solid fa-tag me-1"></i>{{ $category->name }}</span>
            <span class="badge text-bg-light border text-dark">
                <i class="fa-solid fa-inbox me-1 text-info"></i>Antrean: <strong>{{ $queueReports->count() }}</strong>
            </span>
            <span class="badge text-bg-light border text-dark">
                <i class="fa-solid fa-person-digging me-1 text-primary"></i>Dikerjakan: <strong>{{ $myReports->count() }}</strong>
            </span>
            <span class="badge text-bg-light border text-dark">
                <i class="fa-solid fa-circle-check me-1 text-success"></i>Selesai Hari Ini: <strong>{{ $completedToday }}</strong>
            </span>
        </div>
    </div>

    <div class="tab-content-container">
        <div class="tab-panel" data-tab-panel="tugas-saya" @if ($activeTab !== 'tugas-saya') hidden @endif>
            <div class="petugas-summary-row">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-person-digging text-primary me-1"></i>Tugas Saya
                </h5>
                <span class="petugas-summary-chip">
                    <i class="fa-solid fa-list-check"></i>
                    <span>{{ $myReports->count() }} Tugas</span>
                </span>
            </div>

            <div class="row g-4 mb-5">
                @forelse ($myReports as $report)
                    @php
                        $hoursAge = $report->created_at->diffInHours(now());
                        $slaClass = $hoursAge >= 48 ? 'text-bg-danger' : ($hoursAge >= 24 ? 'text-bg-warning' : 'text-bg-light border text-secondary');
                        $beforeSrc = $report->photo_before_url ?: $fallbackPhoto;
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card stat-card h-100 border-top border-4 border-primary">
                            <img src="{{ $beforeSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" class="photo-cover" alt="Foto laporan">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                        @if ($report->other_category_note)
                                            <span class="badge text-bg-info-subtle text-dark text-wrap text-start">Usulan: {{ $report->other_category_note }}</span>
                                        @endif
                                    </div>
                                    <span class="badge {{ $slaClass }}">
                                        <i class="fa-regular fa-clock me-1"></i>{{ $report->created_at->locale('id')->diffForHumans() }}
                                    </span>
                                </div>
                                <h6 class="fw-bold text-break">{{ $report->title }}</h6>
                                <p class="small text-muted mb-1 text-break"><i class="fa-solid fa-location-dot me-1"></i>{{ $report->location }}</p>
                                @if ($report->latitude && $report->longitude)
                                    <a class="small" target="_blank" rel="noopener"
                                       href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}">
                                        <i class="fa-solid fa-map-location-dot me-1"></i>Lihat peta
                                    </a>
                                @endif
                                @if ($report->eta_estimated_completion_at)
                                    <div class="small text-primary mt-1">
                                        <i class="fa-regular fa-hourglass-half me-1"></i>ETA: {{ $report->eta_estimated_completion_at->timezone('Asia/Jakarta')->format('d M H:i') }} WIB
                                    </div>
                                @endif
                                <p class="small mt-2 mb-1 text-break">{{ \Illuminate\Support\Str::limit($report->description, 140) }}</p>
                                <p class="small text-muted mb-0 text-break">Pelapor: {{ $report->user->name }} · {{ $report->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="card-footer bg-white d-flex flex-column flex-sm-row gap-2">
                                <button type="button" class="btn btn-success flex-grow-1"
                                        data-bs-toggle="modal" data-bs-target="#completeModal"
                                        data-url="{{ route('reports.complete', $report) }}"
                                        data-title="{{ $report->title }}">
                                    <i class="fa-solid fa-flag-checkered me-1"></i>Selesaikan
                                </button>
                                <button type="button" class="btn btn-outline-secondary"
                                        title="Kembalikan / eskalasi ke admin"
                                        data-bs-toggle="modal" data-bs-target="#releaseModal"
                                        data-url="{{ route('reports.release', $report) }}"
                                        data-title="{{ $report->title }}">
                                    <i class="fa-solid fa-rotate-left me-1"></i><span class="d-sm-none">Kembalikan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border mb-0 text-center">Anda belum mengambil tugas. Ambil dari antrean di bawah.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="tab-panel" data-tab-panel="antrean-kategori" @if ($activeTab !== 'antrean-kategori') hidden @endif>
            <div class="petugas-summary-row">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-inbox text-info me-1"></i>Antrean Kategori
                </h5>
                <span class="petugas-summary-chip text-info bg-info-subtle">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>{{ $queueReports->count() }} Antrean</span>
                </span>
            </div>

            <div class="row g-4 mb-5">
                @forelse ($queueReports as $report)
                    @php
                        $hoursAge = $report->created_at->diffInHours(now());
                        $slaClass = $hoursAge >= 48 ? 'text-bg-danger' : ($hoursAge >= 24 ? 'text-bg-warning' : 'text-bg-light border text-secondary');
                        $beforeSrc = $report->photo_before_url ?: $fallbackPhoto;
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card stat-card h-100 border-top border-4 border-info">
                            <img src="{{ $beforeSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" class="photo-cover" alt="Foto laporan">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                        @if ($report->other_category_note)
                                            <span class="badge text-bg-info-subtle text-dark text-wrap text-start">Usulan: {{ $report->other_category_note }}</span>
                                        @endif
                                    </div>
                                    <span class="badge {{ $slaClass }}">
                                        <i class="fa-regular fa-clock me-1"></i>{{ $report->created_at->locale('id')->diffForHumans() }}
                                    </span>
                                </div>
                                <h6 class="fw-bold text-break">{{ $report->title }}</h6>
                                <p class="small text-muted mb-1 text-break"><i class="fa-solid fa-location-dot me-1"></i>{{ $report->location }}</p>
                                <p class="small mb-1 text-break">{{ \Illuminate\Support\Str::limit($report->description, 140) }}</p>
                                <p class="small text-muted mb-0 text-break">Pelapor: {{ $report->user->name }} · {{ $report->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="card-footer bg-white">
                                <form action="{{ route('reports.start', $report) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fa-solid fa-hand me-1"></i>Ambil Tugas
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border mb-0 text-center">Antrean kosong. Belum ada laporan baru untuk kategori ini.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="tab-panel" data-tab-panel="riwayat-selesai" @if ($activeTab !== 'riwayat-selesai') hidden @endif>
            <div class="petugas-summary-row">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-circle-check text-success me-1"></i>Riwayat Selesai
                </h5>
                <span class="petugas-summary-chip text-success bg-success-subtle">
                    <i class="fa-solid fa-list-check"></i>
                    <span>{{ $completedReports->total() }} Selesai</span>
                </span>
            </div>

            <div class="row g-4">
                @forelse ($completedReports as $report)
                    @php
                        $beforeSrc = $report->photo_before_url ?: $fallbackPhoto;
                        $afterSrc = $report->photo_after_url ?: $fallbackPhoto;
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card stat-card h-100 border-top border-4 border-success">
                            <div class="row g-0">
                                <div class="col-6 position-relative">
                                    <span class="badge text-bg-danger label-chip">SEBELUM</span>
                                    <img src="{{ $beforeSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" class="photo-compare" alt="Foto sebelum">
                                </div>
                                <div class="col-6 position-relative">
                                    <span class="badge text-bg-success label-chip">SESUDAH</span>
                                    <img src="{{ $afterSrc }}" onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';" class="photo-compare" alt="Foto sesudah">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="mb-1">
                                    <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                </div>
                                <h6 class="fw-bold text-break">{{ $report->title }}</h6>
                                <p class="small text-muted mb-1 text-break"><i class="fa-solid fa-location-dot me-1"></i>{{ $report->location }}</p>
                                <p class="small mb-1 text-break"><strong>Eksekutor:</strong> {{ $report->executor_name }}</p>
                                <p class="small mb-2 text-break">{{ \Illuminate\Support\Str::limit($report->executor_note, 100) }}</p>
                                <div class="small text-muted">
                                    Selesai {{ $report->updated_at->format('d M Y H:i') }}
                                    @if ($report->petugas)
                                        · oleh {{ $report->petugas->name }}
                                    @endif
                                </div>
                                @if ($report->rating)
                                    <div class="mt-1">@include('partials.stars', ['value' => $report->rating])</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border mb-0 text-center">Belum ada laporan yang diselesaikan.</div>
                    </div>
                @endforelse
            </div>

            @if ($completedReports->hasPages())
                <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="small text-muted">
                        Showing {{ $completedReports->firstItem() }} to {{ $completedReports->lastItem() }} of {{ $completedReports->total() }} results
                    </div>
                    {{ $completedReports->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="releaseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form method="POST" class="modal-content">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-rotate-left text-warning me-1"></i>Kembalikan / Eskalasi ke Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Laporan: <strong class="js-title"></strong></p>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="suspected_false" name="suspected_false">
                        <label class="form-check-label fw-semibold text-danger" for="suspected_false">
                            Tandai sebagai indikasi laporan palsu / tidak valid
                        </label>
                    </div>
                    <div class="mb-3">
                        <label for="release_note" class="form-label">Catatan untuk Admin</label>
                        <textarea id="release_note" name="release_note" rows="3" class="form-control" maxlength="1000"
                                  placeholder="Contoh: Lokasi tidak ditemukan / foto tidak sesuai kondisi lapangan"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-paper-plane me-1"></i>Kirim ke Admin</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-flag-checkered text-success me-1"></i>Selesaikan Laporan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Laporan: <strong class="js-title"></strong></p>
                    <div class="mb-3">
                        <label for="photo_after" class="form-label">Foto Bukti Selesai <span class="text-danger">*</span></label>
                        <input type="file" id="photo_after" name="photo_after" accept="image/*" class="form-control" required>
                        <div class="form-text">JPG/PNG/WEBP, maksimal 4 MB.</div>
                        <div class="mt-2 d-none" id="photo-after-preview-wrap">
                            <img id="photo-after-preview" src="" alt="Preview foto selesai"
                                 class="rounded-3 border object-fit-cover" style="width:100%;max-height:180px;">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="executor_name" class="form-label">Nama Eksekutor <span class="text-danger">*</span></label>
                        <input type="text" id="executor_name" name="executor_name" class="form-control" maxlength="100"
                               placeholder="Contoh: Budi - Tim Drainase" required>
                    </div>
                    <div class="mb-3">
                        <label for="executor_note" class="form-label">Catatan Perbaikan <span class="text-danger">*</span></label>
                        <textarea id="executor_note" name="executor_note" rows="3" class="form-control" maxlength="2000"
                                  placeholder="Jelaskan tindakan perbaikan yang dilakukan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-upload me-1"></i>Tandai Selesai</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = Array.from(document.querySelectorAll('[data-tab]'));
        const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));

        const setActiveTab = (tab) => {
            buttons.forEach((button) => {
                const isActive = button.dataset.tab === tab;
                button.classList.toggle('active', isActive);
                button.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                const isActive = panel.dataset.tabPanel === tab;
                panel.hidden = !isActive;
            });

            const url = new URL(window.location.href);
            if (url.searchParams.get('tab') !== tab) {
                url.searchParams.set('tab', tab);
                window.history.replaceState({}, '', url);
            }
        };

        buttons.forEach((button) => {
            button.addEventListener('click', function () {
                setActiveTab(this.dataset.tab);
            });
        });

        const activeTab = '{{ $activeTab }}';
        setActiveTab(activeTab);
    });

    const releaseModal = document.getElementById('releaseModal');
    if (releaseModal) {
        releaseModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            releaseModal.querySelector('form').action = button.dataset.url;
            releaseModal.querySelector('.js-title').textContent = button.dataset.title;
            const cb = document.getElementById('suspected_false');
            const note = document.getElementById('release_note');
            if (cb) cb.checked = false;
            if (note) note.value = '';
        });
    }

    const completeModal = document.getElementById('completeModal');
    if (completeModal) {
        const afterInput = document.getElementById('photo_after');
        const afterWrap = document.getElementById('photo-after-preview-wrap');
        const afterImg = document.getElementById('photo-after-preview');
        let afterUrl = null;

        afterInput?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (afterUrl) {
                URL.revokeObjectURL(afterUrl);
                afterUrl = null;
            }
            if (!file) {
                afterWrap?.classList.add('d-none');
                if (afterImg) afterImg.removeAttribute('src');
                return;
            }
            afterUrl = URL.createObjectURL(file);
            if (afterImg) afterImg.src = afterUrl;
            afterWrap?.classList.remove('d-none');
        });

        completeModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            completeModal.querySelector('form').action = button.dataset.url;
            completeModal.querySelector('.js-title').textContent = button.dataset.title;
        });

        completeModal.addEventListener('hidden.bs.modal', function () {
            if (afterUrl) {
                URL.revokeObjectURL(afterUrl);
                afterUrl = null;
            }
            if (afterInput) afterInput.value = '';
            afterWrap?.classList.add('d-none');
            if (afterImg) afterImg.removeAttribute('src');
        });
    }
</script>
@endpush