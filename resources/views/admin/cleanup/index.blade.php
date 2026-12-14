@extends('layouts.admin')

@section('title', 'Bersihkan Data Laporan')

@section('content')
<div class="card stat-card mb-4 border-start border-4 border-danger">
    <div class="card-header bg-white fw-bold text-danger">
        <i class="fa-solid fa-triangle-exclamation me-1"></i>Hapus Laporan Lama
    </div>
    <div class="card-body">
        <p class="mb-2">
            Fitur ini <strong>menghapus laporan secara permanen</strong> beserta foto sebelum dan sesudahnya.
            Setelah dihapus, laporan tidak tampil lagi di dashboard warga, petugas, admin, maupun halaman utama.
        </p>
        <p class="text-muted small mb-0">
            Log Aktivitas tidak ikut dihapus. Disarankan membiarkan opsi backup otomatis tetap aktif.
        </p>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body">
        <form action="{{ route('admin.cleanup.run') }}" method="POST" id="cleanupForm">
            @csrf

            <div class="mb-4">
                <div class="form-label fw-semibold">Laporan yang dihapus</div>

                @foreach ($scopes as $key => $label)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="scope" id="scope_{{ $key }}" value="{{ $key }}"
                               @checked(old('scope') === $key) @disabled($counts[$key] === 0)>
                        <label class="form-check-label" for="scope_{{ $key }}">
                            {{ $label }}
                            <span class="badge text-bg-light border ms-1">{{ $counts[$key] }} laporan</span>
                        </label>
                    </div>
                @endforeach

                @error('scope')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="make_backup" id="make_backup" value="1" checked>
                <label class="form-check-label" for="make_backup">
                    Buat backup otomatis sebelum menghapus (disarankan)
                </label>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="confirm" class="form-label">Ketik <code>HAPUS</code> untuk konfirmasi</label>
                    <input type="text" id="confirm" name="confirm" autocomplete="off"
                           class="form-control @error('confirm') is-invalid @enderror" required>
                    @error('confirm')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Password admin</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-danger" id="cleanupBtn">
                <i class="fa-solid fa-trash me-1"></i>Hapus Laporan
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('cleanupForm');
        const btn = document.getElementById('cleanupBtn');

        if (!form) return;

        form.addEventListener('submit', function (event) {
            const scope = form.querySelector('input[name="scope"]:checked');

            if (!scope) {
                event.preventDefault();
                alert('Pilih dulu laporan mana yang akan dihapus.');
                return;
            }

            if (!confirm('Yakin menghapus laporan yang dipilih? Tindakan ini tidak bisa dibatalkan.')) {
                event.preventDefault();
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
        });
    });
</script>
@endpush
