<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Beras - {{ config('app.name') }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(180deg, #f8faf7 0%, #f1f5ee 100%);
            color: #23372d;
            line-height: 1.6;
        }

        header {
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid #e8eee5;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 24px rgba(23, 63, 44, 0.04);
        }

        .header-inner {
            width: min(100%, 1320px);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 28px;
            padding: 14px 24px;
        }

        .logo {
            color: #1c5d3b;
            font-size: clamp(22px, 2vw, 28px);
            font-weight: 800;
            letter-spacing: -0.04em;
            white-space: nowrap;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            min-width: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px 18px;
        }

        .nav-links a {
            display: inline-flex;
            align-items: center;
            min-height: 36px;
            color: #2d4037;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #267447;
        }

        .container {
            width: min(100%, 1248px);
            margin: 0 auto;
            padding: 32px 24px 44px;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .action-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .back-button,
        .recommendation-link,
        .cart-link,
        button,
        .reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 12px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .back-button {
            background: linear-gradient(135deg, #edf6ee, #e5f0e7);
            color: #1d5d39;
            border-color: rgba(157, 200, 170, 0.65);
        }

        .back-button:hover,
        .reset:hover {
            background: #e4f1e7;
            transform: translateY(-1px);
        }

        .recommendation-link,
        button {
            background: linear-gradient(135deg, #2d7d4f, #235f3d);
            color: #ffffff;
            box-shadow: 0 10px 20px rgba(32, 90, 57, 0.12);
        }

        .recommendation-link:hover,
        button:hover {
            background: linear-gradient(135deg, #246b45, #1d5639);
            transform: translateY(-1px);
        }

        .cart-link {
            border-color: rgba(84, 153, 106, 0.5);
            background: #ffffff;
            color: #1f5e3d;
        }

        .cart-link:hover {
            background: #eef7f0;
            transform: translateY(-1px);
        }

        .heading {
            margin-bottom: 22px;
        }

        .heading h1 {
            margin: 0 0 8px;
            color: #20382d;
            font-size: clamp(28px, 3vw, 38px);
            line-height: 1.15;
            letter-spacing: -0.04em;
        }

        .heading p {
            max-width: 680px;
            margin: 0;
            color: #68746b;
            font-size: 15px;
        }

        .catalog-dashboard-link {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            padding: 8px 12px;
            border: 1px solid #d5e3d6;
            border-radius: 9px;
            background: #f5f9f4;
            color: #20583b;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease, transform 150ms ease;
        }

        .catalog-dashboard-link:hover {
            transform: translateX(-2px);
            border-color: #b7cfba;
            background: #edf5ec;
        }

        .catalog-dashboard-link span {
            font-size: 16px;
            line-height: 1;
        }

        .filter {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(210px, 1fr) auto;
            align-items: end;
            gap: 12px;
            margin: 0 0 26px;
            padding: 18px;
            border: 1px solid #e7ece8;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 24px rgba(22, 48, 35, 0.04);
        }

        .filter-field {
            display: grid;
            min-width: 0;
            gap: 6px;
        }

        .filter-field label {
            color: #44594b;
            font-size: 13px;
            font-weight: 700;
        }

        input,
        select {
            width: 100%;
            min-width: 0;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cedad1;
            border-radius: 12px;
            background: #ffffff;
            color: #22362d;
            font: inherit;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            border-color: #2d7d4f;
            outline: 3px solid rgba(45, 125, 79, 0.12);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .filter-actions button,
        .filter-actions .reset {
            white-space: nowrap;
        }

        .reset {
            background: #edf4e9;
            color: #246a45;
            border: 1px solid rgba(126, 170, 142, 0.7);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            align-items: stretch;
        }

        .card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 18px;
            border: 1px solid #e7ece8;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 14px 32px rgba(26, 52, 39, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 36px rgba(32, 74, 52, 0.08);
        }

        .rice-icon {
            display: grid;
            height: 220px;
            flex: 0 0 220px;
            place-items: center;
            overflow: hidden;
            border-radius: 14px;
            background: linear-gradient(135deg, #f5faf5, #edf3eb);
            font-size: 42px;
            border: 1px solid rgba(200, 217, 206, 0.8);
        }

        .rice-icon img {
            display: block;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            object-fit: contain;
            object-position: center;
        }

        .photo-placeholder {
            padding: 12px;
            color: #526157;
            font-size: 13px;
            line-height: 1.4;
            text-align: center;
        }

        .card h2 {
            min-height: 2.5em;
            margin: 14px 0 10px;
            color: #1c3128;
            font-size: 19px;
            line-height: 1.3;
            letter-spacing: -0.02em;
            overflow-wrap: anywhere;
        }

        .product-tags {
            display: flex;
            min-height: 32px;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 7px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            background: #edf7ef;
            color: #1d5d39;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.4;
        }

        .description {
            min-height: 4.4em;
            margin: 12px 0 18px;
            color: #586c62;
            font-size: 14px;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .card-footer {
            margin-top: auto;
        }

        .price {
            min-height: 1.4em;
            margin: 0 0 10px;
            color: #1d5d39;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.03em;
            overflow-wrap: anywhere;
        }

        .product-details {
            display: grid;
            gap: 5px;
        }

        .detail {
            color: #5b6d63;
            font-size: 13px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .add-cart-form {
            display: flex;
            gap: 8px;
            margin-top: 14px;
        }

        .add-cart-form input {
            width: 82px;
            flex: 0 0 82px;
            text-align: center;
        }

        .add-cart-form button {
            min-width: 0;
            flex: 1;
            padding-inline: 10px;
            white-space: normal;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 14px;
        }

        .view-detail {
            display: inline-flex;
            min-height: 42px;
            flex: 1;
            align-items: center;
            justify-content: center;
            padding: 9px 12px;
            border: 1px solid rgba(144, 177, 151, 0.8);
            border-radius: 10px;
            background: linear-gradient(135deg, #edf4e9, #e7f2e9);
            color: #1d5d39;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
        }

        .stock-out {
            margin: 14px 0 0;
            color: #b42318;
            font-weight: 700;
        }

        .empty {
            padding: 32px 24px;
            border: 1px solid #e9efe8;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            color: #68746b;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .empty h3 {
            margin: 0 0 6px;
            color: #23372d;
        }

        .empty p {
            margin: 0;
        }

        footer {
            padding: 22px 20px;
            background: #ffffff;
            color: #68746b;
            text-align: center;
            font-size: 13px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 12px;
            }

            .nav-links {
                justify-content: center;
            }

            .filter {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .filter-field:first-child,
            .filter-field:nth-child(2) {
                grid-column: 1 / -1;
            }

            .filter-actions {
                grid-column: 1 / -1;
            }

            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 0;
            }

            .header-inner {
                padding: 14px 16px;
            }

            .nav-links {
                gap: 4px 14px;
            }

            .nav-links a {
                min-height: 32px;
                font-size: 12px;
            }

            .container {
                padding: 24px 16px 36px;
            }

            .top-actions {
                align-items: flex-start;
                margin-bottom: 24px;
            }

            .action-group {
                width: 100%;
            }

            .action-group > a {
                flex: 1;
                padding-inline: 10px;
                text-align: center;
            }

            .filter {
                grid-template-columns: minmax(0, 1fr);
                gap: 10px;
                padding: 14px;
            }

            .filter-field:first-child,
            .filter-field:nth-child(2),
            .filter-actions {
                grid-column: 1;
            }

            .filter-actions > * {
                min-width: 0;
                flex: 1;
                padding-inline: 10px;
                white-space: normal;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 16px;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>

@php
    $cartCount = data_get(session('cart'), 'user_id') === auth()->id()
        ? count(data_get(session('cart'), 'items', []))
        : 0;
@endphp

<header class="store-header">
    <div class="header-inner">
        <a class="store-brand" href="{{ route('beranda') }}"><span class="store-brand-mark" aria-hidden="true">B</span><span><strong>{{ config('app.name') }}</strong><small>Beras pilihan untuk setiap kebutuhan</small></span></a>
        <nav class="store-nav" aria-label="Navigasi utama">
            <div class="nav-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a aria-current="page" href="{{ route('katalog.index') }}">Katalog</a>
                <a href="{{ route('rekomendasi.index') }}">Rekomendasi</a>
                @auth
                    @if (auth()->user()->isPelanggan())
                        <a href="{{ route('pesanan.index') }}">Pesanan</a>
                    @endif
                @endauth
            </div>
            <div class="nav-actions">
                <a class="store-cart-link" href="{{ route('keranjang.index') }}" aria-label="Keranjang ({{ $cartCount }})">Keranjang (<span class="catalog-cart-count">{{ $cartCount }}</span>)</a>
                @guest
                    @include('_manager-login-menu')
                    <a class="store-login-link" href="{{ route('pelanggan.login') }}">Masuk</a>
                @endguest
            </div>
        </nav>
    </div>
</header>

<main class="catalog-shell">
    <div class="catalog-intro">
        <div>
            @auth
                @if (auth()->user()->isPelanggan())
                    <a class="catalog-dashboard-link" href="{{ route('pelanggan.dashboard') }}"><span aria-hidden="true">←</span> Kembali ke Dashboard</a>
                @endif
            @endauth
            <span class="store-eyebrow">Pilih dengan tenang</span>
            <h1>Katalog beras</h1>
            <p>Bandingkan jenis, kualitas, berat, dan ketersediaan sebelum menentukan pilihan.</p>
        </div>
        <a class="catalog-help-link" href="{{ route('rekomendasi.index') }}">Belum tahu pilihan? <strong>Coba rekomendasi <span aria-hidden="true">↗</span></strong></a>
    </div>

    <div class="catalog-layout">
        <aside class="catalog-filter-panel">
            <div class="catalog-filter-title"><span class="filter-symbol" aria-hidden="true">⌕</span><div><strong>Temukan beras</strong><small>Saring pilihan katalog</small></div></div>
            <form class="catalog-filter" action="{{ route('katalog.index') }}" method="GET">
                <label for="cari">Cari produk</label>
                <input id="cari" type="search" name="cari" value="{{ request('cari') }}" placeholder="Nama atau jenis beras">
                <label for="jenis_beras">Jenis beras</label>
                <select id="jenis_beras" name="jenis_beras">
                    <option value="">Semua jenis</option>
                    @foreach($jenisBeras as $jenis)
                        <option value="{{ $jenis }}" {{ request('jenis_beras') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
                <button type="submit">Terapkan pencarian <span aria-hidden="true">→</span></button>
                <a class="catalog-reset" href="{{ route('katalog.index') }}">Hapus filter</a>
            </form>
            <div class="catalog-aside-note"><span aria-hidden="true">i</span><p>Periksa berat kemasan dan stok yang tersedia pada setiap produk.</p></div>
        </aside>

        <section class="catalog-results" aria-label="Daftar produk beras">
            <div class="catalog-results-heading">
                <div><span class="store-eyebrow">Pilihan untuk Anda</span><h2>Produk beras</h2></div>
                <span class="catalog-result-note">Gunakan filter untuk menemukan produk</span>
            </div>
            @if($produk->isEmpty())
                <div class="catalog-empty"><span aria-hidden="true">⌕</span><h3>Produk belum ditemukan</h3><p>Coba kata pencarian atau jenis beras yang lain.</p><a href="{{ route('katalog.index') }}">Lihat semua produk</a></div>
            @else
                <div class="catalog-product-grid">
                    @foreach($produk as $item)
                        <article class="catalog-product-card">
                            <a class="catalog-product-media" href="{{ route('katalog.show', $item) }}" aria-label="Lihat detail {{ $item->nama_produk }}">
                                @if ($item->gambar)
                                    <img src="{{ asset('storage/'.$item->gambar) }}" alt="Foto {{ $item->nama_produk }}" loading="lazy">
                                @else
                                    <span class="catalog-image-placeholder"><span aria-hidden="true">✳</span> Foto belum tersedia</span>
                                @endif
                                <span class="catalog-image-index">BERAS PILIHAN</span>
                            </a>
                            <div class="catalog-product-content">
                                <div class="catalog-product-kicker"><span>{{ $item->jenis_beras ?: 'Beras' }}</span><span>{{ $item->kualitas ?: 'Kualitas pilihan' }}</span></div>
                                <h3><a href="{{ route('katalog.show', $item) }}">{{ $item->nama_produk }}</a></h3>
                                <p class="catalog-product-weight">Kemasan {{ $item->berat_kg }} kg <span aria-hidden="true">·</span> {{ $item->stok > 0 ? number_format($item->stok, 0, ',', '.').' tersedia' : 'Stok habis' }}</p>
                                <div class="catalog-product-purchase">
                                    <strong class="catalog-product-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                                    @if ($item->stok > 0)
                                        <form class="catalog-add-form" action="{{ route('keranjang.items.store', $item) }}" method="POST">
                                            @csrf
                                            <label class="sr-only" for="jumlah-{{ $item->id }}">Jumlah kemasan {{ $item->nama_produk }}</label>
                                            <input id="jumlah-{{ $item->id }}" type="number" name="jumlah" min="1" max="{{ $item->stok }}" value="1" required>
                                            <button type="submit">Tambah <span aria-hidden="true">+</span></button>
                                        </form>
                                    @else
                                        <span class="catalog-sold-out">Produk sedang habis</span>
                                    @endif
                                </div>
                                <a class="catalog-detail-link" href="{{ route('katalog.show', $item) }}">Lihat detail produk <span aria-hidden="true">↗</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</main>

<footer class="store-footer">
    <div class="footer-main"><a class="store-brand footer-brand" href="{{ route('beranda') }}"><span class="store-brand-mark" aria-hidden="true">B</span><span><strong>{{ config('app.name') }}</strong><small>Sistem informasi penjualan grosir beras</small></span></a><p>Pilihan beras untuk rumah, usaha, dan kebutuhan grosir Anda.</p><a class="footer-top-link" href="#">Kembali ke atas ↑</a></div>
    <div class="footer-bottom"><span>&copy; {{ date('Y') }} {{ config('app.name') }}</span><div><a href="{{ route('beranda') }}">Beranda</a><a href="{{ route('rekomendasi.index') }}">Rekomendasi</a><a href="{{ route('keranjang.index') }}">Keranjang</a></div></div>
</footer>

</body>
</html>
