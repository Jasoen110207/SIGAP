@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    :root {
        --navy-900: #1E3A5F;
        --navy-800: #162C49;
        --navy-950: #0F294A;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-300: #cbd5e1;
        --slate-600: #475569;
        --slate-700: #334155;
        --amber-400: #fbbf24;
        --amber-500: #f59e0b;
        --amber-600: #d97706;
    }

    /* ===== HERO ===== */
    .lp-hero {
        position: relative;
        width: 100vw;
        height: 100svh;
        min-height: 620px;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
        overflow: hidden;
        background: linear-gradient(135deg, #0F294A 0%, #1E3A5F 55%, #162C49 100%);
        isolation: isolate;
    }

    .lp-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        background-image:
            linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
        background-size: 56px 56px;
        -webkit-mask-image: radial-gradient(ellipse at center, #000 25%, transparent 78%);
        mask-image: radial-gradient(ellipse at center, #000 25%, transparent 78%);
    }

    .lp-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        background:
            radial-gradient(circle at 88% 12%, rgba(251,191,36,.22), transparent 38%),
            radial-gradient(circle at 8% 92%, rgba(59,130,246,.28), transparent 42%);
        pointer-events: none;
    }

    .lp-slide {
        position: absolute;
        inset: 0;
        z-index: 0;
        margin: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity .9s ease, visibility .9s ease;
    }

    .lp-slide.active {
        opacity: 1;
        visibility: visible;
    }

    .lp-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .lp-hero {
        --overlay-top: .30;
        --overlay-bottom: .50;
        --overlay-side: .20;
    }

    .lp-hero-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            linear-gradient(180deg, rgba(15,41,74,var(--overlay-top)), rgba(15,41,74,var(--overlay-bottom))),
            linear-gradient(90deg, rgba(30,58,95,var(--overlay-side)), rgba(30,58,95,0));
    }

    .lp-slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.28);
        background: rgba(255,255,255,.08);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        transition: background-color .2s ease, border-color .2s ease;
    }

    .lp-slider-btn:hover,
    .lp-slider-btn:focus-visible {
        background: rgba(255,255,255,.18);
        border-color: rgba(255,255,255,.7);
        outline: none;
    }

    .lp-slider-btn.prev { left: 1.2rem; }
    .lp-slider-btn.next { right: 1.2rem; }

    .lp-slider-pagination {
        position: absolute;
        left: 50%;
        bottom: 1.4rem;
        transform: translateX(-50%);
        z-index: 3;
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .lp-dot {
        width: .7rem;
        height: .7rem;
        border: 0;
        border-radius: 999px;
        background: rgba(255,255,255,.45);
        padding: 0;
        transition: width .2s ease, background-color .2s ease;
    }

    .lp-dot.active {
        width: 2rem;
        background: var(--amber-400);
    }

    .lp-float {
        position: absolute;
        z-index: 1;
        color: rgba(255,255,255,.07);
        pointer-events: none;
    }

    .lp-float.f1 { top: 18%; left: 7%;  font-size: 5.5rem; transform: rotate(-12deg); }
    .lp-float.f2 { top: 14%; right: 9%; font-size: 4.5rem; transform: rotate(10deg); color: rgba(251,191,36,.14); }
    .lp-float.f3 { bottom: 24%; left: 12%; font-size: 4rem; transform: rotate(8deg); }
    .lp-float.f4 { bottom: 20%; right: 8%; font-size: 5.5rem; transform: rotate(-8deg); }
    .lp-float.f5 { top: 52%; left: 3%; font-size: 3rem; transform: rotate(14deg); }

    .lp-hero-content {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 6rem 1.5rem 3rem;
    }

    .lp-hero-inner {
        max-width: 880px;
    }

    .lp-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .4rem .95rem;
        border-radius: 999px;
        background: rgba(251,191,36,.12);
        border: 1px solid rgba(251,191,36,.4);
        color: var(--amber-400);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
        margin-bottom: 1.25rem;
    }

    .lp-hero h1 {
        color: #fff;
        font-size: clamp(2.2rem, 4vw, 4.2rem);
        line-height: 1.08;
        font-weight: 800;
        letter-spacing: -.03em;
        margin: 0;
        text-shadow: 0 2px 20px rgba(0,0,0,.45);
    }

    .lp-hero h1 span {
        color: var(--amber-400);
    }

    .lp-lead {
        font-size: clamp(1.02rem, 1.4vw, 1.35rem);
        line-height: 1.6;
        color: rgba(255,255,255,.95);
        margin: 1rem auto 0;
        max-width: 60ch;
        text-shadow: 0 2px 12px rgba(0,0,0,.45);
    }

    .lp-hero-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: .8rem;
        margin-top: 1.6rem;
    }

    .lp-hero .btn-primary,
    .lp-hero .btn-outline-light {
        min-width: 148px;
        font-weight: 700;
        font-size: 1rem;
        padding: .9rem 1.5rem;
        border-radius: 999px;
        transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .lp-hero .btn-primary {
        background: var(--amber-400);
        border-color: var(--amber-400);
        color: #0F294A;
        box-shadow: 0 12px 24px rgba(251,191,36,.22);
    }

    .lp-hero .btn-primary:hover,
    .lp-hero .btn-primary:focus-visible {
        transform: translateY(-1px);
        background: var(--amber-500);
        border-color: var(--amber-500);
        color: #0F294A;
    }

    .lp-hero .btn-outline-light {
        color: #fff;
        border-color: rgba(255,255,255,.9);
        background: rgba(255,255,255,.05);
    }

    .lp-hero .btn-outline-light:hover,
    .lp-hero .btn-outline-light:focus-visible {
        background: rgba(255,255,255,.12);
        border-color: rgba(255,255,255,.95);
        color: #fff;
        transform: translateY(-1px);
    }

    .lp-hero-warning {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        max-width: 270px;
        padding: .65rem .9rem;
        border-radius: 12px;
        background: rgba(251,191,36,.14);
        border: 1px solid rgba(251,191,36,.45);
        border-left: 4px solid var(--amber-400);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #fff;
        font-size: .8rem;
        line-height: 1.45;
        text-align: left;
    }

    .lp-hero-warning i {
        color: var(--amber-400);
        font-size: 1rem;
        margin-top: .1rem;
        flex-shrink: 0;
    }

    .lp-hero-stats {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: .9rem;
        margin-top: 2.2rem;
    }

    .lp-stat {
        min-width: 130px;
        padding: .8rem 1.2rem;
        border-radius: 14px;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.14);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }

    .lp-stat strong {
        display: block;
        color: #fff;
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .lp-stat span {
        display: block;
        margin-top: .2rem;
        color: rgba(255,255,255,.7);
        font-size: .76rem;
        font-weight: 600;
        letter-spacing: .04em;
    }

    @media (max-width: 767px) {
        .lp-hero {
            min-height: 600px;
        }

        .lp-float.f1,
        .lp-float.f3,
        .lp-float.f5 {
            display: none;
        }

        .lp-slider-btn {
            width: 2.5rem;
            height: 2.5rem;
        }

        .lp-slider-btn.prev { left: .6rem; }
        .lp-slider-btn.next { right: .6rem; }

        .lp-hero-warning {
            max-width: 100%;
            width: 100%;
        }

        .lp-hero-stats {
            gap: .6rem;
        }

        .lp-stat {
            min-width: 96px;
            padding: .65rem .8rem;
        }

        .lp-stat strong {
            font-size: 1.2rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lp-slide,
        .lp-slider-btn,
        .lp-dot,
        .lp-hero .btn-primary,
        .lp-hero .btn-outline-light {
            transition: none !important;
        }
    }

    /* ===== ANIMASI MASUK ===== */
    @keyframes lpFadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: none; }
    }

    @keyframes lpFadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    @keyframes lpPop {
        from { opacity: 0; transform: translateY(18px) scale(.9); }
        to   { opacity: 1; transform: none; }
    }

    @keyframes lpZoom {
        from { transform: scale(1.14); }
        to   { transform: scale(1); }
    }

    @keyframes lpFloat {
        0%, 100% { translate: 0 0; }
        50%      { translate: 0 -16px; }
    }

    @media (prefers-reduced-motion: no-preference) {
        .lp-slide.active img {
            animation: lpZoom 8s ease-out both;
        }

        .lp-hero-kicker  { animation: lpFadeUp .8s ease-out .15s both; }
        .lp-hero h1      { animation: lpFadeUp .9s ease-out .35s both; }
        .lp-lead         { animation: lpFadeUp .9s ease-out .55s both; }
        .lp-hero-actions { animation: lpFadeUp .9s ease-out .75s both; }

        .lp-stat         { animation: lpPop .7s ease-out both; }
        .lp-stat:nth-child(1) { animation-delay: 1.0s; }
        .lp-stat:nth-child(2) { animation-delay: 1.15s; }
        .lp-stat:nth-child(3) { animation-delay: 1.3s; }

        .lp-slider-btn,
        .lp-slider-pagination {
            animation: lpFadeIn 1s ease-out 1.3s both;
        }

        .lp-float { animation: lpFadeIn 1.4s ease-out .5s both, lpFloat 7s ease-in-out 1.9s infinite; }
        .lp-float.f2 { animation-duration: 1.4s, 8s; }
        .lp-float.f3 { animation-duration: 1.4s, 6s; }
        .lp-float.f4 { animation-duration: 1.4s, 9s; }
        .lp-float.f5 { animation-duration: 1.4s, 7.5s; }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .7s ease, transform .7s ease;
            transition-delay: var(--d, 0s);
        }

        .reveal.in {
            opacity: 1;
            transform: none;
        }
    }

    /* ===== SPLASH SCREEN ===== */
    .lp-splash {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 3000;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: linear-gradient(135deg, #0F294A 0%, #1E3A5F 55%, #162C49 100%);
        transition: opacity .7s ease, visibility .7s ease;
    }

    html.lp-splash-on .lp-splash { display: flex; }
    html.lp-splash-active { overflow: hidden; }

    .lp-splash.hide {
        opacity: 0;
        visibility: hidden;
    }

    .lp-splash img {
        height: 84px;
        width: auto;
        animation: lpSplashLogo 1s ease-out both;
    }

    .lp-splash-title {
        margin-top: 1rem;
        color: #fff;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: .2em;
        padding-left: .2em;
        animation: lpFadeUp .8s ease-out .3s both;
    }

    .lp-splash-sub {
        margin-top: .4rem;
        color: rgba(255,255,255,.72);
        font-size: .8rem;
        letter-spacing: .14em;
        text-transform: uppercase;
        animation: lpFadeUp .8s ease-out .5s both;
    }

    .lp-splash-bar {
        width: 160px;
        height: 3px;
        margin-top: 1.8rem;
        border-radius: 999px;
        background: rgba(255,255,255,.15);
        overflow: hidden;
    }

    .lp-splash-bar span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--amber-400);
        transform-origin: left;
        animation: lpBar 1.8s ease-in-out both;
    }

    @keyframes lpSplashLogo {
        from { opacity: 0; transform: scale(.8); }
        to   { opacity: 1; transform: scale(1); }
    }

    @keyframes lpBar {
        from { transform: scaleX(0); }
        to   { transform: scaleX(1); }
    }

    html.lp-splash-active .lp-hero,
    html.lp-splash-active .lp-hero * {
        animation-play-state: paused !important;
    }

    .lp-credit {
        background: #f1f5f9;
        border-top: 1px solid rgba(15, 23, 42, 0.06);
        padding: 1.25rem 1rem 1.4rem;
        text-align: center;
        color: var(--slate-600);
        font-size: .8rem;
        font-weight: 600;
    }

    /* ===== BLOK BATIK SELANG-SELING + TRANSISI KLIK (BATIK <-> POLOS PUTIH) ===== */
    .batik-block {
        position: relative;
        overflow: hidden;
        background-color: #ffffff;
        isolation: isolate;
        cursor: pointer;
        transition: background-color .55s cubic-bezier(.4, 0, .2, 1);
    }

    .batik-block::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        background-image: url("{{ asset('img/batik.jpeg') }}");
        background-repeat: repeat;
        background-size: 360px auto;
        background-position: center;
        opacity: 0.11;
        transform: scale(1);
        transition: opacity .55s cubic-bezier(.4, 0, .2, 1), transform .65s cubic-bezier(.4, 0, .2, 1);
        pointer-events: none;
    }

    .batik-block.batik-tinted {
        background-color: #eef3f9;
        border-top: 1px solid rgba(30, 58, 95, 0.08);
        border-bottom: 1px solid rgba(30, 58, 95, 0.08);
    }

    .batik-block.batik-tinted::before {
        opacity: 0.16;
    }

    .batik-block > * {
        position: relative;
        z-index: 1;
    }

    .batik-block.is-plain {
        background-color: #ffffff !important;
    }

    .batik-block.is-plain::before {
        opacity: 0 !important;
        transform: scale(1.03);
    }

    /* Tombol bulat tunggal pengatur semua blok batik <-> polos */
    #batikGlobalToggle {
        position: fixed;
        right: 1.2rem;
        bottom: 4.8rem;
        z-index: 1050;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        border: 1px solid rgba(30, 58, 95, 0.25);
        background: #ffffff;
        color: var(--navy-900);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
        cursor: pointer;
        transition: all .2s ease;
    }

    #batikGlobalToggle:hover {
        background: var(--navy-900);
        color: var(--amber-400);
        border-color: var(--amber-400);
    }

    /* Ikon suara bulat kecil di samping judul section */
    .voice-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.05rem;
        height: 2.05rem;
        margin-left: .4rem;
        padding: 0;
        border-radius: 50%;
        border: 1px solid rgba(30, 58, 95, 0.18);
        background: #ffffff;
        color: var(--navy-900);
        font-size: .8rem;
        vertical-align: middle;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.06);
        cursor: pointer;
        transition: all .2s ease;
    }

    .voice-btn:hover {
        background: var(--navy-900);
        color: var(--amber-400);
        border-color: var(--navy-900);
        transform: translateY(-2px) scale(1.07);
    }

    .voice-btn.speaking {
        background: var(--navy-900);
        color: var(--amber-400);
        border-color: var(--amber-400);
        box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.28);
    }

    /* Pita pemisah Navy-Emas di tengah halaman */
    .lp-ribbon {
        background: linear-gradient(135deg, #0F294A 0%, #1E3A5F 60%, #162C49 100%);
        border-top: 3px solid var(--amber-400);
        border-bottom: 3px solid var(--amber-400);
        padding: 2.25rem 1rem;
        color: #ffffff;
    }

    .lp-ribbon-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
        max-width: 64rem;
        margin: 0 auto;
    }

    .lp-ribbon-item {
        display: flex;
        align-items: center;
        gap: .95rem;
        padding: .85rem 1.05rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .lp-ribbon-icon {
        width: 2.85rem !important;
        height: 2.85rem !important;
        border-radius: 12px !important;
        background: rgba(251, 191, 36, 0.16) !important;
        border: 1px solid rgba(251, 191, 36, 0.35) !important;
        color: #fbbf24 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 1.2rem !important;
        line-height: 1 !important;
        padding: 0 !important;
        flex-shrink: 0 !important;
    }

    .lp-ribbon-icon i {
        position: static !important;
        margin: 0 !important;
        color: #fbbf24 !important;
        line-height: 1 !important;
    }

    .lp-ribbon-item strong {
        display: block;
        font-size: .95rem;
        font-weight: 800;
        color: #ffffff;
    }

    .lp-ribbon-item span {
        display: block;
        font-size: .8rem;
        color: rgba(255, 255, 255, 0.78);
        margin-top: .15rem;
    }

    @media (max-width: 767.98px) {
        .lp-ribbon-grid {
            grid-template-columns: 1fr;
        }
    }

    .lp-section {
        padding: 5rem 0;
    }

    .lp-section:first-of-type {
        border-top: 4px solid var(--amber-400);
    }

    .lp-scope-section {
        border-radius: 0;
        padding: 5rem 1.5rem;
        margin: 0 auto 0;
        box-shadow: none;
    }

    .section-intro {
        margin-bottom: 2.75rem;
        position: relative;
    }

    .section-intro::after {
        content: "";
        display: block;
        width: 52px;
        height: 4px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--navy-900), var(--amber-400));
        margin: 1.1rem auto 0;
    }

    .section-kicker {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        padding: .4rem .9rem;
        border-radius: 999px;
        background: linear-gradient(135deg, rgba(30, 58, 95, 0.08), rgba(30, 58, 95, 0.04));
        color: var(--navy-900);
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
        margin-bottom: .9rem;
        border: 1px solid rgba(30, 58, 95, 0.14);
    }

    .section-intro h2 {
        font-size: clamp(2.1rem, 3vw, 2.8rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -.04em;
        margin: 0;
        color: #0f172a;
    }

    .lp-section .lp-sub,
    .visi-misi-wrap .lp-sub,
    .lp-rating-wrap .lp-sub,
    .lp-performance-wrap .lp-sub,
    .faq-wrap .lp-sub {
        color: var(--slate-600);
        margin: .85rem auto 0;
        max-width: 60ch;
        font-size: 1rem;
        line-height: 1.75;
    }

    /* ===== KARTU PROSEDUR ===== */
    .procedure-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1.5rem;
        position: relative;
    }

    .procedure-card {
        position: relative;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid rgba(30, 58, 95, 0.10);
        border-top: 3px solid var(--navy-900);
        border-radius: 1.25rem;
        padding: 1.6rem 1.35rem;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.045);
        height: 100%;
        overflow: hidden;
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .procedure-card::before {
        content: attr(data-step);
        position: absolute;
        top: .65rem;
        right: 1rem;
        font-size: 2.6rem;
        font-weight: 800;
        line-height: 1;
        color: rgba(30, 58, 95, 0.06);
        pointer-events: none;
    }

    .procedure-card:hover {
        transform: translateY(-4px);
        border-top-color: var(--amber-400);
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
    }

    @media (min-width: 992px) {
        .procedure-card:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 2.3rem;
            right: -0.95rem;
            width: 1.5rem;
            height: 2px;
            background: linear-gradient(90deg, var(--navy-900), var(--amber-400));
            opacity: .35;
        }
    }

    .procedure-step {
        display: flex;
        align-items: center;
        margin-bottom: 1.1rem;
    }

    .procedure-step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--navy-950), var(--navy-900));
        color: var(--amber-400);
        font-size: .95rem;
        font-weight: 800;
        box-shadow: 0 6px 14px rgba(15, 41, 74, 0.2);
        flex-shrink: 0;
    }

    .procedure-card h3 {
        font-size: 1.08rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 .5rem;
        line-height: 1.45;
    }

    .procedure-card p {
        margin: 0;
        color: var(--slate-600);
        font-size: .94rem;
        line-height: 1.7;
    }

    /* ===== KARTU RUANG LINGKUP ===== */
    .scope-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
    }

    .scope-card {
        position: relative;
        flex: 1 1 calc(25% - 1.125rem);
        max-width: calc(25% - 1.125rem);
        min-width: 220px;
        display: flex;
        flex-direction: column;
        gap: .95rem;
        padding: 1.65rem 1.35rem;
        background: #ffffff;
        border: 1px solid rgba(30, 58, 95, 0.09);
        border-bottom: 3px solid rgba(30, 58, 95, 0.14);
        border-radius: 1.25rem;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.045);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .scope-card:hover {
        transform: translateY(-4px);
        border-bottom-color: var(--amber-400);
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
    }

    .scope-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3.2rem;
        height: 3.2rem;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(30, 58, 95, 0.10), rgba(251, 191, 36, 0.16));
        color: var(--navy-900);
        font-size: 1.2rem;
        border: 1px solid rgba(30, 58, 95, 0.12);
    }

    .scope-card h3 {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.45;
    }

    .scope-card p {
        margin: 0;
        color: var(--slate-600);
        font-size: .94rem;
        line-height: 1.7;
    }

    /* ===== VISI & MISI ===== */
    .visi-misi-wrap {
        padding: 5rem 0;
    }

    .visi-misi-card {
        background: #ffffff;
        border: 1px solid rgba(30, 58, 95, 0.10);
        border-radius: 1.5rem;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.05);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .visi-misi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
    }

    .visi-misi-card.visi-featured {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #0F294A 0%, #1E3A5F 100%);
        border-color: rgba(251, 191, 36, 0.25);
        color: #ffffff;
    }

    .visi-misi-card.visi-featured::after {
        content: "";
        position: absolute;
        right: -40px;
        bottom: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.22), transparent 70%);
        pointer-events: none;
    }

    .visi-misi-card.visi-featured .visi-misi-icon {
        background: rgba(251, 191, 36, 0.16);
        border-color: rgba(251, 191, 36, 0.35);
        color: var(--amber-400);
    }

    .visi-misi-card.visi-featured h3 {
        color: #ffffff;
    }

    .visi-misi-card.visi-featured p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.05rem;
    }

    .visi-misi-card.misi-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-left: 4px solid var(--amber-400);
    }

    .visi-misi-header {
        display: flex;
        align-items: center;
        gap: .85rem;
        margin-bottom: 1.2rem;
    }

    .visi-misi-icon {
        width: 3.1rem;
        height: 3.1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(30, 58, 95, 0.08);
        color: var(--navy-900);
        font-size: 1.2rem;
        border: 1px solid rgba(30, 58, 95, 0.12);
    }

    .visi-misi-card h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: .02em;
    }

    .visi-misi-card p,
    .visi-misi-card li {
        color: var(--slate-600);
        font-size: .96rem;
        line-height: 1.75;
    }

    .visi-misi-list {
        display: grid;
        gap: .95rem;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .visi-misi-list li {
        display: flex;
        gap: .85rem;
        align-items: flex-start;
        padding: .65rem .85rem;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
    }

    .visi-misi-bullet {
        flex-shrink: 0;
        width: 1.85rem;
        height: 1.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: var(--navy-900);
        color: var(--amber-400);
        font-weight: 800;
        font-size: .78rem;
        margin-top: .1rem;
    }

    /* ===== CAPAIAN KINERJA (GRID 3 KOLOM + HORIZONTAL SCROLL) ===== */
    .lp-performance-wrap {
        padding: 5rem 0;
    }

    .performance-carousel-wrap {
        position: relative;
        max-width: 80rem;
        margin: 0 auto;
    }

    .performance-grid {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: calc((100% - 3rem) / 3);
        gap: 1.5rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        padding: .25rem .25rem 1rem;
        scrollbar-width: thin;
        scrollbar-color: rgba(30, 58, 95, 0.25) transparent;
    }

    .performance-grid::-webkit-scrollbar {
        height: 6px;
    }

    .performance-grid::-webkit-scrollbar-track {
        background: rgba(30, 58, 95, 0.06);
        border-radius: 999px;
    }

    .performance-grid::-webkit-scrollbar-thumb {
        background: rgba(30, 58, 95, 0.28);
        border-radius: 999px;
    }

    .performance-grid > div {
        scroll-snap-align: start;
        min-width: 0;
    }

    .perf-nav-controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .75rem;
        margin-top: .75rem;
    }

    .perf-nav-btn {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        border: 1px solid rgba(30, 58, 95, 0.18);
        background: #ffffff;
        color: var(--navy-900);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.06);
        cursor: pointer;
        transition: all .2s ease;
    }

    .perf-nav-btn:hover {
        background: var(--navy-900);
        color: var(--amber-400);
        border-color: var(--navy-900);
    }

    .ba {
        background: #ffffff;
        border: 1px solid rgba(30, 58, 95, 0.10);
        border-radius: 1.25rem;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .ba:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.09);
    }

    .ba-photos {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0;
        background: #edf2f7;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }

    .ba-photos figure {
        position: relative;
        overflow: hidden;
        background: #e5e7eb;
        min-height: 12rem;
    }

    .ba-photos img {
        width: 100%;
        height: 12rem;
        object-fit: cover;
        display: block;
    }

    .ba-cap {
        position: absolute;
        top: .75rem;
        left: .75rem;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 4.5rem;
        padding: .38rem .7rem;
        border-radius: 999px;
        background: rgba(30, 58, 95, 0.88);
        color: #fff;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .ba-cap-before { background: rgba(15, 23, 42, 0.72); }
    .ba-cap-after { background: rgba(30, 58, 95, 0.9); }

    .ba-body {
        padding: 1.1rem 1.15rem 1.2rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: .45rem;
    }

    .ba-body h3 {
        margin: 0;
        color: var(--navy-900);
        font-size: 1.02rem;
        font-weight: 800;
        line-height: 1.45;
    }

    .ba-body p {
        margin: 0;
        color: var(--slate-600);
        line-height: 1.6;
    }

    .lp-empty {
        max-width: 540px;
        margin: 0 auto;
        padding: 2.2rem 1.5rem;
        text-align: center;
        background: #ffffff;
        border: 1px dashed rgba(30, 58, 95, 0.22);
        border-radius: 1.25rem;
    }

    /* ===== RATING & ULASAN WARGA ===== */
    .lp-rating-wrap {
        padding: 5rem 0;
    }

    .rating-summary-banner {
        max-width: 720px;
        margin: 0 auto 2.5rem;
        padding: 1.5rem 1.75rem;
        border-radius: 1.35rem;
        background: linear-gradient(135deg, #0F294A 0%, #1E3A5F 100%);
        border: 1px solid rgba(251, 191, 36, 0.30);
        color: #ffffff;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        box-shadow: 0 14px 30px rgba(15, 41, 74, 0.14);
    }

    .rating-score-box {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .rating-score-num {
        font-size: 2.75rem;
        font-weight: 800;
        line-height: 1;
        color: var(--amber-400);
    }

    .rating-score-max {
        font-size: 1rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.65);
    }

    .rating-stars {
        display: inline-flex;
        align-items: center;
        gap: .22rem;
        color: var(--amber-400);
        font-size: 1rem;
    }

    .rating-stars .star-empty {
        color: rgba(255, 255, 255, 0.25);
    }

    .rating-meta-text {
        font-size: .85rem;
        color: rgba(255, 255, 255, 0.8);
        margin-top: .25rem;
    }

    .rating-badge-pill {
        padding: .55rem 1rem;
        border-radius: 999px;
        background: rgba(251, 191, 36, 0.14);
        border: 1px solid rgba(251, 191, 36, 0.35);
        color: var(--amber-400);
        font-size: .82rem;
        font-weight: 700;
    }

    .rating-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
        max-width: 80rem;
        margin: 0 auto;
    }

    .rating-card {
        flex: 0 1 calc(33.333% - 1rem);
        min-width: 260px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid rgba(30, 58, 95, 0.10);
        border-top: 3px solid var(--amber-400);
        border-radius: 1.25rem;
        padding: 1.4rem 1.35rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.045);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .rating-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px rgba(15, 23, 42, 0.08);
    }

    .rating-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }

    .rating-card-stars {
        display: inline-flex;
        align-items: center;
        gap: .2rem;
        color: var(--amber-500);
        font-size: .92rem;
    }

    .rating-card-stars .star-muted {
        color: var(--slate-300);
    }

    .rating-card-cat {
        font-size: .72rem;
        font-weight: 700;
        padding: .25rem .65rem;
        border-radius: 999px;
        background: rgba(30, 58, 95, 0.08);
        color: var(--navy-900);
    }

    .rating-card-title {
        font-size: .98rem;
        font-weight: 700;
        color: #0f172a;
        margin: .55rem 0 .35rem;
    }

    .rating-card-review {
        margin: 0;
        color: var(--slate-600);
        font-size: .92rem;
        line-height: 1.65;
        font-style: italic;
    }

    .rating-card-footer {
        display: flex;
        align-items: center;
        gap: .65rem;
        padding-top: .85rem;
        border-top: 1px solid rgba(15, 23, 42, 0.06);
    }

    .rating-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--navy-900);
        color: var(--amber-400);
        font-size: .82rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* ===== FAQ ===== */
    .faq-wrap {
        padding: 5rem 0;
    }

    .faq-list {
        max-width: 820px;
        margin: 0 auto;
        display: grid;
        gap: .95rem;
    }

    .faq-list .accordion-item {
        border: 1px solid rgba(30, 58, 95, 0.10);
        border-left: 4px solid rgba(30, 58, 95, 0.25);
        border-radius: 1rem !important;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .faq-list .accordion-item:has(.accordion-button:not(.collapsed)) {
        border-left-color: var(--amber-400);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.07);
    }

    .faq-list .accordion-button,
    .faq-list .accordion-button.collapsed {
        border-radius: 0 !important;
        padding: 1.15rem 1.3rem;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        background: #ffffff;
        box-shadow: none;
    }

    .faq-list .accordion-button:not(.collapsed) {
        color: var(--navy-900);
        background: linear-gradient(90deg, rgba(30, 58, 95, 0.06), rgba(251, 191, 36, 0.06));
    }

    .faq-list .accordion-button:focus {
        box-shadow: 0 0 0 .2rem rgba(30, 58, 95, 0.12);
    }

    .faq-list .accordion-body {
        padding: .95rem 1.3rem 1.3rem;
        color: var(--slate-600);
        font-size: .95rem;
        line-height: 1.75;
        background: #fafcff;
        border-top: 1px solid rgba(30, 58, 95, 0.06);
    }

    @media (max-width: 991.98px) {
        .procedure-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .scope-card {
            flex-basis: calc(50% - .75rem);
            max-width: calc(50% - .75rem);
        }

        .performance-grid {
            grid-auto-columns: calc((100% - 1.5rem) / 2);
        }

        .rating-card {
            flex-basis: calc(50% - .75rem);
        }
    }

    @media (max-width: 767.98px) {
        .procedure-grid {
            grid-template-columns: 1fr;
        }

        .scope-card,
        .rating-card {
            flex-basis: 100%;
            max-width: 100%;
        }

        .performance-grid {
            grid-auto-columns: 100%;
        }

        .rating-summary-banner {
            justify-content: center;
            text-align: center;
        }

        .rating-score-box {
            flex-direction: column;
            gap: .5rem;
        }
    }

    /* Mengatasi bentrok class .collapse Tailwind CSS dengan Accordion Bootstrap */
    .faq-list .accordion-collapse.collapse.show {
        visibility: visible !important;
        display: block !important;
    }

    .faq-list .accordion-collapse.collapsing {
        visibility: visible !important;
    }
