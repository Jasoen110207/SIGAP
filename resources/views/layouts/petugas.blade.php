<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Petugas') — SIGAP</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --bg: #f4f7fb;
            --panel: #ffffff;
            --panel-soft: #f8fafc;
            --line: #e2e8f0;
            --ink: #0f172a;
            --muted: #64748b;
            --navy-950: #0F294A;
            --navy-900: #1E3A5F;
            --amber-400: #fbbf24;
            --amber-500: #f59e0b;
            --shadow: 0 12px 28px rgba(15, 23, 42, .06);
            --sidebar-bg: linear-gradient(180deg, #0F294A 0%, #162C49 60%, #1E3A5F 100%);
            --sidebar-surface: rgba(255,255,255,0.06);
            --sidebar-border: rgba(255,255,255,0.10);
            --sidebar-text: #e2e8f0;
            --sidebar-text-soft: #94a3b8;
            --sidebar-text-strong: #ffffff;
            --sidebar-accent: #fbbf24;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background-color: var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        .btn-primary {
            --bs-btn-bg: #0F294A;
            --bs-btn-border-color: #0F294A;
            --bs-btn-hover-bg: #1E3A5F;
            --bs-btn-hover-border-color: #1E3A5F;
            --bs-btn-active-bg: #162C49;
            --bs-btn-active-border-color: #162C49;
            --bs-btn-disabled-bg: #0F294A;
            --bs-btn-disabled-border-color: #0F294A;
        }
        .admin-shell {
            min-height: 100vh;
            display: flex;
            background: var(--bg);
        }
        .admin-sidebar {
            width: 264px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            box-shadow: 4px 0 24px rgba(15, 41, 74, 0.08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .brand {
            display: flex;
            align-items: center;
            padding: 1.15rem 1.25rem 1.05rem;
            border-bottom: 1px solid rgba(251, 191, 36, 0.22);
            background: rgba(15, 23, 42, 0.16);
        }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }
        .brand-logo img {
            display: block;
            height: 40px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 6px 20px rgba(15, 23, 42, 0.25));
        }
        .nav-group { padding: 1rem .75rem; }
        .nav-label {
            color: var(--sidebar-text-soft);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: .35rem .75rem;
            margin-bottom: .5rem;
        }
        .admin-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: .35rem;
            width: 100%;
        }
        .admin-nav li {
            width: 100%;
        }
        .admin-nav .nav-button {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
            border-radius: 12px;
            padding: .75rem .85rem;
            color: var(--sidebar-text);
            font-weight: 600;
            font-size: .92rem;
            transition: .2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            overflow: hidden;
            text-decoration: none;
        }
        .admin-nav .nav-button:hover {
            background: rgba(255, 255, 255, 0.10);
            color: var(--sidebar-text-strong);
        }
        .admin-nav .nav-button.active {
            background: rgba(251, 191, 36, 0.14);
            color: var(--amber-400);
            font-weight: 700;
            border-left: 3px solid var(--sidebar-accent);
            padding-left: .72rem;
        }
        .admin-nav .nav-button .nav-label {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            min-width: 0;
            color: inherit;
            padding: 0;
            margin: 0;
            letter-spacing: 0;
            text-transform: none;
            font-size: inherit;
            font-weight: inherit;
        }
        .admin-nav .nav-button .nav-label i {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
            color: inherit;
        }
        .admin-nav .nav-button .nav-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .admin-nav .badge {
            min-width: 2.2rem;
            justify-content: center;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
        }
        .admin-user {
            margin-top: auto;
            border-top: 1px solid var(--sidebar-border);
            padding: 1rem .85rem 1.2rem;
            background: rgba(15, 23, 42, 0.14);
        }
        .admin-user-box {
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--sidebar-border);
            border-radius: 14px;
            padding: .75rem .8rem;
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .admin-user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(251, 191, 36, 0.16);
            border: 1px solid rgba(251, 191, 36, 0.35);
            color: var(--amber-400);
            display: grid;
            place-items: center;
            font-weight: 800;
            overflow: hidden;
            flex-shrink: 0;
        }
        .admin-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .admin-content {
            position: relative;
            flex: 1;
            min-width: 0;
            padding: 1.5rem 2rem 2.25rem;
            background-color: #f4f7fb;
            background-image:
                linear-gradient(180deg, rgba(244, 247, 251, 0.90) 0%, rgba(244, 247, 251, 0.95) 100%),
                url("{{ asset('img/batik.jpeg') }}");
            background-size: auto, 380px;
            background-repeat: repeat, repeat;
        }
        .admin-topbar {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(30, 58, 95, 0.10);
            border-left: 4px solid var(--amber-400);
            border-radius: 16px;
            padding: .9rem 1.2rem;
            margin-bottom: 1.35rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(8px);
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        }
        .topbar-kicker {
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--navy-900);
            margin-bottom: .15rem;
        }
        .topbar-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--ink);
            margin: 0;
        }
        .topbar-meta {
            color: var(--muted);
            font-size: .84rem;
        }
        .role-pill-sigap {
            display: inline-flex;
            align-items: center;
            padding: .35rem .8rem;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            background: rgba(251, 191, 36, 0.16);
            color: #0F294A;
            border: 1px solid rgba(245, 158, 11, 0.4);
        }
        .card-soft {
            border: 1px solid rgba(30, 58, 95, 0.09);
            background: var(--panel);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .stat-card {
            border: 1px solid rgba(30, 58, 95, 0.08);
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.045);
        }
        .tab-panel {
            display: block;
        }
        .petugas-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        .petugas-summary-chip {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .4rem .75rem;
            border-radius: 999px;
            background: rgba(15, 41, 74, 0.08);
            color: #0F294A;
            font-weight: 700;
            font-size: .75rem;
        }
        .photo-cover {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .photo-compare {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .label-chip {
            position: absolute;
            top: .5rem;
            left: .5rem;
            font-size: .7rem;
            font-weight: 700;
        }
        @media (max-width: 991.98px) {
            .admin-shell { flex-direction: column; }
            .admin-sidebar {
                width: 100%;
                border-right: 0;
                border-bottom: 1px solid var(--sidebar-border);
            }
            .admin-content { padding: 1rem; }
            .admin-topbar { flex-direction: column; align-items: flex-start; gap: .5rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $isDashboard = request()->routeIs('dashboard');
        $isProfile = request()->routeIs('petugas.profile*');
        $currentUser = auth()->user();
        $userPhoto = $currentUser->profile_photo_path ?? $currentUser->photo ?? $currentUser->avatar ?? null;
    @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="brand">
                <a href="{{ route('dashboard') }}" class="brand-logo" aria-label="Dashboard SIGAP">
                    <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}" alt="Logo SIGAP">
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-label">Navigasi</div>
                <ul class="admin-nav">
                    <li>
                        @if($isDashboard)
                            <button type="button" class="nav-button active" data-tab="tugas-saya" aria-selected="true">
                                <span class="nav-label">
                                    <i class="fa-solid fa-person-digging"></i>
                                    <span class="nav-text">Tugas Saya</span>
                                </span>
                                <span class="badge bg-warning text-dark rounded-pill">{{ isset($myReports) ? $myReports->count() : 0 }}</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard') }}#tugas-saya" class="nav-button">
                                <span class="nav-label">
                                    <i class="fa-solid fa-person-digging"></i>
                                    <span class="nav-text">Tugas Saya</span>
                                </span>
                            </a>
                        @endif
                    </li>
                    <li>
                        @if($isDashboard)
                            <button type="button" class="nav-button" data-tab="antrean-kategori" aria-selected="false">
                                <span class="nav-label">
                                    <i class="fa-solid fa-inbox"></i>
                                    <span class="nav-text">Antrean Kategori</span>
                                </span>
                                <span class="badge bg-white bg-opacity-10 text-white rounded-pill">{{ isset($queueReports) ? $queueReports->count() : 0 }}</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard') }}#antrean-kategori" class="nav-button">
                                <span class="nav-label">
                                    <i class="fa-solid fa-inbox"></i>
                                    <span class="nav-text">Antrean Kategori</span>
                                </span>
                            </a>
                        @endif
                    </li>
                    <li>
                        @if($isDashboard)
                            <button type="button" class="nav-button" data-tab="riwayat-selesai" aria-selected="false">
                                <span class="nav-label">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="nav-text">Riwayat Selesai</span>
                                </span>
                                <span class="badge bg-white bg-opacity-10 text-white rounded-pill">{{ isset($completedReports) ? $completedReports->total() : 0 }}</span>
                            </button>
                        @else
                            <a href="{{ route('dashboard') }}#riwayat-selesai" class="nav-button">
                                <span class="nav-label">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="nav-text">Riwayat Selesai</span>
                                </span>
                            </a>
                        @endif
                    </li>
                    <li>
                        <a href="{{ route('petugas.profile') }}" class="nav-button {{ $isProfile ? 'active' : '' }}">
                            <span class="nav-label">
                                <i class="fa-solid fa-user-gear"></i>
                                <span class="nav-text">Profil Saya</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-user">
                <div class="admin-user-box">
                    <div class="admin-user-avatar">
                        @if($userPhoto)
                            <img src="{{ str_starts_with($userPhoto, 'http') ? $userPhoto : asset('storage/' . ltrim($userPhoto, '/')) }}" alt="Foto Profil">
                        @else
                            {{ strtoupper(substr($currentUser->name ?? 'P', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold small text-truncate text-white">{{ $currentUser->name ?? 'Petugas' }}</div>
                        <div class="text-white-50 small">Petugas Lapangan</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-3 d-grid">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-content">
            <div class="admin-topbar">
                <div>
                    <div class="topbar-kicker">Tugas Lapangan · SIGAP</div>
                    <p class="topbar-title">@yield('title', 'Dashboard')</p>
                    <div class="topbar-meta">Sistem Informasi Gerak Aduan Publik</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="role-pill-sigap">Petugas</span>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hash = window.location.hash.replace('#', '');
            if (hash) {
                const targetBtn = document.querySelector(`.nav-button[data-tab="${hash}"]`);
                if (targetBtn) targetBtn.click();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>