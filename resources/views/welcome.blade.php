<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Grosir Beras</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f8f4;
            color: #24352b;
            line-height: 1.6;
        }

        header {
            background: #ffffff;
            padding: 14px 24px;
            border-bottom: 1px solid #e7e9e2;
        }

        .header-inner {
            width: min(100%, 1320px);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #267447;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
            min-width: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            white-space: nowrap;
        }

        nav a {
            color: #35443a;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #267447;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-left: 18px;
            border-left: 1px solid #e5e9e2;
            white-space: nowrap;
        }

        .nav-login-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            min-height: 34px;
            padding: 6px 11px;
            font-weight: 700;
            font-size: 12px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .nav-login-admin {
            background: #267447;
            color: #ffffff;
        }

        .nav-login-admin:hover {
            background: #1c5d38;
            color: #ffffff;
        }

        .nav-login-pelanggan {
            background: #edf7ee;
            color: #267447;
            border-color: #9bc7a5;
        }

        .nav-login-pelanggan:hover {
            background: #e1f2e4;
            color: #1f5a38;
        }

        .nav-dashboard-customer {
            background: #e8f2e8;
            color: #267447;
            border-color: #c4d9c7;
        }

        .nav-dashboard-customer:hover {
            background: #deebdf;
            color: #1f5a38;
        }

        .nav-account {
            display: flex;
            align-items: center;
        }

        .nav-logout-form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .nav-user {
            color: #34483a;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-logout-btn {
            background: #fff1f0;
            color: #b42318;
            border: 1px solid #e7b8b5;
            cursor: pointer;
        }

        .nav-logout-btn:hover {
            background: #fde7e5;
            color: #912018;
        }

        .hero {
            padding: 75px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            background: #edf4e9;
        }

        .hero-text {
            max-width: 650px;
        }

        .label {
            display: inline-block;
            background: #d8ead5;
            color: #267447;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 45px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            color: #5d6a60;
            margin-bottom: 25px;
        }

        .button {
            display: inline-block;
            background: #267447;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            margin: 0 8px 10px 0;
        }

        .button:hover {
            background: #1c5d38;
        }

        .button-secondary {
            background: white;
            color: #267447;
            border: 1px solid #267447;
        }

        .button-secondary:hover {
            background: #e2eee2;
            color: #1c5d38;
        }

        .login-actions {
            display: none;
        }

        .hero-visual {
            position: relative;
            width: min(42%, 500px);
            flex-shrink: 0;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            border-radius: 20px;
            background: #dce8d3;
            isolation: isolate;
        }

        .hero-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .hero-visual::after {
            position: absolute;
            z-index: 0;
            right: 0;
            bottom: 0;
            left: 0;
            height: 55%;
            background: linear-gradient(transparent, rgb(13 45 27 / 76%));
            content: "";
            pointer-events: none;
        }

        .hero-caption {
            position: absolute;
            z-index: 1;
            right: 24px;
            bottom: 22px;
            left: 24px;
            color: #ffffff;
            text-shadow: 0 1px 8px rgb(0 0 0 / 30%);
        }

        .hero-caption h2 {
            margin-bottom: 4px;
            font-size: 22px;
            line-height: 1.25;
        }

        .hero-caption p {
            margin: 0;
            color: #f1f7f2;
            font-size: 14px;
        }

        section {
            padding: 55px 7%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 32px;
        }

        .section-title h2 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #68746b;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e9ece5;
        }

        .feature-card .icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .feature-card h3 {
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #68746b;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .feature-link {
            color: #267447;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
        }

        .feature-link:hover {
            text-decoration: underline;
        }

        .cta {
            background: #267447;
            color: white;
            text-align: center;
            padding: 45px 7%;
        }

        .cta p {
            color: #e5f1e8;
            margin: 10px 0 22px;
        }

        .cta .button {
            background: white;
            color: #267447;
        }

        .cta .button:hover {
            background: #e8f2e8;
        }

        footer {
            padding: 22px 7%;
            text-align: center;
            background: white;
            color: #68746b;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 12px;
            }

            nav {
                justify-content: center;
                flex-wrap: wrap;
                gap: 12px 18px;
                width: 100%;
            }

            .nav-actions {
                justify-content: center;
                flex-wrap: wrap;
                width: 100%;
                white-space: normal;
            }

            .hero {
                flex-direction: column;
                align-items: flex-start;
                padding-top: 45px;
            }

            .hero-visual {
                width: 100%;
            }

            .features {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 480px) {
            header {
                padding: 14px 20px;
            }

            nav {
                gap: 10px 14px;
            }

            .nav-actions {
                justify-content: center;
                gap: 10px 12px;
                padding-left: 0;
                border-left: 0;
            }

            .nav-links {
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            nav a {
                font-size: 12px;
            }

            .nav-login-btn {
                padding: 6px 10px;
            }

            .hero-caption {
                right: 18px;
                bottom: 16px;
                left: 18px;
            }

            .hero-caption h2 {
                font-size: 20px;
            }

            .hero-caption p {
                font-size: 13px;
            }

            h1 {
                font-size: 31px;
            }

            .section-title h2 {
                font-size: 25px;
            }

            .login-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .login-actions .button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    @include('_design-system')
</head>

<body>
    <header class="store-header">
        <div class="header-inner">
            <a class="store-brand" href="{{ route('beranda') }}" aria-label="{{ config('app.name') }} Beranda">
                <span class="store-brand-mark" aria-hidden="true">B</span>
                <span><strong>{{ config('app.name') }}</strong><small>Beras pilihan untuk setiap kebutuhan</small></span>
            </a>

            <nav class="store-nav" aria-label="Navigasi utama">
                <div class="nav-links">
                    <a href="#beranda">Beranda</a>
                    <a href="{{ route('katalog.index') }}">Katalog</a>
                    <a href="#keunggulan">Tentang kami</a>
                </div>

                <div class="nav-actions">
                    @if (auth()->check())
                        @if (auth()->user()->isOwner())
                            <div class="nav-account">
                                <span class="nav-user">{{ auth()->user()->name }}</span>
                            </div>
                            <a class="nav-login-btn nav-login-admin"
                               href="{{ route('owner.dashboard') }}">
                                Dashboard Owner
                            </a>

                            <form class="nav-logout-form" action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button class="nav-login-btn nav-logout-btn" type="submit">Keluar</button>
                            </form>
                        @elseif (auth()->user()->isKaryawanToko())
                            <div class="nav-account">
                                <span class="nav-user">{{ auth()->user()->name }}</span>
                            </div>
                            <a class="nav-login-btn nav-login-admin"
                               href="{{ route('karyawan.dashboard') }}">
                                Dashboard Karyawan
                            </a>

                            <form class="nav-logout-form" action="{{ route('karyawan.logout') }}" method="POST">
                                @csrf
                                <button class="nav-login-btn nav-logout-btn" type="submit">Keluar</button>
                            </form>
                        @elseif (auth()->user()->isPelanggan())
                            <div class="nav-account">
                                <span class="nav-user">{{ auth()->user()->name }}</span>
                            </div>
                            <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                            <a class="store-cart-link" href="{{ route('keranjang.index') }}">Keranjang <span aria-hidden="true">→</span></a>
                            <a class="nav-login-btn nav-dashboard-customer" href="{{ route('pelanggan.dashboard') }}">Dashboard Pelanggan</a>

                            <form class="nav-logout-form" action="{{ route('pelanggan.logout') }}" method="POST">
                                @csrf
                                <button class="nav-login-btn nav-logout-btn" type="submit">Keluar</button>
                            </form>
                        @endif
                    @else
                        <a class="store-cart-link" href="{{ route('keranjang.index') }}">Keranjang <span aria-hidden="true">→</span></a>
                        @include('_manager-login-menu')
                        <a class="store-login-link" href="{{ route('pelanggan.login') }}">Masuk</a>
                        <a class="store-cta store-cta-small" href="{{ route('katalog.index') }}">Belanja beras</a>
                    @endif
                </div>
            </nav>
        </div>
    </header>

    <main>
        <section class="store-hero" id="beranda">
            <div class="store-hero-copy">
                <span class="store-eyebrow"><span aria-hidden="true">✳</span> Beras berkualitas, belanja lebih praktis</span>
                <h1>Belanja beras pilihan, <em>lebih mudah.</em></h1>
                <p>Temukan jenis beras, kualitas, harga, dan ketersediaan dalam satu tempat. Untuk kebutuhan rumah maupun usaha.</p>
                <div class="store-hero-actions">
                    <a class="store-cta" href="{{ route('katalog.index') }}">Jelajahi katalog <span aria-hidden="true">↗</span></a>
                    <a class="store-text-link" href="{{ route('rekomendasi.index') }}">Butuh rekomendasi? <span aria-hidden="true">→</span></a>
                </div>
                <div class="store-hero-proof">
                    <span class="proof-icon" aria-hidden="true">✓</span>
                    <span><strong>Pilih sesuai kebutuhan</strong><small>Lihat detail dan stok sebelum memesan</small></span>
                </div>
            </div>
            <div class="store-hero-media">
                <img src="{{ asset('images/beras-hero.jpg') }}" alt="Beras putih dan bulir padi pilihan">
                <div class="store-photo-note"><span class="store-photo-dot"></span><span><strong>Temukan pilihan Anda</strong><small>Katalog beras {{ config('app.name') }}</small></span></div>
                <span class="store-hero-index" aria-hidden="true">01 / BERAS PILIHAN</span>
            </div>
        </section>

        <section class="store-benefits" id="keunggulan">
            <div class="store-section-heading">
                <div><span class="store-eyebrow">Belanja dengan percaya diri</span><h2>Semua yang Anda perlukan, sebelum membeli.</h2></div>
                <p>Informasi produk tersaji jelas agar Anda dapat menentukan pilihan dengan nyaman.</p>
            </div>
            <div class="store-benefit-grid">
                <article class="store-benefit">
                    <span class="benefit-number">01</span><span class="benefit-icon" aria-hidden="true">⌕</span>
                    <h3>Pilihan mudah ditemukan</h3><p>Telusuri katalog dan cari produk berdasarkan nama atau jenis beras.</p>
                </article>
                <article class="store-benefit"><span class="benefit-number">02</span><span class="benefit-icon" aria-hidden="true">◎</span><h3>Detail produk transparan</h3><p>Bandingkan kualitas, berat kemasan, harga, dan stok pada halaman produk.</p></article>
                <article class="store-benefit"><span class="benefit-number">03</span><span class="benefit-icon" aria-hidden="true">↗</span><h3>Pesan dengan praktis</h3><p>Tambahkan produk ke keranjang dan lanjutkan pesanan melalui checkout.</p></article>
            </div>
        </section>

        <section class="store-discovery" aria-labelledby="discovery-heading">
            <div class="store-section-heading">
                <div><span class="store-eyebrow">Temukan beras yang tepat</span><h2 id="discovery-heading">Mulai dari kebutuhan Anda.</h2></div>
                <a class="store-text-link" href="{{ route('katalog.index') }}">Lihat semua produk <span aria-hidden="true">→</span></a>
            </div>
            <div class="store-discovery-grid">
                <a class="discovery-card discovery-card-photo" href="{{ route('katalog.index') }}">
                    <img src="{{ asset('images/beras-hero.jpg') }}" alt="" loading="lazy">
                    <span class="discovery-overlay"></span>
                    <span class="discovery-copy"><small>01 · KATALOG</small><strong>Jelajahi semua pilihan beras</strong><span>Temukan produk yang sesuai <b aria-hidden="true">↗</b></span></span>
                </a>
                <a class="discovery-card discovery-card-sage" href="{{ route('katalog.index') }}"><span class="discovery-mark" aria-hidden="true">01</span><span class="discovery-copy"><small>PILIHAN BERDASARKAN DETAIL</small><strong>Bandingkan jenis dan kualitas.</strong><span>Gunakan filter katalog untuk mempersempit pilihan <b aria-hidden="true">↗</b></span></span></a>
                <a class="discovery-card discovery-card-cream" href="{{ route('rekomendasi.index') }}"><span class="discovery-mark" aria-hidden="true">02</span><span class="discovery-copy"><small>PERLU BANTUAN MEMILIH?</small><strong>Coba sistem rekomendasi.</strong><span>Sesuaikan pilihan dengan kebutuhan Anda <b aria-hidden="true">↗</b></span></span></a>
            </div>
        </section>

        <section class="store-steps" aria-labelledby="steps-heading">
            <div class="steps-intro"><span class="store-eyebrow">Proses sederhana</span><h2 id="steps-heading">Dari pilihan ke pesanan, tanpa ribet.</h2><p>Ikuti langkah mudah untuk mulai berbelanja di {{ config('app.name') }}.</p><a class="store-cta" href="{{ route('katalog.index') }}">Mulai belanja <span aria-hidden="true">↗</span></a></div>
            <ol class="steps-list"><li><span>01</span><div><strong>Temukan produk</strong><p>Jelajahi katalog dan periksa detail beras.</p></div></li><li><span>02</span><div><strong>Masukkan ke keranjang</strong><p>Tentukan jumlah dan tinjau pilihan Anda.</p></div></li><li><span>03</span><div><strong>Selesaikan checkout</strong><p>Isi informasi pengiriman untuk membuat pesanan.</p></div></li></ol>
        </section>
    </main>

    <footer class="store-footer" id="tentang">
        <div class="footer-main"><a class="store-brand footer-brand" href="{{ route('beranda') }}"><span class="store-brand-mark" aria-hidden="true">B</span><span><strong>{{ config('app.name') }}</strong><small>Sistem informasi penjualan grosir beras</small></span></a><p>Pilihan beras untuk rumah, usaha, dan kebutuhan grosir Anda.</p><a class="footer-top-link" href="#beranda">Kembali ke atas ↑</a></div>
        <div class="footer-bottom"><span>&copy; {{ date('Y') }} {{ config('app.name') }}</span><div><a href="{{ route('katalog.index') }}">Katalog</a><a href="{{ route('rekomendasi.index') }}">Rekomendasi</a>@guest<a href="{{ route('pelanggan.login') }}">Masuk</a>@elseif(auth()->user()->isPelanggan())<a href="{{ route('pelanggan.dashboard') }}">Dashboard Pelanggan</a>@endif</div></div>
    </footer>
</body>
</html>