</style>
@endpush

@section('content')
@php
    $featured = $completedReports->first();
    $others = $completedReports->skip(1);
    $fmt = fn ($n) => number_format($n, 0, ',', '.');
    $avgRating = $stats['avg_rating'] ?? 0;
    $ratedCount = $stats['rated_count'] ?? ($ratedReports->count() ?? 0);

    $heroSlides = [
        ['image' => '/img/hero-1.jpeg', 'alt' => 'Gang permukiman warga dengan tiang listrik dan kabel', 'pos' => 'center 55%'],
        ['image' => '/img/hero-2.jpeg', 'alt' => 'Relawan membersihkan sampah dan memasukkannya ke karung', 'pos' => 'center 60%'],
        ['image' => '/img/hero-3.png', 'alt' => 'Jalan kota dengan gedung tinggi saat matahari terbit', 'pos' => 'center 50%'],
    ];

    $visiMisi = [
        'visi' => 'Mewujudkan layanan pengaduan yang cepat, transparan, dan mudah diakses oleh semua warga.',
        'misi' => [
            'Menyediakan kanal pelaporan yang sederhana dan terbuka.',
            'Memastikan setiap laporan diteruskan ke petugas yang tepat.',
            'Menindaklanjuti laporan secara cepat dan terukur.',
            'Menyampaikan perkembangan penanganan secara transparan kepada pelapor.',
        ],
    ];

    $faqs = [
        ['q' => 'Siapa yang bisa membuat laporan?', 'a' => 'Warga yang sudah mendaftar akun. Pendaftarannya cukup dengan nama, email, dan password.'],
        ['q' => 'Apa saja yang bisa dilaporkan?', 'a' => 'Masalah lingkungan yang masuk dalam kategori pada bagian Ruang Lingkup, misalnya drainase dan saluran air, infrastruktur dan jalan, kebersihan dan sampah, serta penerangan jalan. Pilih kategori yang paling sesuai agar laporan sampai ke petugas yang tepat.'],
        ['q' => 'Bagaimana laporan saya diproses?', 'a' => 'Admin memeriksa laporan lebih dulu. Jika layak, petugas sesuai kategori mengambil laporan dan mengerjakannya di lapangan, lalu mengunggah foto hasil pekerjaan.'],
        ['q' => 'Kenapa laporan saya ditolak?', 'a' => 'Admin hanya memproses laporan yang layak. Jika laporan ditolak, alasannya ditulis di halaman laporan Anda, sehingga Anda bisa membuat laporan baru yang lebih sesuai.'],
        ['q' => 'Bagaimana cara memantau status laporan?', 'a' => 'Masuk ke akun Anda lalu buka dashboard. Perkembangan setiap laporan, dari diperiksa sampai selesai dikerjakan, bisa dipantau di sana.'],
        ['q' => 'Apakah saya bisa menilai hasil pekerjaan?', 'a' => 'Bisa. Setelah laporan selesai, Anda dapat memberi nilai 1 sampai 5 dan menulis ulasan jika perlu.'],
        ['q' => 'Saya lupa password, bagaimana?', 'a' => 'Klik "Lupa password?" di halaman masuk, lalu ikuti petunjuk untuk mengatur ulang password Anda.'],
    ];
