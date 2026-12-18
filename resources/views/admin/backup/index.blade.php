@extends('layouts.admin')

@section('title', 'Backup Data')

@section('content')
<div class="card stat-card mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-database me-1 text-primary"></i>Backup Data
    </div>
    <div class="card-body">
        <p class="mb-3">
            Backup berisi <strong>seluruh isi database</strong>
            @if ($zipAvailable)
                dan <strong>semua file upload</strong> (foto profil, foto laporan, dll) dalam satu file ZIP.
            @else
                dalam bentuk file SQL.
            @endif
        </p>

        @unless ($zipAvailable)
            <div class="alert alert-warning small">
                Ekstensi PHP <code>zip</code> belum aktif, jadi file upload tidak ikut dibackup. Aktifkan <code>extension=zip</code> di <code>php.ini</code> lalu restart server.
            </div>
        @endunless

        <form action="{{ route('admin.backup.store') }}" method="POST" id="backupForm" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary" id="backupBtn">
                <i class="fa-solid fa-cloud-arrow-down me-1"></i>Buat Backup Sekarang
            </button>
        </form>
        <a href="{{ route('admin.backup.audit') }}" class="btn btn-outline-secondary ms-2">
            <i class="fa-solid fa-file-shield me-1"></i>Ekspor Arsip Audit
        </a>

        <div class="form-text mt-3">
            File backup berisi data pribadi warga dan hash password. Simpan dengan aman dan jangan dibagikan sembarangan.
            Tabel sementara (sesi, cache, antrean) tidak ikut dibackup.
        </div>
        <div class="form-text">
            Backup otomatis berjalan setiap hari pukul 01.00 dan hanya menyimpan {{ $keep }} file otomatis terbaru
            (butuh penjadwal Laravel aktif). Backup manual tidak pernah dihapus otomatis.
        </div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-clock-rotate-left me-1 text-primary"></i>Riwayat Backup
    </div>
    <div class="card-body">
        @if (count($backups) === 0)
            <p class="text-muted mb-0">Belum ada backup. Klik "Buat Backup Sekarang" untuk membuat yang pertama.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th>Ukuran</th>
                            <th>Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($backups as $backup)
                            <tr>
                                <td class="text-break">
                                    {{ $backup['name'] }}
                                    @if ($backup['auto'])
                                        <span class="badge text-bg-secondary ms-1">Otomatis</span>
                                    @endif
                                </td>
                                <td>{{ $backup['size'] }}</td>
                                <td>{{ $backup['date'] }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.backup.download', $backup['name']) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-download me-1"></i>Unduh
                                    </a>
                                    <form action="{{ route('admin.backup.destroy', $backup['name']) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus file backup ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
<div class="card stat-card mt-4 border-start border-4 border-danger">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="fw-bold text-danger">
                <i class="fa-solid fa-broom me-1"></i>Hapus Laporan Lama
            </div>
            <div class="text-muted small">
                Bersihkan laporan percobaan atau yang sudah tidak diperlukan. Backup otomatis dibuat dulu.
            </div>
        </div>
        <a href="{{ route('admin.cleanup.index') }}" class="btn btn-outline-danger btn-sm">
            <i class="fa-solid fa-arrow-right me-1"></i>Buka
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('backupForm');
        const btn = document.getElementById('backupBtn');

        if (form && btn) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses, mohon tunggu...';
            });
        }
    });
</script>
@endpush
