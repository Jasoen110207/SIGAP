@extends('layouts.warga')

@section('title', 'Dashboard Warga')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
<style>
    #report-map {
        height: 240px;
        border-radius: .75rem;
        border: 1px solid #dfe6ee;
        margin-top: .75rem;
        z-index: 0;
    }
    .petugas-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: .75rem;
        padding: .65rem .85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }
    .petugas-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid #0F294A;
        background: #0F294A;
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 700;
        font-size: 1rem;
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
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card stat-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-[#0F294A] text-white px-6 py-4 rounded-t-2xl border-0 fw-bold">
                <i class="fa-solid fa-pen-to-square me-2"></i>Buat Laporan Baru
            </div>
            <div class="card-body">
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Laporan</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror" maxlength="150" required>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">— Pilih kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Jelaskan masalah secara rinci..." required>{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Alamat / Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}"
                               class="form-control @error('location') is-invalid @enderror"
                               placeholder="Contoh: Jl. Melati No. 5 RT 02/RW 03" required>
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                        <button type="button" id="btn-geo" class="btn btn-sm btn-outline-secondary mt-2">
                            <i class="fa-solid fa-location-crosshairs me-1"></i>Gunakan lokasi saya
                        </button>
                        <small id="geo-status" class="text-muted ms-1"></small>

                        <div id="report-map" aria-label="Peta untuk menandai lokasi masalah"></div>
                        <div class="form-text">Klik peta atau geser pin untuk menandai titik lokasi yang tepat.</div>
                    </div>
                    <div class="mb-3">
                        <label for="photo_before" class="form-label">Foto Bukti Awal</label>
                        <input type="file" id="photo_before" name="photo_before" accept="image/*"
                               class="form-control @error('photo_before') is-invalid @enderror" required>
                        <div class="form-text">JPG/PNG/WEBP, maksimal 4 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 bg-[#0F294A] hover:bg-[#1E3A5F] border-0">
                        <i class="fa-solid fa-paper-plane me-1"></i>Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card stat-card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold border-0 px-4 py-3">
                <i class="fa-solid fa-list-check me-2 text-[#0F294A]"></i>Laporanku
            </div>

            <div class="px-4 pb-3">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($statusTabs as $value => $label)
                        @php
                            $isActive = $selectedStatus === $value;
                            $count = $tabCounts[$value] ?? 0;
                        @endphp
                        <a href="{{ route('dashboard', ['status' => $value]) }}"
                           class="btn btn-sm d-inline-flex align-items-center gap-2 rounded-pill {{ $isActive ? 'bg-[#0F294A] text-white' : 'btn-outline-secondary text-secondary' }}">
                            <span>{{ $label }}</span>
                            <span class="badge rounded-pill {{ $isActive ? 'bg-white text-[#0F294A]' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="px-4 pb-4">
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
                            $waPhone = $report->petugas?->phone
                                ? preg_replace('/^0/', '62', preg_replace('/\D+/', '', $report->petugas->phone))
                                : null;
                            $beforeSrc = $report->photo_before_url ?: $fallbackPhoto;
                        @endphp

                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-light-subtle">
                            <div class="d-flex gap-3 align-items-start justify-content-between">
                                <div class="d-flex gap-3 align-items-center flex-grow-1 min-w-0">
                                    <img src="{{ $beforeSrc }}"
                                         onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                         class="w-16 h-16 rounded-xl object-fit-cover shadow-sm flex-shrink-0"
                                         alt="Foto laporan"
                                         style="width: 4rem; height: 4rem; object-fit: cover;">

                                    <div class="min-w-0 flex-grow-1">
                                        <div class="fw-bold text-dark text-truncate">{{ $report->title }}</div>
                                        <div class="small text-muted d-flex flex-wrap align-items-center gap-2 mt-1">
                                            <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                                            <span>{{ $report->category->name }}</span>
                                            <span>·</span>
                                            <span>{{ $report->created_at->format('d M Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                                    <span class="badge {{ $statusMeta['class'] }} rounded-pill">{{ $report->status_label }}</span>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#detail-{{ $report->id }}">
                                            <i class="fa-solid fa-eye me-1"></i>Detail
                                        </button>
                                        @if ($report->status === 'completed' && $report->rating === null)
                                            <button type="button" class="btn btn-sm btn-warning"
                                                    data-bs-toggle="modal" data-bs-target="#detail-{{ $report->id }}">
                                                <i class="fa-solid fa-star me-1"></i>Beri Rating
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Kartu Petugas Penanggung Jawab (ala Shopee) --}}
                            @if ($report->petugas && in_array($report->status, ['in_progress', 'completed'], true))
                                <div class="petugas-card mt-3">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        @if ($report->petugas->photo_url)
                                            <img src="{{ $report->petugas->photo_url }}" alt="Foto {{ $report->petugas->name }}" class="petugas-avatar">
                                        @else
                                            <div class="petugas-avatar">
                                                {{ strtoupper(substr($report->petugas->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="small text-muted" style="font-size: .75rem;">
                                                {{ $report->status === 'in_progress' ? 'Sedang ditangani oleh petugas' : 'Ditangani oleh petugas' }}
                                            </div>
                                            <div class="fw-bold text-dark text-truncate d-flex align-items-center gap-1">
                                                <span>{{ $report->petugas->name }}</span>
                                                <i class="fa-solid fa-circle-check text-primary small" title="Petugas Resmi Kelurahan"></i>
                                            </div>
                                            <div class="small text-muted">Tim {{ $report->category->name }} · Kelurahan Mojosongo</div>
                                        </div>
                                    </div>

                                    @if ($waPhone && $report->status === 'in_progress')
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Halo Pak/Bu ' . $report->petugas->name . ', saya pelapor aduan ' . $report->report_code . ' (' . $report->title . ') di SIGAP.') }}"
                                           target="_blank" rel="noopener"
                                           class="btn btn-sm btn-outline-success rounded-pill flex-shrink-0">
                                            <i class="fa-brands fa-whatsapp me-1"></i>Hubungi
                                        </a>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-3">
                                @if ($report->status !== 'rejected')
                                    <div class="progress mb-2" role="progressbar" aria-label="Progress laporan" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ $progress }}%; background-color: {{ $progressColor }};"></div>
                                    </div>
                                    <div class="d-flex justify-content-between gap-2 text-xs text-muted w-100">
                                        @foreach ($stepLabels as $index => $label)
                                            @php $isActive = $index <= ($stepIndex === false ? -1 : $stepIndex); @endphp
                                            <span class="text-center flex-fill text-nowrap {{ $isActive ? 'text-dark fw-semibold' : 'text-muted' }}">
                                                {{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($report->status === 'completed' && $report->rating)
                                    <div class="mt-2 small text-muted">
                                        @include('partials.stars', ['value' => $report->rating])
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="fa-regular fa-folder-open fa-2x d-block mb-2"></i>
                            Tidak ada laporan pada kategori ini.
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($reports->hasPages())
                <div class="card-footer bg-white border-0 px-4 pb-3 pt-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                        <small class="text-muted">
                            Showing {{ $reports->firstItem() }} to {{ $reports->lastItem() }} of {{ $reports->total() }} results
                        </small>
                        <div>{{ $reports->links('pagination::bootstrap-5') }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Detail + Tracking + Rating --}}
@foreach ($reports as $report)
    @php
        $modalStatusMeta = $statusStyles[$report->status_badge] ?? $statusStyles['secondary'];
        $modalBeforeSrc = $report->photo_before_url ?: $fallbackPhoto;
        $modalAfterSrc = $report->photo_after_url ?: $fallbackPhoto;
    @endphp
    <div class="modal fade" id="detail-{{ $report->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">{{ $report->title }}</h5>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <span class="badge text-bg-light border text-primary">{{ $report->report_code }}</span>
                            <span class="badge {{ $modalStatusMeta['class'] }}">{{ $report->status_label }}</span>
                            <span class="badge text-bg-secondary">{{ $report->category->name }}</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1"><i class="fa-solid fa-location-dot me-1 text-danger"></i>{{ $report->location }}</p>
                    <p class="text-muted small">Dikirim {{ $report->created_at->format('d M Y H:i') }}</p>
                    <p>{{ $report->description }}</p>

                    @if ($report->petugas && in_array($report->status, ['in_progress', 'completed'], true))
                        <div class="petugas-card mb-3 bg-light">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                @if ($report->petugas->photo_url)
                                    <img src="{{ $report->petugas->photo_url }}" alt="Foto {{ $report->petugas->name }}" class="petugas-avatar">
                                @else
                                    <div class="petugas-avatar">
                                        {{ strtoupper(substr($report->petugas->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="small text-muted">Petugas Penanggung Jawab</div>
                                    <div class="fw-bold text-dark">
                                        {{ $report->petugas->name }}
                                        <i class="fa-solid fa-circle-check text-primary small" title="Petugas Resmi Kelurahan"></i>
                                    </div>
                                    @if ($report->petugas->phone)
                                        <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $report->petugas->phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($report->status === 'rejected')
                        <div class="alert alert-danger">
                            <strong>Alasan penolakan:</strong><br>{{ $report->rejection_note }}
                        </div>
                    @endif

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="fw-semibold small mb-1">Foto Bukti Awal</div>
                            <img src="{{ $modalBeforeSrc }}"
                                 onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                 class="photo-modal img-fluid rounded"
                                 alt="Foto sebelum">
                        </div>
                        @if ($report->photo_after)
                            <div class="col-md-6">
                                <div class="fw-semibold small mb-1">Foto Bukti Selesai</div>
                                <img src="{{ $modalAfterSrc }}"
                                     onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';"
                                     class="photo-modal img-fluid rounded"
                                     alt="Foto sesudah">
                            </div>
                        @endif
                    </div>

                    @if ($report->status === 'completed')
                        <div class="border rounded p-3 bg-light mb-3">
                            <div><strong>Eksekutor Lapangan:</strong> {{ $report->executor_name }}</div>
                            <div><strong>Catatan perbaikan:</strong> {{ $report->executor_note }}</div>
                        </div>

                        @if ($report->rating === null)
                            <form action="{{ route('reports.rate', $report) }}" method="POST">
                                @csrf
                                <h6 class="fw-bold">Beri Penilaian</h6>
                                <div class="btn-group mb-3" role="group" aria-label="Rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <input type="radio" class="btn-check" name="rating" id="rate-{{ $report->id }}-{{ $i }}"
                                               value="{{ $i }}" autocomplete="off" required>
                                        <label class="btn btn-outline-warning" for="rate-{{ $report->id }}-{{ $i }}">
                                            {{ $i }} <i class="fa-solid fa-star"></i>
                                        </label>
                                    @endfor
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="review-{{ $report->id }}">Ulasan (opsional)</label>
                                    <textarea id="review-{{ $report->id }}" name="review" rows="3" class="form-control"
                                              maxlength="1000" placeholder="Bagaimana penanganan laporan Anda?"></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fa-solid fa-star me-1"></i>Kirim Penilaian
                                </button>
                            </form>
                        @else
                            <div>
                                <h6 class="fw-bold">Penilaian Anda</h6>
                                @include('partials.stars', ['value' => $report->rating])
                                @if ($report->review)
                                    <p class="mt-2 mb-0 fst-italic">"{{ $report->review }}"</p>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script>
    (function () {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const status = document.getElementById('geo-status');

        // Titik awal peta (sekitar Kelurahan Mojosongo, Surakarta).
        const defaultCenter = [-7.5470, 110.8420];

        const hasOld = latInput.value !== '' && lngInput.value !== '';
        const start = hasOld
            ? [parseFloat(latInput.value), parseFloat(lngInput.value)]
            : defaultCenter;

        const map = L.map('report-map').setView(start, hasOld ? 17 : 14);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker = null;

        function setPoint(lat, lng, pan) {
            latInput.value = lat.toFixed(8);
            lngInput.value = lng.toFixed(8);

            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function (e) {
                    const p = e.target.getLatLng();
                    setPoint(p.lat, p.lng, false);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }

            if (pan) {
                map.setView([lat, lng], Math.max(map.getZoom(), 17));
            }

            status.textContent = 'Titik lokasi tersimpan.';
        }

        if (hasOld) {
            setPoint(start[0], start[1], false);
        }

        map.on('click', function (e) {
            setPoint(e.latlng.lat, e.latlng.lng, false);
        });

        document.getElementById('btn-geo').addEventListener('click', function () {
    const btn = this;

    if (!navigator.geolocation) {
        status.textContent = 'Browser tidak mendukung geolokasi.';
        return;
    }

    btn.disabled = true;
    status.textContent = 'Mencari lokasi...';

    navigator.geolocation.getCurrentPosition(
        function (pos) {
            btn.disabled = false;
            setPoint(pos.coords.latitude, pos.coords.longitude, true);
        },
        function (err) {
            btn.disabled = false;

            if (err.code === err.PERMISSION_DENIED) {
                status.textContent = 'Izin lokasi ditolak. Aktifkan izin lokasi di browser atau klik peta manual.';
            } else if (err.code === err.TIMEOUT) {
                status.textContent = 'Waktu pencarian lokasi habis. Coba lagi atau klik peta manual.';
            } else {
                status.textContent = 'Gagal mengambil lokasi. Klik peta untuk menandai manual.';
            }
        },
        {
            enableHighAccuracy: true,
            timeout: 8000,
            maximumAge: 10000
        }
    );
});
    })();
</script>
@endpush