@endphp

<div class="lp-splash" id="lpSplash" aria-hidden="true">
    <img src="{{ asset('img/Gemini_Generated_Image_cmvdd5cmvdd5cmvd-removebg-preview.png') }}" alt="">
    <div class="lp-splash-title">SIGAP</div>
    <div class="lp-splash-sub">Sistem Informasi Gerak Aduan Publik</div>
    <div class="lp-splash-bar"><span></span></div>
</div>
<script>
    (function () {
        try {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (sessionStorage.getItem('sigapSplashSeen')) return;

            var root = document.documentElement;
            root.classList.add('lp-splash-on', 'lp-splash-active');

            setTimeout(function () {
                var splash = document.getElementById('lpSplash');
                if (splash) splash.classList.add('hide');
                root.classList.remove('lp-splash-active');
                sessionStorage.setItem('sigapSplashSeen', '1');

                setTimeout(function () { root.classList.remove('lp-splash-on'); }, 800);
            }, 2000);
        } catch (e) {
            document.documentElement.classList.remove('lp-splash-on', 'lp-splash-active');
        }
    })();
</script>

<section class="lp-hero" id="top" aria-label="Hero SIGAP">
    @foreach ($heroSlides as $index => $slide)
        <figure class="lp-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
            <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" style="object-position: {{ $slide['pos'] }};" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
        </figure>
    @endforeach
    <div class="lp-hero-overlay"></div>

    <i class="fa-solid fa-road lp-float f1" aria-hidden="true"></i>
    <i class="fa-solid fa-lightbulb lp-float f2" aria-hidden="true"></i>
    <i class="fa-solid fa-water lp-float f3" aria-hidden="true"></i>
    <i class="fa-solid fa-trash lp-float f4" aria-hidden="true"></i>
    <i class="fa-solid fa-city lp-float f5" aria-hidden="true"></i>

    <div class="lp-hero-content">
        <div class="lp-hero-inner">
            <div class="lp-hero-kicker">
                <i class="fa-solid fa-bullhorn" aria-hidden="true"></i>Sistem Informasi Gerak Aduan Publik
            </div>

            <h1>Laporkan Keluhan Anda Melalui Platform <span>SIGAP</span>!</h1>
            <p class="lp-lead">Maju Bersama SIGAP, Wadah Keluhan Masyarakat Yang Efektif serta Inovatif</p>

            <div class="lp-hero-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Buka dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Buat laporan</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Masuk</a>

                    <div class="lp-hero-warning" role="note">
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                        <span>Untuk membuat laporan, daftar dulu dengan nama, email, dan password.</span>
                    </div>
                @endauth
            </div>

            <div class="lp-hero-stats">
                <div class="lp-stat">
                    <strong>{{ $fmt($stats['total']) }}</strong>
                    <span>Laporan Masuk</span>
                </div>
                <div class="lp-stat">
                    <strong>{{ $fmt($stats['in_progress']) }}</strong>
                    <span>Sedang Diproses</span>
                </div>
                <div class="lp-stat">
                    <strong>{{ $fmt($stats['completed']) }}</strong>
                    <span>Selesai Ditangani</span>
                </div>
            </div>
        </div>
    </div>

    <button class="lp-slider-btn prev" type="button" aria-label="Foto sebelumnya">
        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
    </button>
    <button class="lp-slider-btn next" type="button" aria-label="Foto berikutnya">
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
    </button>

    <div class="lp-slider-pagination">
        @foreach ($heroSlides as $index => $slide)
            <button class="lp-dot {{ $index === 0 ? 'active' : '' }}" type="button" data-dot="{{ $index }}" aria-label="Foto {{ $index + 1 }}"></button>
        @endforeach
    </div>
