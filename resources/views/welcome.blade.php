<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="AgriConnect menghubungkan petani, Gapoktan, dan pembeli dalam satu marketplace agribisnis.">

        <title>{{ config('app.name', 'AgriConnect') }}</title>

        <style>
            :root {
                color-scheme: light;
                --green-950: #052e1d;
                --green-900: #064e2c;
                --green-800: #146c43;
                --green-700: #17804e;
                --green-100: #dcfce7;
                --amber-500: #d9951f;
                --amber-100: #fff0c2;
                --slate-950: #0f172a;
                --slate-700: #334155;
                --slate-500: #64748b;
                --white: #ffffff;
            }

            * {
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                margin: 0;
                min-height: 100vh;
                background: #f8faf7;
                color: var(--slate-950);
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            img {
                display: block;
                max-width: 100%;
            }

            .page {
                min-height: 100vh;
                overflow-x: hidden;
            }

            .nav {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 20;
                width: 100%;
                border-bottom: 1px solid rgba(255, 255, 255, 0.18);
                background: rgba(5, 46, 29, 0.88);
                backdrop-filter: blur(16px);
            }

            .nav-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                width: min(1180px, calc(100% - 32px));
                min-height: 72px;
                margin: 0 auto;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
                color: var(--white);
                font-weight: 800;
            }

            .brand-mark {
                display: grid;
                width: 48px;
                height: 48px;
                place-items: center;
            }

            .brand-mark img {
                width: 48px;
                height: 48px;
                object-fit: contain;
            }

            .brand small {
                display: block;
                margin-top: 2px;
                color: rgba(255, 255, 255, 0.72);
                font-size: 12px;
                font-weight: 700;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 24px;
                margin-left: auto;
                margin-right: 8px;
            }

            .nav-links a {
                color: rgba(255, 255, 255, 0.82);
                font-size: 14px;
                font-weight: 700;
                transition: color 150ms ease;
            }

            .nav-links a:hover {
                color: var(--white);
            }

            .nav-actions {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 42px;
                border-radius: 8px;
                padding: 0 18px;
                border: 1px solid transparent;
                font-size: 14px;
                font-weight: 800;
                transition: transform 160ms ease, background 160ms ease, border-color 160ms ease;
            }

            .button:hover {
                transform: translateY(-1px);
            }

            .button-light {
                background: var(--white);
                color: var(--green-900);
            }

            .button-outline {
                border-color: rgba(255, 255, 255, 0.36);
                color: var(--white);
            }

            .button-outline:hover {
                background: rgba(255, 255, 255, 0.12);
            }

            .hero {
                position: relative;
                display: flex;
                align-items: center;
                min-height: calc(100vh - 84px);
                padding: 112px 0 92px;
                overflow: hidden;
                background: var(--green-950);
            }

            .hero-slides {
                position: absolute;
                inset: 0;
                z-index: 0;
            }

            .hero-slide {
                position: absolute;
                inset: 0;
                background-position: center;
                background-size: cover;
                opacity: 0;
                transform: scale(1.08);
                transition: opacity 1100ms ease, transform 7000ms ease;
                will-change: opacity, transform;
            }

            .hero-slide.is-active {
                opacity: 1;
                transform: scale(1);
            }

            .hero-overlay {
                position: absolute;
                inset: 0;
                z-index: 1;
                background: linear-gradient(90deg, rgba(5, 46, 29, 0.95) 0%, rgba(5, 46, 29, 0.78) 38%, rgba(5, 46, 29, 0.22) 74%);
            }

            .hero-inner {
                position: relative;
                z-index: 2;
                width: min(1180px, calc(100% - 32px));
                margin: 0 auto;
            }

            .hero-nav {
                position: absolute;
                top: 50%;
                z-index: 4;
                display: grid;
                place-items: center;
                width: 52px;
                height: 52px;
                transform: translateY(-50%);
                border: 1px solid rgba(255, 255, 255, 0.4);
                border-radius: 50%;
                background: rgba(5, 46, 29, 0.45);
                backdrop-filter: blur(8px);
                color: var(--white);
                cursor: pointer;
                transition: background 160ms ease, transform 160ms ease, border-color 160ms ease;
            }

            .hero-nav:hover {
                background: rgba(5, 46, 29, 0.78);
                border-color: rgba(255, 255, 255, 0.85);
                transform: translateY(-50%) scale(1.06);
            }

            .hero-nav:active {
                transform: translateY(-50%) scale(0.96);
            }

            .hero-nav svg {
                width: 24px;
                height: 24px;
            }

            .hero-nav-prev {
                left: 20px;
            }

            .hero-nav-next {
                right: 20px;
            }

            .hero-dots {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 28px;
                z-index: 4;
                display: flex;
                gap: 10px;
                justify-content: center;
            }

            .hero-dot {
                width: 38px;
                height: 5px;
                padding: 0;
                border: 0;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.38);
                cursor: pointer;
                transition: background 220ms ease, width 220ms ease;
            }

            .hero-dot:hover {
                background: rgba(255, 255, 255, 0.6);
            }

            .hero-dot.is-active {
                width: 54px;
                background: var(--amber-500);
            }

            .hero-content {
                max-width: 720px;
                color: var(--white);
            }

            .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                border-radius: 8px;
                border: 1px solid rgba(255, 255, 255, 0.22);
                background: rgba(255, 255, 255, 0.1);
                padding: 9px 12px;
                color: rgba(255, 255, 255, 0.88);
                font-size: 13px;
                font-weight: 800;
            }

            h1 {
                margin: 22px 0 0;
                max-width: 760px;
                font-size: clamp(38px, 5.6vw, 66px);
                line-height: 1.02;
                letter-spacing: -0.01em;
            }

            .hero-copy {
                max-width: 620px;
                margin: 24px 0 0;
                color: rgba(255, 255, 255, 0.82);
                font-size: clamp(16px, 2vw, 20px);
                line-height: 1.7;
            }

            .hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 30px;
            }

            .hero-actions .button {
                min-height: 50px;
                padding: 0 22px;
            }

            .metrics {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
                max-width: 680px;
                margin-top: 34px;
            }

            .metric {
                border-left: 3px solid var(--amber-500);
                background: rgba(255, 255, 255, 0.1);
                padding: 14px 16px;
                backdrop-filter: blur(10px);
            }

            .metric strong {
                display: block;
                color: var(--amber-100);
                font-size: 24px;
                line-height: 1;
            }

            .metric span {
                display: block;
                margin-top: 8px;
                color: rgba(255, 255, 255, 0.74);
                font-size: 13px;
                font-weight: 700;
            }

            .section {
                padding: 64px 0;
            }

            .section-alt {
                background: var(--green-950);
                color: var(--white);
            }

            .container {
                width: min(1180px, calc(100% - 32px));
                margin: 0 auto;
            }

            .section-head {
                display: flex;
                align-items: end;
                justify-content: space-between;
                gap: 24px;
                margin-bottom: 26px;
            }

            .section-title {
                margin: 0;
                max-width: 660px;
                font-size: clamp(28px, 4vw, 44px);
                line-height: 1.08;
                letter-spacing: 0;
            }

            .section-text {
                max-width: 460px;
                margin: 0;
                color: var(--slate-500);
                line-height: 1.7;
                font-weight: 600;
            }

            .section-alt .section-text {
                color: rgba(255, 255, 255, 0.72);
            }

            .role-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .role-card {
                min-height: 230px;
                border: 1px solid #d9eadc;
                border-radius: 8px;
                background: var(--white);
                padding: 24px;
                box-shadow: 0 20px 48px rgba(15, 23, 42, 0.08);
                transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
            }

            .role-card:hover {
                transform: translateY(-6px);
                border-color: var(--green-700);
                box-shadow: 0 28px 60px rgba(15, 23, 42, 0.14);
            }

            .role-card h3 {
                margin: 0;
                color: var(--green-900);
                font-size: 22px;
            }

            .role-card p {
                margin: 14px 0 0;
                color: var(--slate-500);
                line-height: 1.7;
                font-weight: 600;
            }

            .role-icon {
                display: grid;
                width: 46px;
                height: 46px;
                place-items: center;
                margin-bottom: 18px;
                border-radius: 8px;
                background: var(--green-100);
                color: var(--green-800);
                font-weight: 900;
            }

            .flow {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1px;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.16);
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.16);
            }

            .flow-step {
                background: rgba(255, 255, 255, 0.08);
                padding: 22px;
            }

            .flow-step strong {
                display: block;
                color: var(--amber-100);
                font-size: 13px;
                text-transform: uppercase;
            }

            .flow-step h3 {
                margin: 14px 0 0;
                font-size: 20px;
            }

            .flow-step p {
                margin: 12px 0 0;
                color: rgba(255, 255, 255, 0.72);
                line-height: 1.65;
            }

            .product-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .product-card {
                overflow: hidden;
                border: 1px solid #d9eadc;
                border-radius: 10px;
                background: var(--white);
                box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
                transition: transform 200ms ease, box-shadow 200ms ease;
            }

            .product-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 26px 56px rgba(15, 23, 42, 0.13);
            }

            .product-media {
                position: relative;
                aspect-ratio: 16 / 10;
                background: var(--green-100);
            }

            .product-media img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .product-media .placeholder {
                display: grid;
                place-items: center;
                height: 100%;
                color: var(--green-700, #15803d);
            }

            .product-media .placeholder svg {
                width: 44px;
                height: 44px;
            }

            .product-channel {
                position: absolute;
                top: 12px;
                left: 12px;
                border-radius: 999px;
                padding: 5px 11px;
                background: rgba(5, 46, 29, 0.8);
                color: var(--white);
                font-size: 12px;
                font-weight: 800;
                backdrop-filter: blur(4px);
            }

            .product-body {
                padding: 18px;
            }

            .product-body h3 {
                margin: 0;
                font-size: 18px;
                color: var(--slate-950);
            }

            .product-seller {
                margin: 6px 0 0;
                color: var(--slate-500);
                font-size: 13px;
                font-weight: 600;
            }

            .product-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 16px;
            }

            .product-price {
                color: var(--green-800);
                font-size: 20px;
                font-weight: 800;
            }

            .product-stock {
                color: var(--slate-500);
                font-size: 13px;
                font-weight: 700;
            }

            .ai-band {
                display: grid;
                grid-template-columns: 1.05fr 0.95fr;
                gap: 36px;
                align-items: center;
                overflow: hidden;
                border-radius: 14px;
                background: linear-gradient(125deg, var(--green-950) 0%, var(--green-800) 100%);
                padding: 44px;
                color: var(--white);
            }

            .ai-tag {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.3);
                background: rgba(255, 255, 255, 0.12);
                padding: 7px 13px;
                font-size: 13px;
                font-weight: 800;
            }

            .ai-tag svg {
                width: 16px;
                height: 16px;
            }

            .ai-band h2 {
                margin: 18px 0 0;
                font-size: clamp(26px, 3.4vw, 38px);
                line-height: 1.1;
            }

            .ai-band > div > p {
                margin: 16px 0 0;
                color: rgba(255, 255, 255, 0.82);
                line-height: 1.7;
            }

            .ai-points {
                list-style: none;
                margin: 24px 0 0;
                padding: 0;
                display: grid;
                gap: 13px;
            }

            .ai-points li {
                display: flex;
                gap: 12px;
                align-items: flex-start;
                color: rgba(255, 255, 255, 0.92);
                font-weight: 600;
                line-height: 1.5;
            }

            .ai-points li::before {
                content: "";
                display: grid;
                place-items: center;
                width: 24px;
                height: 24px;
                flex-shrink: 0;
                border-radius: 7px;
                background: var(--amber-500);
                /* Lucide "check" icon */
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23052e1d' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: center;
                background-size: 15px 15px;
            }

            .ai-chat {
                border-radius: 14px;
                background: rgba(255, 255, 255, 0.97);
                padding: 18px;
                box-shadow: 0 28px 60px rgba(5, 46, 29, 0.4);
            }

            .ai-chat-head {
                display: flex;
                align-items: center;
                gap: 11px;
                padding-bottom: 14px;
                border-bottom: 1px solid #e6efe8;
            }

            .ai-avatar {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                border-radius: 11px;
                background: var(--green-700);
                color: var(--white);
                font-weight: 900;
                font-size: 13px;
            }

            .ai-chat-head strong {
                display: block;
                color: var(--slate-950);
                font-size: 15px;
            }

            .ai-status {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                color: #16a34a;
                font-size: 12px;
                font-weight: 800;
            }

            .ai-status::before {
                content: "";
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #16a34a;
            }

            .ai-bubble {
                max-width: 86%;
                margin-top: 14px;
                padding: 11px 14px;
                border-radius: 13px;
                font-size: 14px;
                line-height: 1.55;
            }

            .ai-bubble.user {
                margin-left: auto;
                background: var(--green-700);
                color: var(--white);
                border-bottom-right-radius: 4px;
            }

            .ai-bubble.bot {
                background: #eef5f0;
                color: var(--slate-700);
                border-bottom-left-radius: 4px;
            }

            .cta-band {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
                border-radius: 8px;
                background: var(--green-900);
                padding: 30px;
                color: var(--white);
            }

            .cta-band h2 {
                margin: 0;
                font-size: clamp(26px, 4vw, 40px);
                line-height: 1.1;
            }

            .cta-band p {
                margin: 12px 0 0;
                color: rgba(255, 255, 255, 0.75);
                line-height: 1.7;
            }

            .footer {
                padding: 28px 0;
                color: var(--slate-500);
                font-size: 14px;
                font-weight: 700;
            }

            @media (max-width: 860px) {
                .nav-inner {
                    min-height: 66px;
                }

                .nav-links {
                    display: none;
                }

                .brand small {
                    display: none;
                }

                .button {
                    min-height: 38px;
                    padding: 0 13px;
                }

                .hero {
                    min-height: calc(100vh - 76px);
                    padding-top: 98px;
                }

                .hero-slide {
                    background-position: center right;
                }

                .hero-overlay {
                    background: linear-gradient(180deg, rgba(5, 46, 29, 0.96) 0%, rgba(5, 46, 29, 0.78) 55%, rgba(5, 46, 29, 0.35) 100%);
                }

                .hero-nav {
                    width: 42px;
                    height: 42px;
                }

                .hero-nav svg {
                    width: 20px;
                    height: 20px;
                }

                .hero-nav-prev {
                    left: 10px;
                }

                .hero-nav-next {
                    right: 10px;
                }

                .metrics,
                .role-grid,
                .flow,
                .product-grid,
                .ai-band {
                    grid-template-columns: 1fr;
                }

                .ai-band {
                    padding: 28px;
                }

                .section-head,
                .cta-band {
                    align-items: stretch;
                    flex-direction: column;
                }
            }

            @media (max-width: 520px) {
                .nav-actions {
                    gap: 6px;
                }

                .brand span {
                    max-width: 130px;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }

                .button {
                    font-size: 13px;
                }

                .hero-actions .button {
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <div class="page">
            <header class="nav">
                <div class="nav-inner">
                    <a class="brand" href="{{ url('/') }}">
                        <span class="brand-mark">
                            <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect">
                        </span>
                        <span>
                            AgriConnect
                            <small>Marketplace Agribisnis</small>
                        </span>
                    </a>

                    <nav class="nav-links" aria-label="Navigasi halaman">
                        <a href="#produk">Produk</a>
                        <a href="#agrivo">Agrivo AI</a>
                        <a href="#alur">Cara Kerja</a>
                    </nav>

                    <nav class="nav-actions" aria-label="Navigasi akun">
                        @auth
                            <a class="button button-outline" href="{{ url('/dashboard') }}">Dashboard</a>
                        @else
                            <a class="button button-outline" href="{{ route('login') }}">Login</a>
                            <a class="button button-light" href="{{ route('register') }}">Register</a>
                        @endauth
                    </nav>
                </div>
            </header>

            <main>
                <section class="hero" id="hero" data-carousel data-interval="6000">
                    <div class="hero-slides" data-carousel-track aria-live="polite">
                        <div class="hero-slide is-active" data-carousel-slide role="img" aria-label="Hasil panen segar petani lokal AgriConnect" style="background-image: url('{{ asset('images/agriconnect-hero.png') }}');"></div>
                        <div class="hero-slide" data-carousel-slide role="img" aria-label="Dashboard AgriConnect dan ekosistem agribisnis modern" style="background-image: url('{{ asset('images/agriconnect-hero-2.png') }}');"></div>
                    </div>
                    <div class="hero-overlay"></div>

                    <button type="button" class="hero-nav hero-nav-prev" data-carousel-prev aria-label="Gambar sebelumnya">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" class="hero-nav hero-nav-next" data-carousel-next aria-label="Gambar selanjutnya">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>

                    <div class="hero-dots" data-carousel-dots aria-label="Pilih gambar">
                        <button type="button" class="hero-dot is-active" data-carousel-dot aria-label="Gambar 1"></button>
                        <button type="button" class="hero-dot" data-carousel-dot aria-label="Gambar 2"></button>
                    </div>

                    <div class="hero-inner">
                        <div class="hero-content">
                            <span class="eyebrow">AgriConnect &middot; Marketplace Agribisnis</span>
                            <h1>Hasil panen langsung dari petani ke pembeli.</h1>
                            <p class="hero-copy">
                                Jual hasil panen secara mandiri atau lewat Gapoktan, pantau stok dan penjualan, lalu temukan pembeli pasokan lokal &mdash; semua dalam satu platform yang lebih tertata.
                            </p>

                            <div class="hero-actions">
                                @auth
                                    <a class="button button-light" href="{{ url('/dashboard') }}">Masuk ke Dashboard</a>
                                @else
                                    <a class="button button-light" href="{{ route('register') }}">Mulai Daftar</a>
                                    <a class="button button-outline" href="{{ route('login') }}">Login Akun</a>
                                @endauth
                            </div>

                            <div class="metrics" aria-label="Ringkasan layanan AgriConnect">
                                <div class="metric">
                                    <strong>2 Jalur</strong>
                                    <span>Mandiri atau melalui Gapoktan</span>
                                </div>
                                <div class="metric">
                                    <strong>3 Peran</strong>
                                    <span>Petani, Gapoktan, Customer</span>
                                </div>
                                <div class="metric">
                                    <strong>1 Pasar</strong>
                                    <span>Produk panen siap ditemukan pembeli</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="container">
                        <div class="section-head">
                            <h2 class="section-title">Dibangun untuk rantai agribisnis lokal yang lebih rapi.</h2>
                            <p class="section-text">Setiap peran punya ruang kerja sendiri, dari unggah produk sampai produk terbit di marketplace customer.</p>
                        </div>

                        <div class="role-grid">
                            <article class="role-card">
                                <div class="role-icon">01</div>
                                <h3>Petani</h3>
                                <p>Tambah produk panen, atur harga dan stok, lalu pilih jual mandiri atau serahkan ke Gapoktan.</p>
                            </article>
                            <article class="role-card">
                                <div class="role-icon">02</div>
                                <h3>Gapoktan</h3>
                                <p>Kelola produk anggota, bantu kurasi, dan terbitkan produk ke marketplace saat siap dijual.</p>
                            </article>
                            <article class="role-card">
                                <div class="role-icon">03</div>
                                <h3>Customer</h3>
                                <p>Temukan produk agribisnis yang sudah diterbitkan, baik dari petani mandiri maupun Gapoktan.</p>
                            </article>
                        </div>
                    </div>
                </section>

                <section class="section" id="produk">
                    <div class="container">
                        <div class="section-head">
                            <h2 class="section-title">Produk unggulan yang paling laris.</h2>
                        </div>

                        <div class="product-grid">
                            @forelse ($featuredProducts ?? [] as $product)
                                <article class="product-card">
                                    <div class="product-media">
                                        @if ($product->gambar)
                                            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" loading="lazy">
                                        @else
                                            <div class="placeholder"><x-app-icon name="wheat.svg" /></div>
                                        @endif
                                        <span class="product-channel">{{ $product->salesChannelLabel() }}</span>
                                    </div>
                                    <div class="product-body">
                                        <h3>{{ $product->nama_produk }}</h3>
                                        <p class="product-seller">oleh {{ $product->user?->name ?? 'Petani AgriConnect' }}</p>
                                        <div class="product-foot">
                                            <span class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                                            <span class="product-stock">Stok {{ $product->stok }}</span>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                @foreach ([
                                    ['icon' => 'apple.svg', 'nama' => 'Tomat Segar', 'channel' => 'Jual Mandiri', 'harga' => 12000, 'stok' => 80],
                                    ['icon' => 'wheat.svg', 'nama' => 'Beras Premium', 'channel' => 'Melalui Gapoktan', 'harga' => 14500, 'stok' => 120],
                                    ['icon' => 'leafy-green.svg', 'nama' => 'Sayur Organik', 'channel' => 'Jual Mandiri', 'harga' => 9000, 'stok' => 60],
                                ] as $sample)
                                    <article class="product-card">
                                        <div class="product-media">
                                            <div class="placeholder"><x-app-icon :name="$sample['icon']" /></div>
                                            <span class="product-channel">{{ $sample['channel'] }}</span>
                                        </div>
                                        <div class="product-body">
                                            <h3>{{ $sample['nama'] }}</h3>
                                            <p class="product-seller">Contoh tampilan produk</p>
                                            <div class="product-foot">
                                                <span class="product-price">Rp {{ number_format($sample['harga'], 0, ',', '.') }}</span>
                                                <span class="product-stock">Stok {{ $sample['stok'] }}</span>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            @endforelse
                        </div>

                        <div class="hero-actions" style="margin-top: 28px;">
                            @auth
                                <a class="button button-light" style="background: var(--green-800); color: var(--white);" href="{{ url('/dashboard') }}">Lihat Marketplace</a>
                            @else
                                <a class="button button-light" style="background: var(--green-800); color: var(--white);" href="{{ route('register') }}">Jelajahi Marketplace</a>
                            @endauth
                        </div>
                    </div>
                </section>

                <section class="section section-alt" id="alur">
                    <div class="container">
                        <div class="section-head">
                            <h2 class="section-title">Alur produk dari lahan ke marketplace.</h2>
                            <p class="section-text">AgriConnect menjaga alur tetap jelas supaya status produk mudah dipahami semua pihak.</p>
                        </div>

                        <div class="flow">
                            <article class="flow-step">
                                <strong>Tahap 1</strong>
                                <h3>Petani unggah produk</h3>
                                <p>Produk dibuat dengan informasi harga, stok, deskripsi, dan gambar.</p>
                            </article>
                            <article class="flow-step">
                                <strong>Tahap 2</strong>
                                <h3>Pilih jalur penjualan</h3>
                                <p>Produk bisa langsung mandiri atau masuk antrean pengelolaan Gapoktan.</p>
                            </article>
                            <article class="flow-step">
                                <strong>Tahap 3</strong>
                                <h3>Gapoktan menerbitkan</h3>
                                <p>Produk yang diserahkan kelompok diproses oleh ketua Gapoktan.</p>
                            </article>
                            <article class="flow-step">
                                <strong>Tahap 4</strong>
                                <h3>Customer membeli</h3>
                                <p>Produk berstatus terbit tampil di marketplace untuk pembeli.</p>
                            </article>
                        </div>
                    </div>
                </section>

                <section class="section" id="agrivo">
                    <div class="container">
                        <div class="ai-band">
                            <div>
                                <span class="ai-tag"><x-app-icon name="bot.svg" /> Agrivo AI</span>
                                <h2>Asisten AI yang paham data kebunmu.</h2>
                                <p>
                                    Agrivo AI membaca data produk, stok, dan penjualanmu langsung dari platform, lalu menjawab dalam Bahasa Indonesia. Tanya apa saja, dari stok menipis sampai ringkasan penjualan bulan ini.
                                </p>
                                <ul class="ai-points">
                                    <li>Pantau stok menipis dan komoditas yang perlu diperhatikan hari ini.</li>
                                    <li>Rangkum tren penjualan dan pendapatan tanpa buka banyak halaman.</li>
                                    <li>Jawaban menyesuaikan peranmu &mdash; Petani, Gapoktan, atau Customer.</li>
                                </ul>
                            </div>

                            <div class="ai-chat" aria-hidden="true">
                                <div class="ai-chat-head">
                                    <span class="ai-avatar">AI</span>
                                    <div>
                                        <strong>Agrivo AI</strong>
                                        <span class="ai-status">Online</span>
                                    </div>
                                </div>
                                <div class="ai-bubble user">Produk apa yang stoknya hampir habis?</div>
                                <div class="ai-bubble bot">Ada 2 produk di bawah ambang batas: Cabai Merah (sisa 3) dan Bawang Merah (sisa 4). Mau saya bantu siapkan restok?</div>
                                <div class="ai-bubble user">Berapa total penjualan bulan ini?</div>
                                <div class="ai-bubble bot">Penjualan terbayar bulan ini Rp 4.250.000 dari 18 pesanan. Komoditas terlaris: Beras Premium.</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="section">
                    <div class="container">
                        <div class="cta-band">
                            <div>
                                <h2>Siap masuk ke ekosistem AgriConnect?</h2>
                                <p>Daftar sebagai petani atau customer, lalu mulai gunakan dashboard sesuai peran akun.</p>
                            </div>
                            <div class="hero-actions">
                                @auth
                                    <a class="button button-light" href="{{ url('/dashboard') }}">Dashboard</a>
                                @else
                                    <a class="button button-light" href="{{ route('register') }}">Register</a>
                                    <a class="button button-outline" href="{{ route('login') }}">Login</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="footer">
                <div class="container">
                    AgriConnect - Marketplace agribisnis untuk hasil panen lokal.
                </div>
            </footer>
        </div>

        <script>
            (function () {
                var root = document.querySelector('[data-carousel]');
                if (!root) return;

                var slides = Array.prototype.slice.call(root.querySelectorAll('[data-carousel-slide]'));
                var dots = Array.prototype.slice.call(root.querySelectorAll('[data-carousel-dot]'));
                if (slides.length < 2) return;

                var interval = parseInt(root.getAttribute('data-interval'), 10) || 6000;
                var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var current = 0;
                var timer = null;

                function show(index) {
                    current = (index + slides.length) % slides.length;
                    slides.forEach(function (slide, i) {
                        slide.classList.toggle('is-active', i === current);
                    });
                    dots.forEach(function (dot, i) {
                        dot.classList.toggle('is-active', i === current);
                    });
                }

                function next() { show(current + 1); }
                function prev() { show(current - 1); }

                function start() {
                    if (reduceMotion) return;
                    stop();
                    timer = window.setInterval(next, interval);
                }

                function stop() {
                    if (timer) {
                        window.clearInterval(timer);
                        timer = null;
                    }
                }

                function restart() {
                    stop();
                    start();
                }

                var nextBtn = root.querySelector('[data-carousel-next]');
                var prevBtn = root.querySelector('[data-carousel-prev]');
                if (nextBtn) nextBtn.addEventListener('click', function () { next(); restart(); });
                if (prevBtn) prevBtn.addEventListener('click', function () { prev(); restart(); });

                dots.forEach(function (dot, i) {
                    dot.addEventListener('click', function () { show(i); restart(); });
                });

                root.addEventListener('mouseenter', stop);
                root.addEventListener('mouseleave', start);
                root.addEventListener('focusin', stop);
                root.addEventListener('focusout', start);

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowLeft') { prev(); restart(); }
                    if (e.key === 'ArrowRight') { next(); restart(); }
                });

                // Swipe support for touch devices.
                var startX = null;
                root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
                root.addEventListener('touchend', function (e) {
                    if (startX === null) return;
                    var diff = e.changedTouches[0].clientX - startX;
                    if (Math.abs(diff) > 45) { diff < 0 ? next() : prev(); restart(); }
                    startX = null;
                });

                document.addEventListener('visibilitychange', function () {
                    document.hidden ? stop() : start();
                });

                start();
            })();
        </script>
    </body>
</html>
