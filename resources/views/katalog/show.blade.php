<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} | {{ config('app.name') }}</title>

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

        main {
            width: min(100%, 1180px);
            margin: 0 auto;
            padding: 34px 24px 60px;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .back-button,
        .cart-link,
        .button,
        .button-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 16px;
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

        .back-button,
        .button-secondary {
            background: linear-gradient(135deg, #edf6ee, #e5f0e7);
            border-color: rgba(157, 200, 170, 0.65);
            color: #1d5d39;
        }

        .back-button:hover,
        .button-secondary:hover {
            background: #e4f1e7;
            transform: translateY(-1px);
        }

        .cart-link,
        .button {
            background: linear-gradient(135deg, #2d7d4f, #235f3d);
            color: #ffffff;
            box-shadow: 0 10px 20px rgba(32, 90, 57, 0.12);
        }

        .cart-link:hover,
        .button:hover {
            background: linear-gradient(135deg, #246b45, #1d5639);
            transform: translateY(-1px);
        }

        .product-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
            gap: 26px;
            align-items: start;
        }

        .media-card,
        .detail-card,
        .info-card {
            border: 1px solid #e7ece8;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 14px 32px rgba(26, 52, 39, 0.04);
        }

        .media-card {
            overflow: hidden;
        }

        .product-image {
            display: grid;
            width: 100%;
            min-height: 420px;
            place-items: center;
            background: linear-gradient(135deg, #f5faf5, #edf3eb);
            padding: 18px;
        }

        .product-image img {
            display: block;
            max-width: 100%;
            max-height: 460px;
            object-fit: contain;
            border-radius: 14px;
        }

        .image-placeholder {
            display: grid;
            width: min(100%, 420px);
            min-height: 240px;
            place-items: center;
            padding: 20px;
            border-radius: 16px;
            border: 1px dashed #bfd1c0;
            background: #f3f8f3;
            color: #526157;
            text-align: center;
        }

        .detail-card,
        .info-card {
            padding: 24px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eaf6ee;
            color: #1d5d39;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 12px;
            color: #1d3129;
            font-size: clamp(28px, 3vw, 38px);
            line-height: 1.2;
            letter-spacing: -0.04em;
        }

        .price {
            margin: 0 0 18px;
            color: #1d5d39;
            font-size: clamp(28px, 3vw, 36px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.04em;
        }

        .meta-list {
            display: grid;
            gap: 8px;
            margin-bottom: 20px;
        }

        .meta-item {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 11px 12px;
            border: 1px solid #ecf0ed;
            border-radius: 12px;
            background: #fbfcfa;
            color: #46564b;
            font-size: 14px;
        }

        .meta-item strong {
            color: #1d3129;
        }

        .description-box {
            margin-bottom: 22px;
            padding: 16px 18px;
            border-left: 4px solid #b9d8c1;
            border-radius: 0 12px 12px 0;
            background: #f5faf5;
            color: #526157;
        }

        .description-box h2 {
            margin: 0 0 6px;
            color: #204a35;
            font-size: 18px;
        }

        .description-box p {
            margin: 0;
        }

        .purchase-form {
            display: grid;
            gap: 14px;
            margin-top: 2px;
        }

        .field-group {
            display: grid;
            gap: 7px;
        }

        .field-group label {
            font-size: 14px;
            font-weight: 700;
            color: #294a3a;
        }

        .field-group input {
            width: 100%;
            min-height: 48px;
            padding: 11px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 12px;
            background: #ffffff;
            color: #23372d;
            font: inherit;
            font-size: 16px;
        }

        .field-group input:focus {
            border-color: #2d7d4f;
            outline: 3px solid rgba(45, 125, 79, 0.12);
        }

        .helper {
            font-size: 13px;
            color: #68746b;
        }

        .error {
            margin-top: 6px;
            padding: 12px 14px;
            border: 1px solid rgba(180, 35, 24, 0.2);
            border-radius: 12px;
            background: #fff1f0;
            color: #b42318;
            font-size: 14px;
        }

        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 8px;
        }

        .button {
            border: 0;
        }

        .info-card {
            margin-top: 24px;
        }

        .info-card h3 {
            margin: 0 0 10px;
            color: #204a35;
            font-size: 20px;
        }

        .info-card ul {
            margin: 0;
            padding-left: 18px;
            color: #526157;
        }

        .info-card li + li {
            margin-top: 8px;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 12px;
            }

            .nav-links {
                justify-content: center;
            }

            .product-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .header-inner {
                padding: 14px 16px;
            }

            .nav-links {
                gap: 4px 14px;
            }

            main {
                padding: 24px 16px 40px;
            }

            .top-actions {
                align-items: flex-start;
            }

            .button-row {
                display: grid;
                grid-template-columns: 1fr;
            }

            .button-row > * {
                width: 100%;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <header>
        <div class="header-inner">
            <div class="logo">{{ config('app.name') }}</div>

            <nav aria-label="Navigasi utama">
                <div class="nav-links">
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ route('katalog.index') }}">Katalog Produk</a>
                    <a href="{{ route('rekomendasi.index') }}">Rekomendasi Beras</a>
                    <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="top-actions">
            <a href="{{ route('katalog.index') }}" class="back-button">← Kembali ke katalog</a>
            <a href="{{ route('keranjang.index') }}" class="cart-link">Keranjang</a>
        </div>

        <div class="product-layout">
            <section class="media-card" aria-label="Foto produk">
                <div class="product-image">
                    @if ($produk->gambar)
                        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="Foto {{ $produk->nama_produk }}">
                    @else
                        <div class="image-placeholder">Foto produk belum tersedia</div>
                    @endif
                </div>
            </section>

            <section class="detail-card" aria-label="Detail produk">
                <span class="eyebrow">{{ $produk->jenis_beras ?: 'Jenis beras' }}</span>
                <h1>{{ $produk->nama_produk }}</h1>
                <div class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>

                <div class="meta-list">
                    <div class="meta-item"><span>Jenis beras</span> <strong>{{ $produk->jenis_beras ?: '-' }}</strong></div>
                    <div class="meta-item"><span>Kualitas</span> <strong>{{ $produk->kualitas ?: '-' }}</strong></div>
                    <div class="meta-item"><span>Berat per kemasan</span> <strong>{{ $produk->berat_kg }} kg</strong></div>
                    <div class="meta-item"><span>Stok tersedia</span> <strong>{{ number_format($produk->stok, 0, ',', '.') }} kemasan</strong></div>
                </div>

                <div class="description-box">
                    <h2>Deskripsi produk</h2>
                    <p>{{ $produk->deskripsi ?: 'Beras dengan kualitas yang cocok untuk kebutuhan rumah tangga dan usaha.' }}</p>
                </div>

                @if ($produk->stok > 0)
                    <form class="purchase-form" action="{{ route('keranjang.items.store', $produk) }}" method="POST">
                        @csrf
                        <div class="field-group">
                            <label for="jumlah_kg">Jumlah pembelian (kg)</label>
                            <input
                                id="jumlah_kg"
                                type="number"
                                name="jumlah_kg"
                                min="{{ $produk->berat_kg }}"
                                step="0.1"
                                value="{{ $produk->berat_kg }}"
                                required
                            >
                            <div class="helper">Minimal pembelian satu kemasan: {{ $produk->berat_kg }} kg.</div>
                        </div>

                        @error('jumlah_kg')
                            <div class="error">{{ $message }}</div>
                        @enderror

                        @error('produk')
                            <div class="error">{{ $message }}</div>
                        @enderror

                        <div class="button-row">
                            <button type="submit" class="button">Tambah ke Keranjang</button>
                            <a href="{{ route('katalog.index') }}" class="button-secondary">Lihat Katalog</a>
                        </div>
                    </form>
                @else
                    <div class="error">Produk ini sedang habis stok.</div>
                    <div class="button-row">
                        <a href="{{ route('katalog.index') }}" class="button-secondary">Kembali ke katalog</a>
                    </div>
                @endif
            </section>
        </div>

        <section class="info-card" aria-label="Informasi pembelian">
            <h3>Catatan pembelian</h3>
            <ul>
                <li>Jumlah pembelian dihitung berdasarkan berat total yang diminta.</li>
                <li>Minimal pembelian adalah satu kemasan produk.</li>
                <li>Stok akan dicek kembali saat checkout agar transaksi tetap aman.</li>
            </ul>
        </section>
    </main>
</body>
</html>
