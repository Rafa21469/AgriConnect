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
                width: 42px;
                height: 42px;
                place-items: center;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.14);
            }

            .brand-mark img {
                width: 30px;
                height: 30px;
                object-fit: contain;
            }

            .brand small {
                display: block;
                margin-top: 2px;
                color: rgba(255, 255, 255, 0.72);
                font-size: 12px;
                font-weight: 700;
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
                padding: 112px 0 72px;
                background-image:
                    linear-gradient(90deg, rgba(5, 46, 29, 0.94) 0%, rgba(5, 46, 29, 0.76) 38%, rgba(5, 46, 29, 0.18) 72%),
                    url("{{ asset('images/agriconnect-hero.png') }}");
                background-position: center;
                background-size: cover;
            }

            .hero-inner {
                width: min(1180px, calc(100% - 32px));
                margin: 0 auto;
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
                font-size: clamp(42px, 7vw, 82px);
                line-height: 0.98;
                letter-spacing: 0;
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
                    background-image:
                        linear-gradient(180deg, rgba(5, 46, 29, 0.96) 0%, rgba(5, 46, 29, 0.74) 58%, rgba(5, 46, 29, 0.22) 100%),
                        url("{{ asset('images/agriconnect-hero.png') }}");
                    background-position: center right;
                }

                .metrics,
                .role-grid,
                .flow {
                    grid-template-columns: 1fr;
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
                <section class="hero">
                    <div class="hero-inner">
                        <div class="hero-content">
                            <span class="eyebrow">Petani, Gapoktan, dan pembeli dalam satu pasar</span>
                            <h1>AgriConnect</h1>
                            <p class="hero-copy">
                                Platform agribisnis untuk menjual hasil panen secara mandiri, menyerahkan produk ke Gapoktan, dan mempertemukan pembeli dengan pasokan lokal yang lebih tertata.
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

                <section class="section section-alt">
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
    </body>
</html>
