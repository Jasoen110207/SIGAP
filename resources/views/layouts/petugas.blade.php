<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Petugas') - SIGAP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --bg: #f3f6fb;
            --panel: #ffffff;
            --panel-soft: #f8fafc;
            --line: #e2e8f0;
            --ink: #1f2937;
            --muted: #64748b;
            --primary: #1f5fbf;
            --primary-soft: rgba(31, 95, 191, .1);
            --success: #198754;
            --warning: #f59e0b;
            --danger: #dc3545;
            --shadow: 0 12px 30px rgba(15, 23, 42, .08);
            --sidebar-bg: #0F294A;
            --sidebar-surface: rgba(255,255,255,0.06);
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
            background: var(--bg);
            color: var(--ink);
            font-family: 'Public Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }
        .btn-primary {
            --bs-btn-bg: #0F294A;
            --bs-btn-border-color: #0F294A;
            --bs-btn-hover-bg: #1E3A5F;
            --bs-btn-hover-border-color: #1E3A5F;
            --bs-btn-active-bg: #112744;
            --bs-btn-active-border-color: #112744;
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
            width: 260px;
            flex-shrink: 0;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            box-shadow: 0 1px 0 rgba(15, 23, 42, 0.02);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .brand {
            display: flex;
            align-items: center;
            padding: 1.1rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.10);
            background: rgba(15, 23, 42, 0.12);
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
            filter: drop-shadow(0 6px 20px rgba(15, 23, 42, 0.22));
        }
        .nav-group { padding: 1rem .75rem; }
        .nav-label {
            color: var(--sidebar-text-soft);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .08em;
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
        .admin-nav li { width: 100%; }
        .admin-nav .nav-button,
        .admin-nav .nav-link-item {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
            text-decoration: none;
            border-radius: 12px;
            padding: .75rem .8rem;
            color: var(--sidebar-text);
            font-weight: 600;
            transition: .2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            overflow: hidden;
        }
        .admin-nav .nav-button:hover,
        .admin-nav .nav-button.active,
        .admin-nav .nav-link-item:hover,
        .admin-nav .nav-link-item.active {
            background: rgba(255, 255, 255, 0.12);
            color: var(--sidebar-text-strong);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02);
        }
        .admin-nav .nav-button.active,
        .admin-nav .nav-link-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: var(--sidebar-text-strong);
            font-weight: 700;
            border-left: 3px solid var(--sidebar-accent);
            padding-left: .7rem;
        }
        .admin-nav .nav-button .nav-label,
        .admin-nav .nav-link-item .nav-label {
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
        .admin-nav .nav-button .nav-label i,
        .admin-nav .nav-link-item .nav-label i {
            width: 18px;
            text-align: center;
            flex-shrink: 0;
            color: inherit;
        }
        .admin-nav .nav-button .nav-text,
        .admin-nav .nav-link-item .nav-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .admin-nav .badge {
            min-width: 1.75rem;
            padding: .25rem .5rem;
            justify-content: center;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            font-size: .72rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .admin-user {
            margin-top: auto;
            border-top: 1px solid var(--sidebar-border);
            padding: 1rem .85rem 1.2rem;
            background: rgba(255,255,255,0.02);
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
            background: linear-gradient(135deg, rgba(255,255,255,0.18), rgba(255,255,255,0.08));
            color: var(--sidebar-text-strong);
            display: grid;
            place-items: center;
            font-weight: 700;
            overflow: hidden;
        }
        .admin-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .admin-content {
            flex: 1;
            min-width: 0;
            max-width: 100%;
            overflow-x: clip;
            padding: 1.5rem 2rem 2rem;
        }
        .stat-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: var(--shadow);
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
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $navUser = auth()->user();
        if (isset($petugasCounts) && is_array($petugasCounts)) {
            $navCounts = $petugasCounts;
        } elseif ($navUser && $navUser->category_id) {
            $navCounts = [
                'my' => \App\Models\Report::where('category_id', $navUser->category_id)
                    ->where('status', \App\Models\Report::STATUS_IN_PROGRESS)
                    ->where('petugas_id', $navUser->id)
                    ->count(),
                'queue' => \App\Models\Report::where('category_id', $navUser->category_id)
                    ->where('status', \App\Models\Report::STATUS_VALIDATED)
                    ->whereNull('petugas_id')
                    ->count(),
                'completed' => \App\Models\Report::where('category_id', $navUser->category_id)
                    ->where('status', \App\Models\Report::STATUS_COMPLETED)
                    ->count(),
            ];
        } else {
            $navCounts = ['my' => 0, 'queue' => 0, 'completed' => 0];
        }

        $myCount = (int) ($navCounts['my'] ?? 0);
        $queueCount = (int) ($navCounts['queue'] ?? 0);
        $completedCount = (int) ($navCounts['completed'] ?? 0);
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
                        <a href="{{ route('dashboard', ['tab' => 'tugas-saya']) }}"
                           data-tab="tugas-saya"
                           class="nav-link-item {{ request()->routeIs('dashboard') && request('tab', 'tugas-saya') === 'tugas-saya' ? 'active' : '' }}">
                            <span class="nav-label">
                                <i class="fa-solid fa-person-digging" aria-hidden="true"></i>
                                <span class="nav-text">Tugas Saya</span>
                            </span>
                            @if ($myCount > 0)
                                <span class="badge text-bg-primary">{{ $myCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard', ['tab' => 'antrean-kategori']) }}"
                           data-tab="antrean-kategori"
                           class="nav-link-item {{ request()->routeIs('dashboard') && request('tab') === 'antrean-kategori' ? 'active' : '' }}">
                            <span class="nav-label">
                                <i class="fa-solid fa-inbox" aria-hidden="true"></i>
                                <span class="nav-text">Antrean Kategori</span>
                            </span>
                            @if ($queueCount > 0)
                                <span class="badge text-bg-info">{{ $queueCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard', ['tab' => 'riwayat-selesai']) }}"
                           data-tab="riwayat-selesai"
                           class="nav-link-item {{ request()->routeIs('dashboard') && request('tab') === 'riwayat-selesai' ? 'active' : '' }}">
                            <span class="nav-label">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                <span class="nav-text">Riwayat Selesai</span>
                            </span>
                            @if ($completedCount > 0)
                                <span class="badge text-bg-success">{{ $completedCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('petugas.profile') }}"
                           class="nav-link-item {{ request()->routeIs('petugas.profile*') ? 'active' : '' }}">
                            <span class="nav-label">
                                <i class="fa-solid fa-user-gear" aria-hidden="true"></i>
                                <span class="nav-text">Profil Saya</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-user">
                @php
                    $petugasPhotoUrl = $navUser?->photo ? url('/media/' . ltrim($navUser->photo, '/')) : null;
                @endphp
                <div class="admin-user-box">
                    <div class="admin-user-avatar">
                        @if ($petugasPhotoUrl)
                            <img src="{{ $petugasPhotoUrl }}" alt="Foto profil">
                        @else
                            {{ strtoupper(substr($navUser?->name ?? 'P', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold small text-truncate text-white">{{ $navUser?->name ?? 'Petugas' }}</div>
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
    @stack('scripts')
</body>
</html>
