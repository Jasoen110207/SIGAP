@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    :root { --lp-teal: #0f766e; --lp-navy: #102a43; --lp-mint: #ccfbf1; --lp-slate: #475569; }
    .lp-main { overflow: hidden; }
    .lp-hero {
        position: relative; min-height: 620px; display: flex; align-items: center;
        width: 100%;
        background: linear-gradient(105deg, rgba(16,42,67,.96) 0%, rgba(16,42,67,.78) 50%, rgba(15,118,110,.25) 100%),
                    url('{{ asset("img/gmbar1.jpg") }}') center 48% / cover no-repeat;
        color: #fff;
    }
    .lp-hero::after { content:""; position:absolute; inset:auto 0 0; height:150px; background:linear-gradient(transparent,rgba(16,42,67,.18)); }
    .lp-hero-inner { position:relative; z-index:1; max-width:650px; padding:88px 24px 76px; }
    .lp-kicker { display:inline-flex; align-items:center; gap:.55rem; color:#ccfbf1; font-size:.78rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .lp-kicker::before { content:""; width:32px; height:2px; background:#5eead4; }
    .lp-hero h1 { max-width:620px; margin:18px 0 18px; font-size:clamp(2.5rem,5vw,4.8rem); line-height:1.03; letter-spacing:-.04em; font-weight:800; }
    .lp-hero p { max-width:590px; margin:0; color:#e2e8f0; font-size:clamp(1.05rem,1.6vw,1.22rem); line-height:1.75; }
    .lp-actions { display:flex; flex-wrap:wrap; gap:.8rem; margin-top:30px; }
    .lp-btn { display:inline-flex; min-height:50px; align-items:center; justify-content:center; gap:.55rem; border-radius:10px; padding:.85rem 1.25rem; font-weight:800; text-decoration:none; transition:.18s ease; }
    .lp-btn-primary { background:#5eead4; color:#102a43; border:1px solid #5eead4; }
    .lp-btn-primary:hover,.lp-btn-primary:focus-visible { background:#99f6e4; border-color:#99f6e4; color:#102a43; transform:translateY(-2px); }
    .lp-btn-secondary { background:rgba(255,255,255,.08); color:#fff; border:1px solid rgba(255,255,255,.42); }
    .lp-btn-secondary:hover,.lp-btn-secondary:focus-visible { background:#fff; color:#102a43; }

    .lp-section { padding:88px 24px; }
    .lp-section-slate { background:#f8fafc; }
    .lp-container { max-width:1160px; margin:0 auto; }
    .lp-heading { max-width:680px; margin-bottom:38px; }
    .lp-heading.center { margin-left:auto; margin-right:auto; text-align:center; }
    .lp-eyebrow { display:block; margin-bottom:10px; color:var(--lp-teal); font-size:.78rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .lp-heading h2 { margin:0; color:#0f172a; font-size:clamp(2rem,3.5vw,3rem); line-height:1.12; letter-spacing:-.035em; }
    .lp-heading p { margin:14px 0 0; color:var(--lp-slate); line-height:1.75; }

    .lp-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1px; background:#e2e8f0; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; margin-top:-36px; position:relative; z-index:2; }
    .lp-stat { background:#fff; padding:24px; text-align:center; }
    .lp-stat strong { display:block; color:#102a43; font-size:2rem; line-height:1; }
    .lp-stat span { display:block; margin-top:9px; color:#64748b; font-size:.88rem; }

    .lp-process { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }
    .lp-step { position:relative; padding:28px 24px; min-height:230px; border:1px solid #e2e8f0; border-radius:14px; background:#fff; }
    .lp-step-number { display:flex; width:44px; height:44px; align-items:center; justify-content:center; border-radius:50%; background:#ccfbf1; color:#0f766e; font-weight:800; }
    .lp-step h3 { margin:20px 0 8px; color:#102a43; font-size:1.05rem; }
    .lp-step p { margin:0; color:#64748b; line-height:1.7; }

    .lp-categories { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
    .lp-category { display:flex; gap:16px; min-height:150px; padding:22px; border:1px solid #e2e8f0; border-radius:14px; background:#fff; }
    .lp-category-icon { flex:0 0 46px; width:46px; height:46px; display:flex; align-items:center; justify-content:center; border-radius:12px; background:#f0fdfa; color:#0f766e; }
    .lp-category h3 { margin:2px 0 7px; color:#102a43; font-size:1.02rem; }
    .lp-category p { margin:0; color:#64748b; font-size:.92rem; line-height:1.65; }

    .lp-about { display:grid; grid-template-columns:.75fr 1.25fr; gap:24px; }
    .lp-about-card { border:1px solid #e2e8f0; border-radius:14px; background:#fff; padding:32px; }
    .lp-about-card h3 { margin:0 0 12px; color:#102a43; }
    .lp-about-card p,.lp-about-card li { color:#64748b; line-height:1.75; }
    .lp-about-card ul { margin:0; padding-left:18px; }

    .lp-work-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
    .lp-work-grid > div { min-width:0; }
    .ba { height:100%; overflow:hidden; border:1px solid #e2e8f0; border-radius:14px; background:#fff; }
    .ba-photos { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); }
    .ba-photos figure { min-width:0; height:180px; overflow:hidden; }
    .ba-photos img { width:100%; height:180px; display:block; object-fit:cover; }
    .ba-cap { position:absolute; top:.75rem; left:.75rem; z-index:1; padding:.32rem .55rem; border-radius:999px; color:#fff; background:#102a43; font-size:.7rem; font-weight:800; }
    .ba-body { padding:18px; }
    .ba-body h3 { color:#102a43; }

    .lp-cta {
        width: 100%;
        background: #fff;
        color: #102a43;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }
    .lp-cta-inner {
        max-width:1160px;
        margin:0 auto;
        padding:64px 24px;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:32px;
    }
    .lp-cta h2 { margin:0 0 8px; color:#102a43; font-size:clamp(1.7rem,3vw,2.4rem); }
    .lp-cta p { margin:0; color:#64748b; line-height:1.7; }
    .lp-cta .lp-btn { flex:0 0 auto; }

    @media (max-width:991.98px) { .lp-stats{grid-template-columns:repeat(2,1fr)} .lp-process{grid-template-columns:repeat(2,1fr)} .lp-categories{grid-template-columns:repeat(2,1fr)} .lp-work-grid{grid-template-columns:repeat(2,1fr)} .lp-about{grid-template-columns:1fr} }
    @media (max-width:575.98px) {
        .lp-hero{min-height:560px}
        .lp-hero-inner{padding:72px 18px 64px}
        .lp-actions{flex-direction:column}
        .lp-btn{width:100%}
        .lp-section{padding:68px 18px}
        .lp-stats,.lp-process,.lp-categories,.lp-work-grid{grid-template-columns:1fr}
        .lp-stat{padding:20px}
        .lp-cta-inner{align-items:stretch;flex-direction:column;padding:48px 18px;gap:24px}
        .lp-cta .lp-btn{width:100%}
    }
    @media (prefers-reduced-motion:reduce) { .lp-btn{transition:none} }
</style>
@endpush

@section('content')
@php
    $fmt = fn ($n) => number_format((int) $n, 0, ',', '.');
@endphp
<div class="lp-main">
    <section class="lp-hero" id="top" aria-labelledby="lp-title">
        <div class="lp-container">
            <div class="lp-hero-inner">
                <span class="lp-kicker">SIGAP · Pelayanan Warga</span>
                <h1 id="lp-title">Laporkan masalah lingkungan di sekitar Anda</h1>
                <p>Sampaikan pengaduan secara tertata agar dapat diteruskan kepada petugas yang tepat dan ditindaklanjuti.</p>
                <div class="lp-actions">
                    @auth
                        <a class="lp-btn lp-btn-primary" href="{{ route('dashboard') }}"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Buka Dashboard</a>
                    @else
                        <a class="lp-btn lp-btn-primary" href="{{ route('register') }}"><i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i> Buat Pengaduan</a>
                        <a class="lp-btn lp-btn-secondary" href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <div class="lp-section lp-section-slate" style="padding-top:0;padding-bottom:56px">
        <div class="lp-container">
            <div class="lp-stats" aria-label="Ringkasan pengaduan">
                <div class="lp-stat"><strong>{{ $fmt($stats['total']) }}</strong><span>Total laporan</span></div>
                <div class="lp-stat"><strong>{{ $fmt($stats['in_progress']) }}</strong><span>Dalam proses</span></div>
                <div class="lp-stat"><strong>{{ $fmt($stats['completed']) }}</strong><span>Laporan selesai</span></div>
                <div class="lp-stat"><strong>{{ number_format((float) $stats['avg_rating'], 1, ',', '.') }}</strong><span>Rata-rata nilai</span></div>
            </div>
        </div>
    </div>

    <section class="lp-section lp-section-slate" id="cara-kerjanya">
        <div class="lp-container">
            <div class="lp-heading center">
                <span class="lp-eyebrow">Alur Pengaduan</span>
                <h2>Empat langkah penanganan laporan</h2>
                <p>Proses yang jelas dari pengiriman laporan hingga hasil pekerjaan petugas.</p>
            </div>
            <ol class="lp-process list-unstyled mb-0">
                <li class="lp-step"><span class="lp-step-number">1</span><h3>Kirim laporan</h3><p>Pilih kategori, uraikan masalah, dan lampirkan foto serta lokasi.</p></li>
                <li class="lp-step"><span class="lp-step-number">2</span><h3>Admin memverifikasi</h3><p>Admin memeriksa kelengkapan dan meneruskan laporan kepada petugas terkait.</p></li>
                <li class="lp-step"><span class="lp-step-number">3</span><h3>Petugas menindaklanjuti</h3><p>Petugas mengerjakan laporan dan memperbarui hasil pada dashboard.</p></li>
                <li class="lp-step"><span class="lp-step-number">4</span><h3>Beri penilaian</h3><p>Setelah selesai, warga dapat memberikan nilai dan ulasan singkat.</p></li>
            </ol>
        </div>
    </section>

    <section class="lp-section" id="yang-bisa-dilaporkan">
        <div class="lp-container">
            <div class="lp-heading center">
                <span class="lp-eyebrow">Kategori Layanan</span>
                <h2>Pilih kategori yang sesuai</h2>
                <p>Kategori di bawah berasal dari data layanan yang tersedia di aplikasi SIGAP.</p>
            </div>
            <div class="lp-categories">
                @forelse ($categories as $category)
                    @php
                        $iconMap = [
                            'Drainase & Saluran Air' => 'fa-water',
                            'Infrastruktur & Jalan' => 'fa-road',
                            'Kebersihan & Sampah' => 'fa-trash',
                            'Penerangan Jalan' => 'fa-lightbulb',
                            'Layanan Umum' => 'fa-city',
                        ];
                        $icon = $iconMap[$category->name] ?? 'fa-circle-question';
                    @endphp
                    <article class="lp-category">
                        <span class="lp-category-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                        <div><h3>{{ $category->name }}</h3><p>{{ $category->description ?: 'Kategori layanan pengaduan masyarakat.' }}</p></div>
                    </article>
                @empty
                    <p class="lp-empty mb-0">Kategori layanan belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="lp-section lp-section-slate" id="visi-misi">
        <div class="lp-container">
            <div class="lp-heading">
                <span class="lp-eyebrow">Tentang SIGAP</span>
                <h2>Satu kanal untuk membantu tindak lanjut pengaduan</h2>
            </div>
            <div class="lp-about">
                <article class="lp-about-card"><h3>Visi</h3><p class="mb-0">Mewujudkan layanan pengaduan yang cepat, tertata, mudah diakses, dan dapat dipertanggungjawabkan.</p></article>
                <article class="lp-about-card"><h3>Misi</h3><ul><li>Mempermudah warga menyampaikan keluhan lingkungan.</li><li>Menghubungkan laporan dengan kategori dan petugas yang tepat.</li><li>Mendokumentasikan hasil penanganan secara jelas.</li></ul></article>
            </div>
        </div>
    </section>

    <section class="lp-section" id="hasil-pekerjaan">
        <div class="lp-container">
            <div class="lp-heading center">
                <span class="lp-eyebrow">Hasil Terkini</span>
                <h2>Dokumentasi pekerjaan selesai</h2>
                <p>Foto sebelum dan sesudah ditampilkan hanya untuk laporan yang telah selesai dan memiliki dokumentasi.</p>
            </div>
            @if ($completedReports->isNotEmpty())
                <div class="lp-work-grid">
                    @foreach ($completedReports as $report)
                        <div>@include('partials.before-after', ['report' => $report])</div>
                    @endforeach
                </div>
            @else
                <div class="lp-empty"><strong>Belum ada dokumentasi hasil pekerjaan.</strong><br><span>Data akan tampil setelah laporan selesai dan foto sesudah tersedia.</span></div>
            @endif
        </div>
    </section>

    <section class="lp-cta" aria-label="Ajakan menggunakan SIGAP">
        <div class="lp-cta-inner">
            <div><h2>Siap menyampaikan pengaduan?</h2><p>Daftar atau masuk untuk mengisi laporan melalui dashboard SIGAP.</p></div>
            @auth
                <a class="lp-btn lp-btn-primary" href="{{ route('dashboard') }}">Buka Dashboard <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @else
                <a class="lp-btn lp-btn-primary" href="{{ route('register') }}">Mulai Sekarang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            @endauth
        </div>
    </section>
</div>
@endsection