</section>

<section id="cara-kerjanya" class="lp-section batik-block">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-route" aria-hidden="true"></i>Alur Pengaduan</div>
            <h2>
                Prosedur Pelaporan
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan Prosedur Pelaporan" data-speak="Prosedur Pelaporan. Pertama Anda mengirim laporan, kedua admin memeriksa, ketiga petugas mengerjakan di lapangan, dan keempat Anda menilai hasilnya.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto">Dari laporan dikirim sampai masalah selesai, ada empat langkah yang jelas dan transparan.</p>
        </div>

        <ol class="procedure-grid list-unstyled mb-0">
            <li class="procedure-card" data-step="01">
                <div class="procedure-step">
                    <span class="procedure-step-badge">1</span>
                </div>
                <h3>Anda mengirim laporan</h3>
                <p>Pilih kategori, tulis masalahnya, lalu tambahkan foto dan alamat.</p>
            </li>
            <li class="procedure-card" data-step="02">
                <div class="procedure-step">
                    <span class="procedure-step-badge">2</span>
                </div>
                <h3>Admin memeriksa</h3>
                <p>Jika laporan ditolak, alasannya ditulis di halaman laporan Anda.</p>
            </li>
            <li class="procedure-card" data-step="03">
                <div class="procedure-step">
                    <span class="procedure-step-badge">3</span>
                </div>
                <h3>Petugas mengerjakan</h3>
                <p>Petugas sesuai kategori mengambil laporan, lalu mengunggah foto hasil pekerjaan.</p>
            </li>
            <li class="procedure-card" data-step="04">
                <div class="procedure-step">
                    <span class="procedure-step-badge">4</span>
                </div>
                <h3>Anda menilai hasilnya</h3>
                <p>Setelah selesai, beri nilai 1 sampai 5 dan tulis ulasan jika perlu.</p>
            </li>
        </ol>
    </div>
