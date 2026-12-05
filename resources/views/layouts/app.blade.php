@php
    // ====== DATA KONTAK FOOTER: ubah di sini saja ======
    $kontak = [
        'telepon_tampil'  => '+62 89678522459',
        'telepon_link'    => '+6289678522459',
        'email'           => 'sigapkel@gmail.com',
        'instagram_label' => 'Sigap_kel',
        'instagram_url'   => 'https://instagram.com/iamtias._',
        'website_url'     => null, // isi dengan alamat website kelurahan, kalau kosong linknya disembunyikan
    ];
    $isPublicLayout = request()->routeIs([
        'landing',
        'login',
        'login.attempt',
        'register',
        'register.store',
        'password.request',
        'password.email',
        'password.reset',
        'password.update',
        'petugas.login',
        'petugas.login.attempt',
        'admin.login',
        'admin.login.attempt',
    ]);
    $showDashboardHeader = request()->routeIs('dashboard') && auth()->check();
    $isLandingPage = request()->routeIs('landing');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIGAP') — Sistem Informasi Gerak Aduan Publik</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --ink: #1c2733;
            --muted: #5b6773;
            --line: #dfe3e8;
            --bg: #f6f7f8;
            --navy-900: #1E3A5F;
            --navy-800: #162C49;
            --navy-50: #edf4ff;
            --slate-700: #475569;
            --slate-300: #cbd5e1;
            --slate-900: #0f172a;
            --amber-500: #f59e0b;
            --nav-bg: #0e3b3d;
            --nav-bg-soft: #123f41;
            --nav-accent: #e7f4f4;
            --nav-accent-strong: #ffffff;
            --nav-muted: rgba(255,255,255,.75);
            --bs-primary: #1E3A5F;
            --bs-primary-rgb: 30, 58, 95;
            --bs-link-color: #1E3A5F;
            --bs-link-color-rgb: 30, 58, 95;
            --bs-link-hover-color: #162C49;
            --bs-link-hover-color-rgb: 22, 44, 73;
            --bs-body-color: #1c2733;
            --bs-body-font-family: 'Plus Jakarta Sans', 'Public Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bg-soft: #f8fafc;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --text-strong: #0f172a;
            --text-muted: #475569;
            --emerald-700: #16332e;
            --line-soft: rgba(15, 23, 42, 0.08);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', 'Public Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        section[id], div[id] {
            scroll-margin-top: 88px;
        }

        .btn-primary {
            --bs-btn-bg: #1E3A5F; --bs-btn-border-color: #1E3A5F;
            --bs-btn-hover-bg: #162C49; --bs-btn-hover-border-color: #162C49;
            --bs-btn-active-bg: #112744; --bs-btn-active-border-color: #112744;
            --bs-btn-disabled-bg: #1E3A5F; --bs-btn-disabled-border-color: #1E3A5F;
        }
        .btn-outline-primary {
            --bs-btn-color: #1E3A5F; --bs-btn-border-color: #1E3A5F;
            --bs-btn-hover-bg: #1E3A5F; --bs-btn-hover-border-color: #1E3A5F;
            --bs-btn-active-bg: #162C49; --bs-btn-active-border-color: #162C49;
        }

        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1030;
            background: #123B5D;
            box-shadow: 0 2px 10px rgba(18, 59, 93, 0.12);
            border-bottom: 1px solid rgba(234, 242, 248, 0.10);
            transition: background-color .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .site-header.landing-navbar {
            background: transparent;
            box-shadow: none;
            border-bottom: 0;
        }

        .site-header.navbar-solid,
        .site-header.landing-navbar.navbar-solid {
            background: #123B5D;
            box-shadow: 0 3px 12px rgba(18, 59, 93, 0.16);
            border-bottom: 1px solid rgba(234, 242, 248, 0.12);
        }

        .site-header .navbar {
            min-height: 72px;
        }

        .site-header .container,
        .site-header .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: none;
            gap: 1rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .site-header .navbar-nav {
            align-items: center;
            margin-left: auto;
            margin-right: 0;
        }

        .site-header .navbar-collapse {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-left: auto;
            flex-grow: 1;
        }

        .brand-identity {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: .25rem 0;
        }

        .brand-logo-img {
            display: block;
            height: 42px;
            width: auto;
            max-width: 240px;
            object-fit: contain;
            filter: drop-shadow(0 4px 16px rgba(0,0,0,.08));
        }

        @media (max-width: 991.98px) {
            .site-header .container,
            .site-header .container-fluid {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .brand-logo-img {
                height: 34px;
                max-width: 180px;
            }
        }

        .site-header .nav-link {
            position: relative;
            color: #EAF2F8;
            font-weight: 600;
            font-size: .9rem;
            padding: .85rem .85rem;
            transition: color .2s ease;
            white-space: nowrap;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link:focus-visible {
            color: #38BFA0;
            text-decoration: none;
            outline: none;
        }

        .site-header .nav-link.active {
            color: #EAF2F8;
            font-weight: 700;
        }

        .site-header .nav-link::after {
            content: "";
            position: absolute;
            left: .85rem;
            right: .85rem;
            bottom: .4rem;
            height: 2px;
            background: #F59E0B;
            border-radius: 999px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .2s ease;
        }

        .site-header .nav-link:hover::after,
        .site-header .nav-link:focus-visible::after {
            background: #38BFA0;
            transform: scaleX(1);
        }

        .site-header .nav-link.active::after {
            background: #F59E0B;
            transform: scaleX(1);
        }

        @media (max-width: 991.98px) {
            .brand-name {
                font-size: 1.1rem;
            }

            .brand-sub {
                display: none;
            }

            .site-header .navbar-collapse {
                padding-top: .75rem;
                display: block;
                margin-left: 0;
                width: 100%;
                flex-grow: 0;
            }

            .site-header .navbar-nav {
                align-items: flex-start;
                width: 100%;
                margin: 0;
            }

            .site-header .nav-link {
                padding-left: .25rem;
                padding-right: .25rem;
            }

            .site-header .nav-link::after {
                left: 0;
                right: 0;
            }
        }

        .app-auth-header {
            position: sticky;
            top: 0;
            z-index: 1040;
            background: linear-gradient(180deg, #0f294a 0%, #102847 100%);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .app-auth-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-height: 76px;
            padding-top: .6rem;
            padding-bottom: .6rem;
        }

        .app-auth-brand {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .app-auth-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
            padding: .3rem;
        }

        .app-auth-brand span {
            font-size: .9rem;
            line-height: 1.1;
        }

        .app-auth-summary {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #e2e8f0;
            margin-left: auto;
            margin-right: auto;
        }

        .app-auth-summary small {
            display: block;
            color: rgba(255,255,255,0.72);
            letter-spacing: .05em;
            text-transform: uppercase;
            font-size: .68rem;
            font-weight: 700;
        }

        .app-auth-summary strong {
            display: block;
            color: #ffffff;
            font-size: 1rem;
            line-height: 1.2;
        }

        .app-auth-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(251, 191, 36, 0.16);
            color: #fce7a5;
            border: 1px solid rgba(251, 191, 36, 0.32);
            border-radius: 999px;
            padding: .35rem .7rem;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .app-auth-logout {
            margin-left: auto;
        }

        .app-auth-logout .btn {
            border-radius: 999px;
            padding: .6rem 1rem;
            font-weight: 600;
        }

        .app-auth-main {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        @media (max-width: 767.98px) {
            .app-auth-header-inner {
                flex-wrap: wrap;
                justify-content: center;
                padding-top: .75rem;
                padding-bottom: .75rem;
            }

            .app-auth-summary {
                width: 100%;
                justify-content: center;
                text-align: center;
                margin: 0;
            }

            .app-auth-logout {
                margin-left: 0;
            }
        }

        .site-nav .nav-link { color: var(--muted); }
        .site-nav .nav-link:hover,
        .site-nav .nav-link.active { color: var(--ink); }
        .site-nav .nav-link.active { font-weight: 600; }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            margin-right: .5rem;
            padding: .4rem .8rem;
            border-radius: 999px;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .brand-logo:hover {
            transform: translateY(-1px);
            text-decoration: none;
        }
        .brand-word {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            line-height: 1;
            background: linear-gradient(135deg, #1E3A5F 0%, #2d9cdb 35%, #1d4ed8 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 8px 20px rgba(30, 58, 95, 0.18);
        }

        .stat-card { border: 0; box-shadow: 0 2px 10px rgba(0, 0, 0, .06); }
        .report-thumb { width: 56px; height: 56px; object-fit: cover; border-radius: .5rem; }
        .photo-cover { width: 100%; height: 180px; object-fit: cover; }
        .photo-compare { width: 100%; height: 150px; object-fit: cover; }
        .photo-modal { width: 100%; max-height: 320px; object-fit: cover; border-radius: .5rem; }
        .label-chip {
            position: absolute; top: .5rem; left: .5rem;
            font-size: .7rem; font-weight: 600;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        .footer-batik {
            background-color: #0F294A;
            background-image:
                linear-gradient(180deg, rgba(15,41,74,.62) 0%, rgba(11,29,53,.80) 100%),
                url('/img/batik.jpeg');
            background-size: auto, 420px;
            background-repeat: no-repeat, repeat;
        }

        .lp-layout-main {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .site-header {
            height: 72px;
        }

        .site-header .container {
            min-height: 72px;
        }

        @media (max-width: 991.98px) {
            .lp-layout-main { padding-top: 0; }

            .site-header,
            .site-header .navbar {
                height: auto;
            }

            .site-header.landing-navbar:not(.navbar-solid) .navbar-collapse {
                background: transparent;
                border-top: 0;
                margin: 0 -1rem;
                padding: .5rem 1rem 1rem;
            }
        }

        .site-header.landing-navbar:not(.navbar-solid) .navbar-collapse {
            background: rgba(18, 59, 93, 0.20);
            border-top: 0;
            margin: 0 -1rem;
            padding: .5rem 1rem 1rem;
        }

        /* Paksa menu navbar tampil di desktop (mengatasi konflik class .collapse Tailwind vs Bootstrap) */
        @media (min-width: 992px) {
            .site-header .navbar-collapse.collapse {
                display: flex !important;
                visibility: visible !important;
            }
        }
    </style>
    @if ($isPublicLayout)
    <style>
        body {
            background-color: #f6f7f8;
            background-image:
                linear-gradient(rgba(255,255,255,.82), rgba(255,255,255,.82)),
                url('/img/batik.jpeg');
            background-size: auto, 380px;
            background-repeat: no-repeat, repeat;
        }
    </style>
    @endif
    @stack('styles')
</head>
<body>

@if ($showDashboardHeader)
<header class="app-auth-header">
    <div class="container app-auth-header-inner">
        <a class="app-auth-brand" href="{{ route('dashboard') }}" aria-label="Dashboard SIGAP">
            <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}" alt="Logo SIGAP">
            <span>SIGAP</span>
        </a>

        <div class="app-auth-summary">
            <span class="app-auth-badge">{{ auth()->user()->role ?? 'Petugas' }}</span>
            <div>
                <small>Petugas</small>
                <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong>
            </div>
        </div>

        <div class="app-auth-logout">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light btn-sm fw-semibold">
                    <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>
</header>
@endif

@if ($isPublicLayout)
<nav class="navbar navbar-expand-lg site-header sticky top-0 z-50" aria-label="Navigasi utama">
    <div class="container flex items-center justify-between w-full px-6 md:px-12">
        <a class="brand-identity" href="{{ $isLandingPage ? '#top' : url('/') }}" aria-label="Beranda SIGAP">
            <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}"
                 alt="Logo SIGAP"
                 class="brand-logo-img h-8 md:h-10"
                 loading="eager">
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon" style="filter: brightness(10);"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav gap-lg-1 ms-auto mb-0 items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#top' : url('/') }}" @if($isLandingPage) data-scroll-link @endif>Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#cara-kerjanya' : url('/#cara-kerjanya') }}" @if($isLandingPage) data-scroll-link @endif>Prosedur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#yang-bisa-dilaporkan' : url('/#yang-bisa-dilaporkan') }}" @if($isLandingPage) data-scroll-link @endif>Ruang Lingkup</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#visi-misi' : url('/#visi-misi') }}" @if($isLandingPage) data-scroll-link @endif>Visi & Misi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#hasil-pekerjaan' : url('/#hasil-pekerjaan') }}" @if($isLandingPage) data-scroll-link @endif>Capaian Kinerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#rating-warga' : url('/#rating-warga') }}" @if($isLandingPage) data-scroll-link @endif>Rating</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ $isLandingPage ? '#faq' : url('/#faq') }}" @if($isLandingPage) data-scroll-link @endif>FAQ</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full bg-amber-500 px-4 py-1.5 text-sm font-bold text-slate-900 transition hover:bg-amber-400">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-amber-500 px-4 py-1.5 text-sm font-bold text-slate-900 transition hover:bg-amber-400">
                            Masuk
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
@endif

<main class="{{ $isLandingPage ? 'lp-layout-main' : ($showDashboardHeader ? 'container app-auth-main py-4' : 'container py-4') }}" id="pageMain">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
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
</main>

@if ($isPublicLayout)
<footer class="footer-batik border-t border-slate-800 text-slate-200">
    <div class="mx-auto max-w-[1200px] px-6 py-12 md:px-10">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-12 lg:gap-10 items-start">
            <div class="lg:col-span-4">
                <div class="flex items-start gap-4">
                    <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}"
                         alt="Logo SIGAP"
                         class="h-14 w-auto shrink-0 object-contain">
                    <div class="space-y-1.5 text-sm leading-relaxed">
                        <h3 class="text-base font-bold text-white">Platform Layanan SIGAP</h3>
                        <p class="text-slate-200">Kelurahan Mojosongo</p>
                        <p class="text-slate-200">Mojosongo, Jebres, Surakarta, Jawa Tengah</p>
                        <p class="font-semibold text-slate-200">
                            Kode Wilayah: <span class="font-normal text-slate-200">57127</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3">
                <h4 class="mb-4 text-base font-bold text-white">Hubungi Kami</h4>
                <ul class="space-y-3 text-sm">
                    <li>
                        <a href="tel:{{ $kontak['telepon_link'] }}"
                           class="inline-flex items-start gap-2.5 text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">
                            <svg class="mt-0.5 h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3.08 4.18 2 2 0 0 1 5.06 2h3a2 2 0 0 1 2 1.72l.43 2.08a2 2 0 0 1-.55 1.92L8.8 9.16a16 16 0 0 0 6.05 6.05l1.44-1.14a2 2 0 0 1 1.92-.55l2.08.43A2 2 0 0 1 22 16.92Z"/>
                            </svg>
                            <span>{{ $kontak['telepon_tampil'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $kontak['email'] }}"
                           class="inline-flex items-start gap-2.5 text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">
                            <svg class="mt-0.5 h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z"/>
                                <path d="m4.75 7 7.25 5.5 7.25-5.5"/>
                            </svg>
                            <span class="break-all">{{ $kontak['email'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $kontak['instagram_url'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-start gap-2.5 text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">
                            <svg class="mt-0.5 h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="3.5" y="3.5" width="17" height="17" rx="4"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                            </svg>
                            <span>{{ $kontak['instagram_label'] }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h4 class="mb-4 text-base font-bold text-white">Layanan</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('register') }}" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Buat Laporan</a></li>
                    <li><a href="{{ route('login') }}" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Masuk</a></li>
                    <li><a href="{{ url('/') }}#cara-kerjanya" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Prosedur Pelaporan</a></li>
                    <li><a href="{{ url('/') }}#faq" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">FAQ</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="mb-4 text-base font-bold text-white">Tautan Terkait</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="https://surakarta.go.id" target="_blank" rel="noopener noreferrer" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Pemerintah Kota Surakarta</a></li>
                    @if (!empty($kontak['website_url']))
                        <li><a href="{{ $kontak['website_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Website Kelurahan</a></li>
                    @endif
                    <li><a href="{{ $kontak['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-block text-slate-200 transition duration-200 hover:translate-x-0.5 hover:text-amber-400">Instagram</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 border-t border-slate-700/80 pt-6 text-center text-xs tracking-wide text-slate-200 sm:text-sm">
            © 2026 Platform SIGAP — Sistem Informasi Gerak Aduan Publik
        </div>
    </div>
</footer>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@if ($isPublicLayout)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.querySelector('.site-header');
        const links = Array.from(document.querySelectorAll('[data-scroll-link]'));
        const navItems = links
            .map((link) => {
                const href = link.getAttribute('href');
                const target = href ? document.querySelector(href) : null;
                return target ? { link, target } : null;
            })
            .filter(Boolean);

        const setActiveLink = (activeLink) => {
            links.forEach((link) => {
                const isActive = link === activeLink;
                link.classList.toggle('active', isActive);
                link.setAttribute('aria-current', isActive ? 'page' : 'false');
            });
        };

        const syncScrollSpy = () => {
            if (header) {
                header.classList.toggle('navbar-solid', window.scrollY > 40);
            }

            if (!navItems.length) return;

            // Jika mentok paling bawah halaman, aktifkan menu terakhir (FAQ)
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 24) {
                setActiveLink(navItems[navItems.length - 1].link);
                return;
            }

            // Garis baca mata: 150px di bawah puncak layar
            const triggerLine = 150;
            let currentActive = navItems[0].link;

            for (const item of navItems) {
                if (item.target.id === 'top') continue;

                const rect = item.target.getBoundingClientRect();
                if (rect.top <= triggerLine) {
                    currentActive = item.link;
                }
            }

            setActiveLink(currentActive);
        };

        syncScrollSpy();
        window.addEventListener('scroll', syncScrollSpy, { passive: true });
        window.addEventListener('resize', syncScrollSpy, { passive: true });

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        links.forEach((link) => {
            link.addEventListener('click', function (event) {
                const target = document.querySelector(this.getAttribute('href'));
                if (!target) return;

                event.preventDefault();
                const behavior = prefersReducedMotion ? 'auto' : 'smooth';
                target.scrollIntoView({ behavior, block: 'start' });
                setActiveLink(this);

                const navCollapse = document.getElementById('mainNav');
                if (navCollapse && navCollapse.classList.contains('show')) {
                    const collapse = bootstrap.Collapse.getOrCreateInstance(navCollapse);
                    collapse.hide();
                }
            });
        });
    });
</script>
@endif
@stack('scripts')
</body>
</html>