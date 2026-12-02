@extends('layouts.warga')

@section('title', 'Profil Saya')

@section('content')
@include('partials.profile-card', [
    'roleLabel' => 'Warga',
    'photoUpdateRoute' => 'warga.profile.photo.update',
    'photoDestroyRoute' => 'warga.profile.photo.destroy',
    'updateRoute' => 'warga.profile.update',
])

<div class="card stat-card">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-key me-1 text-primary"></i>Password Akun
    </div>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label text-muted small mb-1">Password Saat Ini</label>
            <div class="fw-semibold">••••••••</div>
        </div>

        <form action="{{ route('password.change.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <div class="input-group">
                    <input type="password" id="current_password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="current_password" aria-label="Lihat password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <div class="input-group">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="Lihat password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="form-text">Minimal 8 karakter, kombinasi huruf besar, angka, dan simbol.</div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <div class="input-group">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="password_confirmation" aria-label="Lihat password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-pen-to-square me-1"></i>Update Password
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.getAttribute('data-toggle-password'));
                const icon = button.querySelector('i');
                if (!input || !icon) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
                button.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Lihat password');
            });
        });
    });
</script>
@endpush