</section>

<section id="yang-bisa-dilaporkan" class="lp-scope-section lp-section batik-block batik-tinted">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Kategori Layanan</div>
            <h2>
                Ruang Lingkup
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan Ruang Lingkup" data-speak="Ruang Lingkup Pengaduan SIGAP. Meliputi drainase dan saluran air, infrastruktur dan jalan, kebersihan dan sampah, serta penerangan jalan.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto">Pilih kategori yang paling sesuai agar laporan sampai ke petugas yang tepat.</p>
        </div>

        <div class="scope-grid">
            @foreach ($categories as $category)
                <div class="scope-card">
                    <div class="scope-icon">
                        @php
                            $iconMap = [
                                'Drainase & Saluran Air' => 'fa-solid fa-water',
                                'Infrastruktur & Jalan' => 'fa-solid fa-road',
                                'Kebersihan & Sampah' => 'fa-solid fa-trash',
                                'Penerangan Jalan' => 'fa-solid fa-lightbulb',
                                'Layanan Umum' => 'fa-solid fa-city',
                            ];
                            $icon = $iconMap[$category->name] ?? 'fa-solid fa-bolt';
                        @endphp
                        <i class="{{ $icon }}" aria-hidden="true"></i>
                    </div>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="lp-ribbon" aria-label="Keunggulan Layanan SIGAP">
    <div class="lp-ribbon-grid">
        <div class="lp-ribbon-item">
            <span class="lp-ribbon-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
            <div>
                <strong>Respon Terarah</strong>
                <span>Diteruskan langsung ke petugas sesuai kategori</span>
            </div>
        </div>
        <div class="lp-ribbon-item">
            <span class="lp-ribbon-icon"><i class="fa-solid fa-eye" aria-hidden="true"></i></span>
            <div>
                <strong>Transparan & Terpantau</strong>
                <span>Progres penanganan tercatat dari awal hingga selesai</span>
            </div>
        </div>
        <div class="lp-ribbon-item">
            <span class="lp-ribbon-icon"><i class="fa-solid fa-camera" aria-hidden="true"></i></span>
            <div>
                <strong>Bukti Foto Nyata</strong>
                <span>Dilengkapi dokumentasi sebelum dan sesudah kerja</span>
            </div>
        </div>
    </div>
