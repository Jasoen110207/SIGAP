@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
@php
    $actionOptions = [
        'auth.login', 'auth.login_failed', 'auth.login_blocked', 'auth.logout', 'auth.register',
        'auth.password_changed', 'auth.password_reset', 'profile.updated',
        'report.created', 'report.validated', 'report.rejected', 'report.claimed',
        'report.released', 'report.completed', 'report.rated',
        'petugas.created', 'petugas.updated', 'petugas.activated', 'petugas.deactivated',
        'backup.created', 'backup.auto_created', 'backup.downloaded', 'backup.deleted',
    ];
@endphp
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 text-gray-800 fw-bold mb-0">Log Aktivitas</h1>
        <a href="{{ route('admin.audit-log.verify') }}" class="btn btn-outline-primary btn-sm fw-semibold">
            <i class="fa-solid fa-shield-halved me-1"></i>Verifikasi Integritas
        </a>
    </div>

    {{-- Section Form Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.audit-log.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="start_date" class="form-label text-muted small fw-semibold">Dari tanggal</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>

                <div class="col-md-2">
                    <label for="end_date" class="form-label text-muted small fw-semibold">Sampai tanggal</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>

                <div class="col-md-2">
                    <label for="action" class="form-label text-muted small fw-semibold">Jenis aksi</label>
                    <select id="action" name="action" class="form-select text-truncate">
                        <option value="">Semua</option>
                        @foreach ($actionOptions as $option)
                            <option value="{{ $option }}" @selected(request('action') === $option)>
                                {{ \App\Models\AuditLog::actionLabel($option) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="role" class="form-label text-muted small fw-semibold">Peran</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Semua</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Warga</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="search" class="form-label text-muted small fw-semibold">Cari</label>
                    <input type="text" id="search" name="search" class="form-control" placeholder="Nama / IP" value="{{ request('search') }}">
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary flex-fill fw-semibold">Filter</button>
                    @if(request()->hasAny(['start_date', 'end_date', 'action', 'role', 'search']))
                        <a href="{{ route('admin.audit-log.index') }}" class="btn btn-outline-secondary" title="Reset Filter">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Section Tabel Data Log --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 18%;">Waktu</th>
                            <th style="width: 22%;">Pelaku</th>
                            <th style="width: 20%;">Aksi</th>
                            <th style="width: 15%;">Objek</th>
                            <th style="width: 13%;">IP Address</th>
                            <th class="text-center pe-4" style="width: 12%;">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            {{-- Baris Utama --}}
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-semibold text-dark">{{ $log->created_at ? $log->created_at->translatedFormat('d M Y') : '—' }}</span>
                                    <br>
                                    <small class="text-muted">{{ $log->created_at ? $log->created_at->format('H:i:s') : '' }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $log->user_name ?? 'Sistem' }}</div>
                                    <small class="badge bg-secondary text-capitalize">{{ $log->user_role ?? 'System' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary px-2 py-1" title="{{ $log->action }}">
                                        {{ \App\Models\AuditLog::actionLabel($log->action) }}
                                    </span>
                                    <div class="small text-muted mt-1">{{ Str::limit($log->description, 40) }}</div>
                                </td>
                                <td>
                                    <span class="text-secondary fw-semibold">
                                        {{ $log->display_object }}
                                    </span>
                                </td>
                                <td>
                                    <code class="text-muted">{{ $log->ip_address ?? '127.0.0.1' }}</code>
                                </td>
                                <td class="text-center pe-4">
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#detail-log-{{ $log->id }}">
                                        Detail
                                    </button>
                                </td>
                            </tr>

                            {{-- Baris Detail Accordion --}}
                            <tr class="collapse bg-light" id="detail-log-{{ $log->id }}">
                                <td colspan="6" class="p-3 border-bottom">
                                    <div class="card card-body border-0 shadow-sm">
                                        <h6 class="fw-bold mb-2 text-primary">Rincian Perubahan Data</h6>

                                        @php
                                            $oldValues = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values ?? '[]', true);
                                            $newValues = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values ?? '[]', true);
                                            $allKeys = array_unique(array_merge(array_keys($oldValues ?? []), array_keys($newValues ?? [])));
                                        @endphp

                                        @if(count($allKeys) > 0)
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered bg-white mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width: 30%;">Field</th>
                                                            <th style="width: 35%;">Sebelum</th>
                                                            <th style="width: 35%;">Sesudah</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($allKeys as $key)
                                                            <tr>
                                                                <td class="fw-semibold text-secondary">{{ $key }}</td>
                                                                <td class="text-danger">{{ isset($oldValues[$key]) ? (is_array($oldValues[$key]) ? json_encode($oldValues[$key]) : $oldValues[$key]) : '—' }}</td>
                                                                <td class="text-success">{{ isset($newValues[$key]) ? (is_array($newValues[$key]) ? json_encode($newValues[$key]) : $newValues[$key]) : '—' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <p class="text-muted mb-0 small">Tidak ada perubahan atribut data langsung.</p>
                                        @endif

                                        <div class="small text-muted mt-3">
                                            <i class="fa-solid fa-link me-1"></i>Hash rantai:
                                            @if ($log->hash)
                                                <code title="{{ $log->hash }}">{{ substr($log->hash, 0, 16) }}…</code>
                                            @else
                                                <span>— (catatan lama, sebelum fitur hash chain)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <span>Tidak ada log aktivitas yang ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if(isset($logs) && $logs->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection