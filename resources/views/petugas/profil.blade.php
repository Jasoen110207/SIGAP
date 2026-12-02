@extends('layouts.petugas')

@section('title', 'Profil Saya')

@section('content')
@include('partials.profile-card', [
    'roleLabel' => 'Petugas Lapangan',
    'photoUpdateRoute' => 'petugas.profile.photo.update',
    'photoDestroyRoute' => 'petugas.profile.photo.destroy',
    'updateRoute' => 'petugas.profile.update',
])

<div class="card stat-card mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-person-digging me-1 text-primary"></i>Penugasan
    </div>
    <div class="card-body">
        <label class="form-label text-muted small mb-1">Kategori Tugas</label>
        <div class="fw-semibold">{{ auth()->user()->category->name ?? '-' }}</div>
        <div class="form-text mt-2">Kategori tugas diatur oleh admin kelurahan.</div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-header bg-white fw-bold">
        <i class="fa-solid fa-key me-1 text-primary"></i>Keamanan Akun
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">Ganti password secara berkala untuk menjaga keamanan akun Anda.</p>
        <a href="{{ route('password.change') }}" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square me-1"></i>Ganti Password
        </a>
    </div>
</div>
@endsection