</div>

<section id="visi-misi" class="visi-misi-wrap batik-block">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-compass" aria-hidden="true"></i>Tentang Kami</div>
            <h2>
                Visi & Misi
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan Visi dan Misi" data-speak="Visi dan Misi SIGAP. Visi kami mewujudkan layanan pengaduan yang cepat, transparan, dan mudah diakses oleh semua warga.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto mb-0">Arah dan komitmen kami dalam melayani laporan Anda.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="visi-misi-card visi-featured h-100 p-4 p-lg-5 d-flex flex-column justify-content-center">
                    <div class="visi-misi-header">
                        <span class="visi-misi-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                        <h3>VISI</h3>
                    </div>
                    <p class="mb-0">{{ $visiMisi['visi'] }}</p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="visi-misi-card misi-card h-100 p-4 p-lg-5">
                    <div class="visi-misi-header">
                        <span class="visi-misi-icon"><i class="fa-solid fa-check-double" aria-hidden="true"></i></span>
                        <h3>MISI</h3>
                    </div>
                    <ul class="visi-misi-list mb-0">
                        @foreach ($visiMisi['misi'] as $index => $item)
                            <li>
                                <span class="visi-misi-bullet">{{ $index + 1 }}</span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="hasil-pekerjaan" class="lp-performance-wrap batik-block batik-tinted">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-camera-retro" aria-hidden="true"></i>Kinerja Terbaru</div>
            <h2>
                Capaian Kinerja
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan Capaian Kinerja" data-speak="Capaian Kinerja. Menampilkan dokumentasi foto sebelum dan sesudah dari laporan warga yang telah diselesaikan petugas.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto">Foto sebelum dan sesudah dari laporan warga yang sudah dikerjakan petugas.</p>
        </div>

        @if ($stats['completed'] > 0)
            <div class="performance-carousel-wrap">
                <div class="performance-grid" id="performanceSlider">
                    @foreach ($completedReports as $report)
                        <div>
                            @include('partials.before-after', ['report' => $report])
                        </div>
                    @endforeach
                </div>

                @if ($completedReports->count() > 3)
                    <div class="perf-nav-controls">
                        <button type="button" class="perf-nav-btn" id="perfPrev" aria-label="Geser capaian sebelumnya">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="perf-nav-btn" id="perfNext" aria-label="Geser capaian berikutnya">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif
            </div>
        @else
            <div class="lp-empty">
                <p class="fw-semibold mb-1">Belum ada laporan yang selesai.</p>
                <p class="text-muted mb-0">
                    Hasil pekerjaan petugas akan tampil di sini, lengkap dengan foto sebelum dan sesudah.
                </p>
            </div>
        @endif
    </div>
