<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - {{ config('app.name') }}</title>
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
            padding: 14px 24px;
            border-bottom: 1px solid #e8eee5;
            background: rgba(255, 255, 255, 0.94);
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
            min-width: 0;
            align-items: center;
            justify-content: flex-end;
            gap: 18px;
        }

        .nav-links,
        .nav-account {
            display: flex;
            align-items: center;
        }

        .nav-links {
            flex-wrap: wrap;
            gap: 4px 18px;
        }

        .nav-links a {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            color: #2d4037;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: #267447;
        }

        .nav-account {
            gap: 12px;
            padding-left: 18px;
            border-left: 1px solid #e5e9e2;
        }

        .nav-user {
            max-width: 180px;
            color: #213d30;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .logout {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid rgba(179, 62, 58, 0.18);
            border-radius: 999px;
            background: linear-gradient(135deg, #fff3f2, #ffe4e1);
            color: #b42318;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .logout:hover {
            background: #ffe8e4;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(180, 35, 24, 0.08);
        }

        main {
            width: min(100%, 1148px);
            margin: 32px auto;
            padding: 0 24px 56px;
        }

        .hero {
            margin-bottom: 24px;
            padding: 30px;
            border: 1px solid rgba(144, 187, 158, 0.35);
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(224, 238, 228, 0.9), rgba(245, 247, 241, 0.9));
            box-shadow: 0 14px 28px rgba(27, 51, 35, 0.05);
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 9px;
            color: #267447;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 0 0 8px;
            color: #174e35;
            font-size: clamp(28px, 3vw, 38px);
            line-height: 1.2;
            letter-spacing: -0.03em;
            overflow-wrap: anywhere;
        }

        .hero p {
            max-width: 720px;
            margin: 0;
            color: #53685f;
            font-size: 15px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: 18px;
        }

        .card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            padding: 22px;
            border: 1px solid rgba(217, 227, 220, 0.9);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 36px rgba(32, 74, 52, 0.08);
        }

        .card h2 {
            margin: 0 0 10px;
            color: #1f4634;
            font-size: 20px;
            line-height: 1.3;
            letter-spacing: -0.02em;
        }

        .card p {
            margin: 0 0 20px;
            color: #68746b;
            font-size: 14px;
        }

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: auto;
        }

        .action {
            display: inline-flex;
            min-height: 44px;
            flex: 1 1 150px;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: linear-gradient(135deg, #2d7d4f, #235f3d);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.2s ease, color 0.2s ease;
            box-shadow: 0 10px 20px rgba(32, 90, 57, 0.12);
        }

        .action:hover {
            background: linear-gradient(135deg, #246b45, #1d5639);
            transform: translateY(-1px);
        }

        .secondary {
            border-color: rgba(144, 177, 151, 0.8);
            background: linear-gradient(135deg, #edf4e9, #e7f2e9);
            color: #1d5d39;
            box-shadow: none;
        }

        .secondary:hover {
            background: linear-gradient(135deg, #eaf4ec, #e2f0e6);
            color: #1d5d39;
        }

        .success {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid rgba(111, 164, 122, 0.35);
            border-radius: 12px;
            background: #e1efe0;
            color: #267447;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 10px;
            }

            nav {
                width: 100%;
                flex-direction: column;
                gap: 8px;
            }

            .nav-links {
                justify-content: center;
            }

            .nav-account {
                justify-content: center;
                padding: 0;
                border: 0;
            }

            .card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 14px 16px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                gap: 2px 14px;
            }

            .nav-links a {
                min-height: 32px;
                font-size: 12px;
            }

            .nav-account {
                width: 100%;
                justify-content: center;
            }

            .nav-user {
                max-width: none;
                text-align: center;
            }

            .logout {
                width: 100%;
            }

            main {
                margin-top: 24px;
                padding: 0 16px 40px;
            }

            .hero {
                padding: 22px 20px;
                border-radius: 16px;
            }

            .card-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 14px;
            }

            .card {
                padding: 20px;
            }

            .card-actions {
                flex-direction: column;
            }

            .action {
                width: 100%;
                flex: 0 0 auto;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <header>
        <div class="header-inner">
            <div class="logo">{{ config('app.name') }}</div>
            <nav aria-label="Navigasi pelanggan">
                <div class="nav-links">
                    <a href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                    <a href="{{ route('katalog.index') }}">Katalog Produk</a>
                    <a href="{{ route('rekomendasi.index') }}">Rekomendasi Beras</a>
                    <a href="{{ route('keranjang.index') }}">Keranjang ({{ count(session('cart.items', [])) }})</a>
                    <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                </div>
                <div class="nav-account">
                    <span class="nav-user">{{ $pelanggan->name }}</span>
                    <form action="{{ route('pelanggan.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Logout</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <section class="hero">
            <span class="eyebrow">Dashboard pelanggan</span>
            <h1>Selamat datang, {{ $pelanggan->name }}</h1>
            <p>Kelola kebutuhan beras Anda dengan katalog produk dan rekomendasi yang sesuai kebutuhan rumah tangga atau bisnis.</p>
        </section>

        <div class="card-grid">
            <div class="card">
                <h2>Katalog Produk</h2>
                <p>Jelajahi pilihan beras yang tersedia berdasarkan jenis, kualitas, dan stok.</p>
                <div class="card-actions">
                    <a class="action" href="{{ route('katalog.index') }}">Lihat Katalog</a>
                    <a class="action secondary" href="{{ route('keranjang.index') }}">Buka Keranjang</a>
                </div>
            </div>

            <div class="card">
                <h2>Rekomendasi Beras</h2>
                <p>Cari produk terbaik berdasarkan anggaran, kualitas, dan kebutuhan jumlah beras Anda.</p>
                <div class="card-actions">
                    <a class="action secondary" href="{{ route('rekomendasi.index') }}">Cari Rekomendasi</a>
                </div>
            </div>

            <div class="card">
                <h2>Riwayat Pesanan</h2>
                <p>Lihat kode, total, status, dan rincian pesanan yang pernah Anda buat.</p>
                <div class="card-actions">
                    <a class="action secondary" href="{{ route('pesanan.index') }}">Lihat Riwayat Pesanan</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
