@extends('layouts.admin')

@section('title', 'Daftar Laporan - SIGAP')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">Daftar Laporan Warga</h4>
            <p class="text-muted mb-0">Kelola dan pantau seluruh laporan masuk di SIGAP.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
            <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn btn-success btn-sm">Export CSV</a>
            <a href="{{ route('admin.reports.print', request()->query()) }}" target="_blank" class="btn btn-primary btn-sm">Cetak Rekap</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi (Pending)</option>
                        <option value="validated" @selected(request('status') === 'validated')>Tervalidasi</option>
                        <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dikerjakan</option>
                        <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="category_id" class="form-label">Filter Kategori</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) request('category_id') === (int) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-light border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode / Judul</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Petugas</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>{{ $report->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $report->title }}</div>
                                <small class="text-muted">{{ $report->report_code ?? ('#' . $report->id) }}</small>
                                @if ($report->status === 'pending' && $report->rejection_note)
                                    <div class="small text-warning mt-1">
                                        <i class="fa-solid fa-circle-info me-1"></i>{{ $report->rejection_note }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $report->category?->name ?? '-' }}</td>
                            <td>{{ $report->user?->name ?? '-' }}</td>
                            <td>{{ $report->petugas?->name ?? 'Belum ditugaskan' }}</td>
                            <td>{{ $report->location ?? '-' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $report->status_label ?? $report->status }}</span>
                            </td>
                            <td>{{ $report->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.reports.print-single', $report) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Cetak
                                </a>
                                <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus permanen laporan #{{ $report->id }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="card-footer">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