</section>

<section id="rating-warga" class="lp-rating-wrap batik-block">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-star" aria-hidden="true"></i>Kepuasan Masyarakat</div>
            <h2>
                Rating & Ulasan Warga
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan Rating dan Ulasan Warga" data-speak="Rating dan Ulasan Warga. Rata-rata kepuasan masyarakat adalah {{ number_format($avgRating, 1, ',', '.') }} dari 5 bintang.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto">Penilaian langsung dari warga setelah laporan mereka selesai ditangani petugas.</p>
        </div>

        <div class="rating-summary-banner">
            <div class="rating-score-box">
                <div>
                    <span class="rating-score-num">{{ number_format($avgRating, 1, ',', '.') }}</span>
                    <span class="rating-score-max">/ 5,0</span>
                </div>
                <div>
                    <div class="rating-stars" aria-label="Rata-rata {{ $avgRating }} dari 5 bintang">
                        @for ($s = 1; $s <= 5; $s++)
                            @if ($avgRating >= $s)
                                <i class="fa-solid fa-star"></i>
                            @elseif ($avgRating >= ($s - 0.5))
                                <i class="fa-solid fa-star-half-stroke"></i>
                            @else
                                <i class="fa-solid fa-star star-empty"></i>
                            @endif
                        @endfor
                    </div>
                    <div class="rating-meta-text">
                        Rata-rata kepuasan dari <strong>{{ $fmt($ratedCount) }}</strong> laporan yang dinilai warga
                    </div>
                </div>
            </div>
            <div class="rating-badge-pill">
                <i class="fa-solid fa-shield-check me-1"></i>Terverifikasi Selesai
            </div>
        </div>

        @if ($ratedReports->isNotEmpty())
            <div class="rating-grid">
                @foreach ($ratedReports as $item)
                    <div class="rating-card">
                        <div>
                            <div class="rating-card-top">
                                <div class="rating-card-stars" aria-label="Nilai {{ $item->rating }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= $item->rating ? '' : 'star-muted' }}"></i>
                                    @endfor
                                    <span class="ms-1 fw-bold text-dark small">{{ $item->rating }}.0</span>
                                </div>
                                @if ($item->category)
                                    <span class="rating-card-cat">{{ $item->category->name }}</span>
                                @endif
                            </div>

                            <h3 class="rating-card-title">{{ $item->title }}</h3>

                            @if ($item->review)
                                <p class="rating-card-review">“{{ \Illuminate\Support\Str::limit($item->review, 140) }}”</p>
                            @else
                                <p class="rating-card-review text-muted">“Penanganan laporan berjalan dengan baik.”</p>
                            @endif
                        </div>

                        <div class="rating-card-footer">
                            <div class="rating-avatar">
                                {{ strtoupper(substr($item->user->name ?? 'W', 0, 1)) }}
                            </div>
                            <div class="min-width-0">
                                <div class="fw-bold small text-dark text-truncate">{{ $item->user->name ?? 'Warga' }}</div>
                                <div class="text-muted" style="font-size: .76rem;">
                                    {{ $item->updated_at->locale('id')->translatedFormat('j F Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="lp-empty">
                <p class="fw-semibold mb-1">Belum ada penilaian dari warga.</p>
                <p class="text-muted mb-0">Rating dan ulasan warga akan tampil di sini setelah laporan selesai dinilai.</p>
            </div>
        @endif
    </div>
</section>

<section id="faq" class="faq-wrap batik-block batik-tinted">
    <div class="container">
        <div class="section-intro text-center mx-auto">
            <div class="section-kicker"><i class="fa-solid fa-circle-question" aria-hidden="true"></i>Pertanyaan Umum</div>
            <h2>
                FAQ
                <button type="button" class="voice-btn" title="Dengarkan ringkasan" aria-label="Dengarkan ringkasan FAQ" data-speak="Pertanyaan yang sering diajukan. Silakan pilih pertanyaan di bawah untuk melihat jawaban seputar cara melapor dan memantau aduan.">
                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                </button>
            </h2>
            <p class="lp-sub mx-auto">Jawaban singkat untuk hal yang paling sering ditanyakan warga.</p>
        </div>

        <div class="accordion faq-list" id="faqAccordion">
            @foreach ($faqs as $i => $faq)
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faq-{{ $i }}"
                                aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-{{ $i }}">
                            {{ $faq['q'] }}
                        </button>
                    </h3>
                    <div id="faq-{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">{{ $faq['a'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 px-4 batik-block border-t border-slate-200/80">
    <div class="mx-auto max-w-4xl">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0F294A] via-[#1E3A5F] to-[#162C49] p-8 md:p-12 text-center shadow-xl border border-amber-400/25">
            <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-amber-400/15 blur-2xl"></div>
            <div class="pointer-events-none absolute -left-12 -bottom-12 h-48 w-48 rounded-full bg-blue-400/15 blur-2xl"></div>

            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/40 bg-amber-400/15 px-4 py-1.5 text-xs font-extrabold uppercase tracking-widest text-amber-300 mb-4">
                    <i class="fa-solid fa-bullhorn"></i> Mulai Sekarang
                </span>

                <h2 class="text-2xl md:text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Ada Keluhan Lingkungan di Sekitar Anda?
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-sm md:text-base text-slate-200 leading-relaxed">
                    @auth
                        Anda sudah masuk ke akun SIGAP. Pantau status pengaduan atau kirim laporan baru langsung melalui dashboard Anda.
                    @else
                        Segera buat akun warga untuk menyampaikan pengaduan dan memantau progres penanganannya secara langsung, atau masuk jika Anda sudah memiliki akun.
                    @endauth
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-3.5">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-7 py-3.5 text-sm md:text-base font-extrabold text-[#0F294A] shadow-lg shadow-amber-400/20 transition hover:-translate-y-0.5 hover:bg-amber-300">
                            <i class="fa-solid fa-gauge-high"></i> Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-7 py-3.5 text-sm md:text-base font-extrabold text-[#0F294A] shadow-lg shadow-amber-400/20 transition hover:-translate-y-0.5 hover:bg-amber-300">
                            <i class="fa-solid fa-user-plus"></i> Buat Akun Sekarang
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 rounded-full border-2 border-white/80 bg-white/5 px-7 py-3.5 text-sm md:text-base font-bold text-white transition hover:-translate-y-0.5 hover:bg-white/15 hover:border-white">
                            <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

<div class="lp-credit">
    Sistem Informasi Gerak Aduan Publik - SIGAP
</div>

<button id="batikGlobalToggle" type="button" title="Ubah semua latar blok: Batik / Polos" aria-label="Ubah semua latar blok antara batik dan polos">
    <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>
</button>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. 1 tombol global untuk semua blok + klik langsung pada latar blok
        const batikBlocks = Array.from(document.querySelectorAll('.batik-block'));
        const globalToggle = document.getElementById('batikGlobalToggle');

        function syncGlobalIcon() {
            if (!globalToggle || !batikBlocks.length) return;
            const allPlain = batikBlocks.every(function (b) { return b.classList.contains('is-plain'); });
            globalToggle.setAttribute('title', allPlain ? 'Tampilkan motif batik di semua blok' : 'Ubah semua blok ke latar polos');
            globalToggle.innerHTML = allPlain
                ? '<i class="fa-regular fa-square" aria-hidden="true"></i>'
                : '<i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>';
        }

        if (globalToggle) {
            globalToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                const allPlain = batikBlocks.every(function (b) { return b.classList.contains('is-plain'); });
                batikBlocks.forEach(function (b) {
                    b.classList.toggle('is-plain', !allPlain);
                });
                syncGlobalIcon();
            });
        }

        batikBlocks.forEach(function (block) {
            block.addEventListener('click', function (e) {
                if (e.target.closest('a, button, input, select, textarea, .accordion-button, .procedure-card, .scope-card, .visi-misi-card, .rating-card, .ba')) return;
                block.classList.toggle('is-plain');
                syncGlobalIcon();
            });
        });

        // 2. Navigasi geser horizontal untuk Capaian Kinerja
        const perfSlider = document.getElementById('performanceSlider');
        const perfPrev = document.getElementById('perfPrev');
        const perfNext = document.getElementById('perfNext');

        if (perfSlider && perfPrev && perfNext) {
            perfPrev.addEventListener('click', function (e) {
                e.stopPropagation();
                perfSlider.scrollBy({ left: -perfSlider.clientWidth, behavior: 'smooth' });
            });
            perfNext.addEventListener('click', function (e) {
                e.stopPropagation();
                perfSlider.scrollBy({ left: perfSlider.clientWidth, behavior: 'smooth' });
            });
        }

        // 3. Pemandu Suara (Web Speech API id-ID) + mengecilkan musik latar sementara
        const bgAudio = document.getElementById('bgMusic');
        let activeVoiceBtn = null;

        function resetVoiceState() {
            if (activeVoiceBtn) {
                activeVoiceBtn.classList.remove('speaking');
                activeVoiceBtn.setAttribute('title', 'Dengarkan ringkasan');
                activeVoiceBtn.innerHTML = '<i class="fa-solid fa-volume-high" aria-hidden="true"></i>';
                activeVoiceBtn = null;
            }
            if (bgAudio && !bgAudio.paused) {
                bgAudio.volume = 0.4;
            }
        }

        document.querySelectorAll('.voice-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (!('speechSynthesis' in window)) return;

                const isSame = activeVoiceBtn === btn && window.speechSynthesis.speaking;
                window.speechSynthesis.cancel();
                resetVoiceState();

                if (isSame) return;

                const utter = new SpeechSynthesisUtterance(btn.dataset.speak || '');
                utter.lang = 'id-ID';
                utter.rate = 1.02;

                utter.onstart = function () {
                    activeVoiceBtn = btn;
                    btn.classList.add('speaking');
                    btn.setAttribute('title', 'Hentikan suara');
                    btn.innerHTML = '<i class="fa-solid fa-stop" aria-hidden="true"></i>';
                    if (bgAudio && !bgAudio.paused) bgAudio.volume = 0.08;
                };
                utter.onend = resetVoiceState;
                utter.onerror = resetVoiceState;

                window.speechSynthesis.speak(utter);
            });
        });

        // 4. Slider Hero
        const hero = document.querySelector('.lp-hero');
        const slides = Array.from(document.querySelectorAll('.lp-slide'));
        const dots = Array.from(document.querySelectorAll('.lp-dot'));
        const prevBtn = document.querySelector('.lp-slider-btn.prev');
        const nextBtn = document.querySelector('.lp-slider-btn.next');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const INTERVAL = 6000;

        let current = 0;
        let timer = null;
        let touchStartX = 0;

        function show(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('active', i === current);
                slide.setAttribute('aria-hidden', String(i !== current));
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === current);
            });
        }

        function stop() {
            if (timer) { clearInterval(timer); timer = null; }
        }

        function start() {
            if (reduceMotion || slides.length <= 1) return;
            stop();
            timer = setInterval(function () { show(current + 1); }, INTERVAL);
        }

        if (slides.length <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
        }

        if (prevBtn) prevBtn.addEventListener('click', function () { show(current - 1); start(); });
        if (nextBtn) nextBtn.addEventListener('click', function () { show(current + 1); start(); });
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () { show(Number(dot.dataset.dot)); start(); });
        });

        if (hero) {
            hero.addEventListener('mouseenter', stop);
            hero.addEventListener('mouseleave', start);
            hero.addEventListener('touchstart', function (e) {
                touchStartX = e.changedTouches[0].screenX;
                stop();
            }, { passive: true });
            hero.addEventListener('touchend', function (e) {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 40) show(diff < 0 ? current + 1 : current - 1);
                start();
            }, { passive: true });
        }

        show(0);
        start();
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var targets = document.querySelectorAll(
            '.section-intro, .procedure-card, .scope-card, .visi-misi-card, .rating-summary-banner, .rating-card, .performance-grid > div, .lp-empty, .faq-list'
        );

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;

                var el = entry.target;
                el.classList.add('in');
                observer.unobserve(el);

                var delay = (parseFloat(el.style.getPropertyValue('--d')) || 0) * 1000;
                setTimeout(function () {
                    el.classList.remove('reveal', 'in');
                    el.style.removeProperty('--d');
                }, 800 + delay);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

        targets.forEach(function (el) {
            var siblings = el.parentElement ? Array.from(el.parentElement.children) : [el];
            var index = Math.max(siblings.indexOf(el), 0);
            el.style.setProperty('--d', ((index % 4) * 0.12) + 's');
            el.classList.add('reveal');
            observer.observe(el);
        });
    });
