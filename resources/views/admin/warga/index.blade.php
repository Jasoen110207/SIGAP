@extends('layouts.admin')

@section('title', 'Moderasi Warga')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-user-shield me-2 text-primary"></i>Moderasi Akun Warga
        </h4>
        <form method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                   placeholder="Cari nama, email, HP...">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        </form>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4">Warga</th>
                            <th class="text-center">Total Laporan</th>
                            <th class="text-center">Ditolak</th>
                            <th>Status / Alasan</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($wargaList as $warga)
                            <tr class="{{ $warga->is_active ? '' : 'table-secondary opacity-75' }}">
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $warga->name }}</div>
                                    <div class="small text-muted">{{ $warga->email }}</div>
                                    @if ($warga->phone)
                                        <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i>{{ $warga->phone }}</div>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">{{ $warga->reports_count ?? 0 }}</td>
                                <td class="text-center fw-semibold text-danger">{{ $warga->rejected_count ?? 0 }}</td>
                                <td>
                                    @if ($warga->is_active)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-danger">Nonaktif</span>
                                        @if ($warga->suspended_reason)
                                            <div class="small text-muted mt-1">{{ $warga->suspended_reason }}</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    @if ($warga->is_active)
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#suspendModal"
                                                data-url="{{ route('admin.warga.toggle', $warga) }}"
                                                data-name="{{ $warga->name }}">
                                            <i class="fa-solid fa-ban me-1"></i>Nonaktifkan
                                        </button>
                                    @else
                                        <form action="{{ route('admin.warga.toggle', $warga) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Aktifkan kembali akun warga ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="fa-solid fa-user-check me-1"></i>Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Belum ada data akun warga.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($wargaList->hasPages())
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-end">
                {{ $wargaList->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="suspendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-ban text-danger me-1"></i>Nonaktifkan Akun Warga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Nonaktifkan akun <strong class="js-warga-name"></strong>?</p>
                <label for="suspended_reason" class="form-label">Alasan penonaktifan</label>
                <textarea id="suspended_reason" name="suspended_reason" rows="3" class="form-control" maxlength="1000"
                          placeholder="Contoh: Berulang kali mengirim laporan palsu / tidak valid"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Nonaktifkan Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const suspendModal = document.getElementById('suspendModal');
    if (suspendModal) {
        suspendModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            suspendModal.querySelector('form').action = button.dataset.url;
            suspendModal.querySelector('.js-warga-name').textContent = button.dataset.name;
            const input = document.getElementById('suspended_reason');
            if (input) input.value = '';
        });
    }
</script>
@endpush