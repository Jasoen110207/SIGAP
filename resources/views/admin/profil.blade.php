@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
@include('partials.profile-card', [
    'roleLabel' => 'Admin Kelurahan',
    'photoUpdateRoute' => 'admin.profile.photo.update',
    'photoDestroyRoute' => 'admin.profile.photo.destroy',
    'updateRoute' => 'admin.profile.update',
])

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