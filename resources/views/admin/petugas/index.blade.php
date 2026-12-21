@extends('layouts.admin')

@section('title', 'Kelola Petugas')

@section('content')
@php
    $collection = $petugasList->getCollection();
    $freeCount = $collection->where('is_active', true)->where('active_count', 0)->count();
    $busyCount = $collection->where('is_active', true)->where('active_count', '>', 0)->count();

    $criticalSet = collect($criticalCategoryIds ?? []);
    $criticalSummaries = collect($categoryLoadSummary ?? [])->where('is_critical', true);

    $criticalQueuedReports = $queuedReports->filter(
        fn ($qReport) => $criticalSet->contains((int) $qReport->category_id)
    );
@endphp
<div class="container-fluid py-3">
    {{-- Header Section --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-users-gear me-2 text-primary"></i>Kelola Petugas Lapangan
            </h4>
            <div class="d-flex flex-wrap gap-2 small">
                <span class="badge text-bg-success">{{ $freeCount }} Kosong</span>
                <span class="badge text-bg-warning">{{ $busyCount }} Sedang Kerja</span>
                @if ($criticalSummaries->isNotEmpty())
                    <span class="badge text-bg-danger">{{ $criticalSummaries->count() }} Kategori Hampir Penuh / Penuh</span>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary fw-semibold shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i>Tambah Petugas
        </a>
    </div>

    {{-- Peringatan otomatis per kategori (muncul saat >= 80% sibuk, hilang otomatis saat free >= ambang) --}}
    @if ($criticalSummaries->isNotEmpty())
        <div class="alert alert-warning border-0 shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
            <div>
                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                <strong>Beban kategori tinggi:</strong>
                @foreach ($criticalSummaries as $sum)
                    <span class="badge text-bg-dark ms-1">
                        {{ $sum['category_name'] }}: {{ $sum['busy'] }}/{{ $sum['total'] }} sibuk ({{ $sum['free'] }} kosong)
                    </span>
                @endforeach
            </div>
            <span class="small text-muted">Otomatis hilang jika beban turun</span>
        </div>
    @endif

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Kategori</th>
                            <th class="text-center">Dipegang</th>
                            <th class="text-center">Selesai</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($petugasList as $petugas)
                            @php
                                $activeTasks = (int) ($petugas->active_count ?? 0);
                                $confirmMessage = $petugas->is_active
                                    ? 'Nonaktifkan akun ini? Laporan yang sedang dipegang akan dikembalikan ke antrean.'
                                    : 'Aktifkan kembali akun ini?';
                            @endphp
                            <tr class="{{ $petugas->is_active ? '' : 'table-secondary opacity-75' }}">
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $petugas->name }}</div>
                                    <div class="small text-muted">{{ $petugas->email }}</div>
                                    @if ($petugas->phone)
                                        <div class="small text-muted">
                                            <i class="fa-solid fa-phone me-1"></i>{{ $petugas->phone }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if ($petugas->category)
                                        <span class="badge text-bg-secondary fw-normal px-2 py-1">
                                            {{ $petugas->category->name }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-danger fw-normal px-2 py-1">Belum ada kategori</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold text-primary">
                                    {{ $activeTasks }}
                                </td>
                                <td class="text-center fw-semibold text-success">
                                    {{ $petugas->done_count ?? 0 }}
                                </td>
                                <td>
                                    @if (! $petugas->is_active)
                                        <span class="badge text-bg-dark px-2 py-1">Nonaktif</span>
                                    @elseif ($activeTasks === 0)
                                        <span class="badge text-bg-success px-2 py-1">Kosong</span>
                                    @else
                                        <span class="badge text-bg-warning px-2 py-1">Sedang Kerja</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('admin.petugas.edit', $petugas) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fa-solid fa-pen me-1"></i>Edit
                                    </a>

                                    <form action="{{ route('admin.petugas.toggle', $petugas) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('{{ $confirmMessage }}');">
                                        @csrf
                                        @method('PATCH')

                                        @if ($petugas->is_active)
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-user-slash me-1"></i>Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="fa-solid fa-user-check me-1"></i>Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-user-xmark display-6 d-block mb-2 text-secondary"></i>
                                    Belum ada data petugas. Klik <strong>"Tambah Petugas"</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination Footer --}}
        @if ($petugasList->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                {{ $petugasList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Antrean & Penugasan Manual: otomatis muncul hanya untuk kategori yang >= 80% sibuk --}}
    @if ($criticalQueuedReports->isNotEmpty())
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white fw-bold">
                <i class="fa-solid fa-hourglass-half me-1 text-warning"></i>Antrean Kategori Penuh (Penugasan Manual)
                <span class="badge text-bg-warning ms-1">{{ $criticalQueuedReports->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Laporan</th>
                            <th>Kategori</th>
                            <th class="pe-4" style="min-width: 300px;">Tugaskan ke Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($criticalQueuedReports as $qReport)
                            @php
                                $candidates = $activePetugasByCategory->get($qReport->category_id, collect());
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $qReport->title }}</div>
                                    <small class="text-muted">{{ $qReport->report_code }} · {{ $qReport->location }}</small>
                                </td>
                                <td>
                                    <span class="badge text-bg-secondary">{{ $qReport->category?->name }}</span>
                                </td>
                                <td class="pe-4">
                                    @if ($candidates->isEmpty())
                                        <span class="small text-muted">Belum ada petugas aktif untuk kategori ini.</span>
                                    @else
                                        <form action="{{ route('reports.assign', $qReport) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="petugas_id" class="form-select form-select-sm" required>
                                                <option value="">— Pilih petugas —</option>
                                                @foreach ($candidates as $cand)
                                                    @php
                                                        $candTasks = (int) ($cand->active_count ?? 0);
                                                        $candLabel = $candTasks === 0 ? 'Kosong' : 'Sibuk: ' . $candTasks;
                                                    @endphp
                                                    <option value="{{ $cand->id }}">
                                                        {{ $cand->name }} ({{ $candLabel }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary text-nowrap">Tugaskan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
