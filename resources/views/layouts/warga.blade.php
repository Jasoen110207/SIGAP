<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Warga') — SIGAP</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}?v=1">
    <link rel="shortcut icon" href="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}?v=1">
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
            --sidebar-border: rgba(255,255,255,0.10);
            --sidebar-text: #e2e8f0;
            --sidebar-text-soft: #94a3b8;
            --sidebar-text-strong: #ffffff;
            --sidebar-accent: #fbbf24;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { max-width: 100%; overflow-x: clip; }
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
            width: 100%;
            max-width: 100%;
            display: flex;
            background: var(--bg);
            overflow-x: clip;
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
            border-bottom: 1px solid var(--sidebar-border);
            border-bottom-color: rgba(251, 191, 36, 0.22);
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
            padding: 0 .75rem;
            display: grid;
            gap: .35rem;
            width: 100%;
            overflow: hidden;
        }
        .admin-nav li { width: 100%; }
        .admin-nav a {
            display: flex;
            align-items: center;
            gap: .75rem;
            width: 100%;
            padding: .75rem .85rem;
            border-radius: 12px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-weight: 600;
            font-size: .92rem;
            transition: .2s ease;
            overflow: hidden;
        }
        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.10);
            color: var(--sidebar-text-strong);
        }
        .admin-nav a.active {
            background: rgba(251, 191, 36, 0.14);
            color: var(--amber-400);
            font-weight: 700;
            border-left: 3px solid var(--sidebar-accent);
            padding-left: .72rem;
        }
        .admin-nav a .nav-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
            color: var(--sidebar-text-strong);
        }
        .admin-user-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(251, 191, 36, 0.16);
            border: 1px solid rgba(251, 191, 36, 0.35);
            color: var(--amber-400);
            display: grid;
            place-items: center;
            font-weight: 800;
            overflow: hidden;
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
            max-width: 100%;
            overflow-x: clip;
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
        .report-thumb {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
        }
        .photo-modal {
            width: 100%;
            max-height: 260px;
            object-fit: cover;
            border-radius: 10px;
        }
        .status-steps {
            display: flex;
            justify-content: space-between;
            gap: 0.35rem;
            margin-top: 0.55rem;
            font-size: 0.7rem;
            line-height: 1.3;
        }
        .status-steps span {
            display: inline-block;
            text-align: center;
            flex: 1;
            min-width: 0;
            letter-spacing: 0.02em;
        }
        /* Pagination mobile fix */
        .pagination {
            flex-wrap: wrap;
            gap: .25rem;
            margin-bottom: 0;
        }
        @media (max-width: 575.98px) {
            nav[aria-label="Pagination Navigation"] .d-sm-none {
                display: flex !important;
                width: 100%;
                gap: .5rem;
            }
            nav[aria-label="Pagination Navigation"] .d-sm-none .page-link {
                flex: 1 1 0;
                min-width: 0;
                border-radius: .5rem !important;
                padding: .45rem .65rem;
                font-size: .82rem;
                text-align: center;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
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
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('warga.profile') }}" class="{{ request()->routeIs('warga.profile') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                            <span class="nav-text">Profil Saya</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-user">
                @php
                    $wargaPhotoUrl = auth()->user()?->photo ? url('/media/' . ltrim(auth()->user()->photo, '/')) : null;
                @endphp
                <div class="admin-user-box">
                    <div class="admin-user-avatar">
                        @if ($wargaPhotoUrl)
                            <img src="{{ $wargaPhotoUrl }}" alt="Foto profil">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'W', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold small text-truncate text-white">{{ auth()->user()->name ?? 'Warga' }}</div>
                        <div class="text-white-50 small">Warga</div>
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
                    <div class="topbar-kicker">Portal Warga · SIGAP</div>
                    <p class="topbar-title">@yield('title', 'Dashboard')</p>
                    <div class="topbar-meta">Sistem Informasi Gerak Aduan Publik</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="role-pill-sigap">Warga</span>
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

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
