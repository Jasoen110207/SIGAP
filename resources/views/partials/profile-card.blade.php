{{--
    Kartu profil (foto + data diri + form ubah data).
    Variabel: $roleLabel, $photoUpdateRoute, $photoDestroyRoute, $updateRoute
--}}
@php
    $profileUser = auth()->user();
    $photoUrl = $profileUser->photo ? url('/media/' . ltrim($profileUser->photo, '/')) : null;
    $hasEditErrors = $errors->hasAny(['name', 'phone', 'address']);
@endphp

<div class="card stat-card bg-white overflow-hidden mb-4">
    <div class="card-header bg-white fw-bold border-bottom px-4 py-3">
        <div class="text-uppercase fw-bold" style="font-size:.68rem;letter-spacing:.12em;color:#1E3A5F;">Akun Pengguna</div>
        <div class="mt-0.5"><i class="fa-solid fa-user me-1 text-warning"></i>Profil Saya</div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-3 text-center">
                @if ($photoUrl)
                    <img id="avatarPreview" src="{{ $photoUrl }}" alt="Foto profil"
                         class="rounded-circle mx-auto d-block border border-2"
                         style="width:96px;height:96px;object-fit:cover;border-color:#fbbf24 !important;">
                @else
                    <div id="avatarInitial"
                         class="rounded-circle align-items-center justify-content-center mx-auto"
                         style="width:96px;height:96px;font-size:2.2rem;font-weight:800;display:flex;background:rgba(15,41,74,0.08);color:#0F294A;border:2px solid rgba(251,191,36,0.5);">
                        {{ strtoupper(substr($profileUser->name ?? 'U', 0, 1)) }}
                    </div>
                    <img id="avatarPreview" src="" alt="Foto profil"
                         class="rounded-circle mx-auto d-none border border-2"
                         style="width:96px;height:96px;object-fit:cover;border-color:#fbbf24 !important;">
                @endif

                <form id="photoUploadForm" action="{{ route($photoUpdateRoute) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <input type="file" id="photoInput" name="photo" accept="image/png,image/jpeg,image/webp" class="d-none">
                    <div class="d-grid gap-2">
                        <label for="photoInput" id="pickPhotoLabel" class="btn btn-outline-secondary btn-sm mb-0 fw-semibold" style="cursor:pointer;">
                            <i class="fa-solid fa-camera me-1"></i>{{ $photoUrl ? 'Ganti Foto' : 'Pilih & Unggah Foto' }}
                        </label>
                        @if ($photoUrl)
                            <button type="submit" form="deletePhotoForm" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Hapus foto profil?')">
                                <i class="fa-solid fa-trash me-1"></i>Hapus Foto
                            </button>
                        @endif
                    </div>
                    <div class="form-text">JPG, PNG, atau WEBP. Maks 2 MB (otomatis tersimpan setelah dipilih).</div>
                    @error('photo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </form>

                <form id="deletePhotoForm" action="{{ route($photoDestroyRoute) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

            <div class="col-md-9">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Nama Lengkap</label>
                        <div class="fw-bold text-dark">{{ $profileUser->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Email</label>
                        <div class="fw-semibold text-break text-dark">{{ $profileUser->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Nomor Telepon</label>
                        <div class="fw-semibold text-dark">{{ $profileUser->phone ?: '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small mb-1">Role</label>
                        <div>
                            <span class="badge rounded-pill px-3 py-1" style="background:rgba(251,191,36,0.18);color:#0F294A;border:1px solid rgba(245,158,11,0.45);font-weight:700;">
                                {{ $roleLabel }}
                            </span>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small mb-1">Alamat</label>
                        <div class="fw-semibold text-dark">{{ $profileUser->address ?: '-' }}</div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-sm mt-3 px-3 fw-semibold"
                        data-bs-toggle="collapse" data-bs-target="#editProfile"
                        aria-expanded="{{ $hasEditErrors ? 'true' : 'false' }}" aria-controls="editProfile">
                    <i class="fa-solid fa-pen me-1"></i>Ubah Data
                </button>

                <div class="collapse {{ $hasEditErrors ? 'show' : '' }}" id="editProfile">
                    <hr>
                    <form action="{{ route($updateRoute) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="edit_name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="edit_name" name="name" value="{{ old('name', $profileUser->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edit_phone" class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" id="edit_phone" name="phone" value="{{ old('phone', $profileUser->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edit_address" class="form-label fw-semibold">Alamat</label>
                            <textarea id="edit_address" name="address" rows="3"
                                      class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $profileUser->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-text mb-3">Email tidak bisa diubah karena dipakai untuk masuk.</div>

                        <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark">
                            <i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                data-bs-toggle="collapse" data-bs-target="#editProfile">Batal</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const photoInput = document.getElementById('photoInput');
        const uploadForm = document.getElementById('photoUploadForm');
        const pickLabel = document.getElementById('pickPhotoLabel');
        const preview = document.getElementById('avatarPreview');
        const initial = document.getElementById('avatarInitial');

        if (!photoInput || !uploadForm) return;

        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                this.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            preview.classList.add('d-block');
            if (initial) initial.style.display = 'none';

            if (pickLabel) {
                pickLabel.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>Mengunggah...';
            }

            uploadForm.submit();
        });
    })();
</script>