</script>

<audio id="bgMusic" src="{{ asset('audio/welcome.mp3') }}" loop preload="auto"></audio>

<button id="musicToggle" type="button" aria-label="Matikan musik" title="Musik">
    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
</button>

<style>
    #musicToggle {
        position: fixed;
        right: 1.2rem;
        bottom: 1.2rem;
        z-index: 1050;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.3);
        background: rgba(15,41,74,.85);
        color: #fbbf24;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(15,23,42,.25);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        cursor: pointer;
    }
    #musicToggle:hover { background: rgba(15,41,74,1); }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const audio = document.getElementById('bgMusic');
        const btn = document.getElementById('musicToggle');
        const icon = btn.querySelector('i');
        let userMuted = false;

        audio.volume = 0.4;

        function syncIcon() {
            const playing = !audio.paused;
            icon.className = playing ? 'fa-solid fa-volume-high' : 'fa-solid fa-volume-xmark';
            btn.setAttribute('aria-label', playing ? 'Matikan musik' : 'Nyalakan musik');
        }

        function tryPlay() {
            if (userMuted) return Promise.resolve();
            return audio.play().then(syncIcon).catch(function () { syncIcon(); });
        }

        tryPlay().then(function () {
            if (!audio.paused) return;

            const unlock = function () {
                tryPlay();
                ['click', 'keydown', 'touchend'].forEach(function (ev) {
                    document.removeEventListener(ev, unlock);
                });
            };
            ['click', 'keydown', 'touchend'].forEach(function (ev) {
                document.addEventListener(ev, unlock, { once: false });
            });
        });

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (audio.paused) {
                userMuted = false;
                audio.play().then(syncIcon);
            } else {
                userMuted = true;
                audio.pause();
                syncIcon();
            }
        });

        syncIcon();
    });
</script>
@endsection