@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
<div class="auth-split-card">
    <aside class="auth-split-panel auth-split-brand">
        <div>
            <div class="auth-brand-mark">
                <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}" alt="Logo SIGAP">
            </div>
            <div class="auth-brand-title">SIGAP</div>
            <div class="auth-brand-subtitle">Sistem Informasi Gerak Aduan Publik</div>

            <ul class="auth-brand-list">
                <li>Buat akun dengan data diri singkat, lalu langsung bisa mengirim laporan.</li>
                <li>Laporan Anda diperiksa admin, dikerjakan petugas, dan statusnya bisa dipantau.</li>
                <li>Setelah selesai, beri penilaian dan ulasan untuk hasil pengerjaan.</li>
            </ul>
        </div>

        <a href="{{ url('/') }}" class="auth-back-link">← Kembali ke Halaman Utama</a>
    </aside>

    <section class="auth-split-panel auth-split-form">
        <div class="auth-role-badge">Pendaftaran Warga / Pelapor</div>
        <h1 class="auth-role-title">Buat Akun Warga</h1>
        <p class="auth-role-description">
            Buat akun untuk mulai melaporkan masalah di lingkungan Anda dan memantau penanganannya.
        </p>

        <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data" class="auth-form">
            @csrf

            <div class="d-flex flex-column align-items-center text-center mb-4">
                <div id="regAvatarInitial"
                     class="rounded-circle bg-primary-subtle text-primary align-items-center justify-content-center"
                     style="width:96px;height:96px;font-size:2rem;display:flex;">
                    <i class="fa-solid fa-user"></i>
                </div>
                <img id="regAvatarPreview" src="" alt="Preview foto"
                     class="rounded-circle border d-none"
                     style="width:96px;height:96px;object-fit:cover;">

                <input type="file" id="regPhoto" name="photo" accept="image/png,image/jpeg,image/webp" class="d-none">
                <label for="regPhoto" id="regPhotoLabel" class="btn btn-outline-secondary btn-sm mt-3 mb-0" style="cursor:pointer;">
                    <i class="fa-solid fa-camera me-1"></i>Pilih Foto Profil
                </label>
                <div class="form-text mt-2">JPG, PNG, atau WEBP. Maks 2 MB (opsional).</div>
                @error('photo')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required autofocus>
                @error('name')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">No. HP</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="form-control @error('phone') is-invalid @enderror" required>
                @error('phone')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea id="address" name="address" rows="3"
                          class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="Lihat password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                @enderror
                <div class="form-text">Minimal 8 karakter, harus ada huruf besar, angka, dan simbol.</div>
                <div id="password-strength" class="small mt-2 text-muted">Kekuatan password: belum dicek.</div>
                <ul class="small mt-2 mb-0 ps-3 text-muted">
                    <li data-rule="length">Panjang minimal 8 karakter</li>
                    <li data-rule="uppercase">Minimal 1 huruf besar</li>
                    <li data-rule="number">Minimal 1 angka</li>
                    <li data-rule="symbol">Minimal 1 simbol</li>
                </ul>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" required>
                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="password_confirmation" aria-label="Lihat password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div id="password-match" class="small mt-2 text-muted">Belum ada konfirmasi.</div>
            </div>

            <button type="submit" class="auth-btn-primary">
                <i class="fa-solid fa-user-plus me-2"></i>Daftar
            </button>
        </form>

        <div class="auth-divider">Akses</div>
        <div class="auth-form-links text-center">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const passwordConfirmationInput = document.getElementById('password_confirmation');
        const strengthText = document.getElementById('password-strength');
        const matchText = document.getElementById('password-match');

        function updatePasswordRules(value) {
            const rules = {
                length: value.length >= 8,
                uppercase: /[A-Z]/.test(value),
                number: /\d/.test(value),
                symbol: /[^A-Za-z0-9]/.test(value),
            };

            const ruleElements = document.querySelectorAll('[data-rule]');
            ruleElements.forEach((element) => {
                const key = element.dataset.rule;
                const passed = rules[key];
                element.classList.toggle('text-success', passed);
                element.classList.toggle('text-danger', !passed && value.length > 0);
                element.classList.toggle('text-muted', !passed && value.length === 0);
                element.innerHTML = `${element.textContent.replace(/:.*/, '')}: ${passed ? '✓' : '✗'}`;
            });

            const passedCount = Object.values(rules).filter(Boolean).length;
            if (!value) {
                strengthText.textContent = 'Kekuatan password: belum dicek.';
                strengthText.className = 'small mt-2 text-muted';
            } else if (passedCount === 4) {
                strengthText.textContent = 'Kekuatan password: kuat';
                strengthText.className = 'small mt-2 text-success';
            } else if (passedCount >= 2) {
                strengthText.textContent = 'Kekuatan password: cukup';
                strengthText.className = 'small mt-2 text-warning';
            } else {
                strengthText.textContent = 'Kekuatan password: lemah';
                strengthText.className = 'small mt-2 text-danger';
            }
        }

        function updateConfirmationState() {
            const value = passwordConfirmationInput.value;
            if (!value) {
                matchText.textContent = 'Belum ada konfirmasi.';
                matchText.className = 'small mt-2 text-muted';
                return;
            }

            if (value === passwordInput.value) {
                matchText.textContent = 'Password konfirmasi cocok.';
                matchText.className = 'small mt-2 text-success';
            } else {
                matchText.textContent = 'Password konfirmasi tidak cocok.';
                matchText.className = 'small mt-2 text-danger';
            }
        }

        passwordInput.addEventListener('input', function () {
            updatePasswordRules(this.value);
            updateConfirmationState();
        });

        passwordConfirmationInput.addEventListener('input', updateConfirmationState);
        updatePasswordRules(passwordInput.value);
        updateConfirmationState();

        // Preview foto profil
        const regPhoto = document.getElementById('regPhoto');
        const regPhotoLabel = document.getElementById('regPhotoLabel');
        const regPreview = document.getElementById('regAvatarPreview');
        const regInitial = document.getElementById('regAvatarInitial');

        if (regPhoto) {
            regPhoto.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB.');
                    this.value = '';
                    return;
                }

                regPreview.src = URL.createObjectURL(file);
                regPreview.classList.remove('d-none');
                if (regInitial) regInitial.style.display = 'none';
                if (regPhotoLabel) {
                    regPhotoLabel.innerHTML = '<i class="fa-solid fa-camera me-1"></i>Ganti Foto Profil';
                }
            });
        }

        // Toggle lihat password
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