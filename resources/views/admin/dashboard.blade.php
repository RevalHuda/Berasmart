<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - {{ config('app.name') }}</title>
    @include('notifications._styles')
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6f2;
            color: #20352a;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.55;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
            position: relative;
            z-index: 100;
            display: flex;
            min-height: 78px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 32px;
            border-bottom: 1px solid #e2e9e2;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 4px 18px rgba(27, 52, 35, 0.04);
        }

        .owner-topbar-heading span,
        .owner-kicker {
            color: #6b7c70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .owner-topbar-heading h1 {
            margin: 3px 0 0;
            color: #163d2b;
            font-size: 20px;
            line-height: 1.25;
        }

        .admin-info {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            color: #5d6d63;
            font-size: 13px;
        }

        .dashboard-profile {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .dashboard-profile > span:last-child {
            display: grid;
            gap: 1px;
        }

        .dashboard-profile small {
            color: #758279;
            font-size: 10px;
        }

        .dashboard-profile strong {
            color: #203d2d;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .dashboard-profile-mark {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border: 1px solid #d5e5d7;
            border-radius: 50%;
            background: #edf5ed;
            color: #1b6041;
            font-weight: 800;
        }

        .admin-info form {
            margin: 0;
        }

        .logout {
            min-height: 38px;
            padding: 8px 13px;
            border: 1px solid #efd0cc;
            border-radius: 10px;
            background: #fff4f2;
            color: #a33a32;
            font: inherit;
            font-size: 12px;
            font-weight: 750;
            cursor: pointer;
        }

        .owner-dashboard {
            width: min(100%, 1600px);
            margin: 0 auto;
            padding: 30px clamp(18px, 3vw, 42px) 48px;
        }

        .owner-dashboard-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 22px;
        }

        .owner-dashboard-header h2 {
            margin: 5px 0 5px;
            color: #153d2b;
            font-size: clamp(26px, 3vw, 38px);
            letter-spacing: -0.045em;
            line-height: 1.12;
        }

        .owner-dashboard-header p {
            margin: 0;
            color: #68786d;
            font-size: 14px;
        }

        .owner-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .owner-action,
        .owner-link {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: 1px solid #ccdbcd;
            border-radius: 9px;
            background: #ffffff;
            color: #20583b;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease, transform 150ms ease;
        }

        .owner-action:hover,
        .owner-link:hover {
            border-color: #9fbea4;
            background: #f1f7f1;
            transform: translateY(-1px);
        }

        .owner-action-primary {
            border-color: #15583a;
            background: #15583a;
            color: #ffffff;
        }

        .owner-action-primary:hover {
            border-color: #10472e;
            background: #10472e;
            color: #ffffff;
        }

        .owner-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid #e0e8df;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(27, 55, 39, 0.045);
        }

        .owner-metric {
            min-width: 0;
            padding: 20px 22px 18px;
            border-right: 1px solid #e8eee7;
        }

        .owner-metric:last-child {
            border-right: 0;
        }

        .owner-metric-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6e7c72;
            font-size: 12px;
            font-weight: 650;
        }

        .owner-metric-icon {
            display: grid;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            place-items: center;
            border: 1px solid #e0ebe0;
            border-radius: 8px;
            background: #f2f7f1;
            color: #276344;
            font-size: 14px;
            font-weight: 800;
        }

        .owner-metric strong {
            display: block;
            margin-top: 12px;
            color: #173c2b;
            font-size: clamp(21px, 2.2vw, 29px);
            letter-spacing: -0.045em;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .owner-metric small {
            display: block;
            margin-top: 5px;
            color: #879188;
            font-size: 11px;
        }

        .owner-analysis {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(280px, 0.85fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .owner-card {
            min-width: 0;
            border: 1px solid #e0e8df;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 7px 22px rgba(27, 55, 39, 0.04);
        }

        .owner-card-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 22px 15px;
        }

        .owner-card-heading h3 {
            margin: 4px 0 0;
            color: #1a3e2d;
            font-size: 18px;
            letter-spacing: -0.025em;
        }

        .owner-card-heading p {
            margin: 5px 0 0;
            color: #77847a;
            font-size: 12px;
        }

        .owner-period {
            flex: 0 0 auto;
            padding: 6px 9px;
            border: 1px solid #e2e9e1;
            border-radius: 7px;
            background: #f7f9f6;
            color: #68776c;
            font-size: 10px;
            font-weight: 700;
        }

        .owner-sales-list {
            display: grid;
            gap: 14px;
            padding: 5px 22px 22px;
        }

        .owner-sale-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 5px 14px;
            align-items: center;
        }

        .owner-sale-product {
            min-width: 0;
            color: #415449;
            font-size: 12px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .owner-sale-amount {
            color: #1d5d3d;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .owner-sale-time {
            grid-column: 1;
            color: #8a958c;
            font-size: 10px;
        }

        .owner-sale-track {
            grid-column: 1 / -1;
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: #edf2ec;
        }

        .owner-sale-track i {
            display: block;
            height: 100%;
            min-width: 3px;
            border-radius: inherit;
            background: #55916a;
        }

        .owner-status-total {
            padding: 6px 9px;
            border-radius: 7px;
            background: #edf5ed;
            color: #276344;
            font-size: 11px;
            font-weight: 800;
        }

        .owner-status-list {
            display: grid;
            gap: 15px;
            padding: 5px 22px 20px;
        }

        .owner-status-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px 10px;
            color: #59695e;
            font-size: 12px;
        }

        .owner-status-row strong {
            color: #213e2e;
            font-size: 12px;
        }

        .owner-status-track {
            grid-column: 1 / -1;
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: #edf2ec;
        }

        .owner-status-track i {
            display: block;
            height: 100%;
            min-width: 0;
            border-radius: inherit;
            background: #7aa284;
        }

        .owner-card-footer {
            padding: 13px 22px;
            border-top: 1px solid #edf1ec;
        }

        .owner-operational-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.85fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .owner-order-list,
        .owner-inventory-list {
            display: grid;
            padding: 0 22px 8px;
        }

        .owner-order-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 7px 12px;
            padding: 13px 0;
            border-top: 1px solid #edf1ec;
        }

        .owner-order-code {
            color: #27563a;
            font-size: 12px;
            font-weight: 800;
        }

        .owner-order-customer,
        .owner-order-date {
            color: #7a867d;
            font-size: 11px;
        }

        .owner-order-total {
            grid-column: 2;
            grid-row: 1 / span 2;
            color: #243f2f;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        .owner-order-status {
            display: inline-flex;
            width: fit-content;
            padding: 4px 8px;
            border: 1px solid #e7dfc3;
            border-radius: 999px;
            background: #faf6e9;
            color: #76611d;
            font-size: 10px;
            font-weight: 750;
        }

        .owner-order-status-paid {
            border-color: #d3e6d5;
            background: #eff7ee;
            color: #276344;
        }

        .owner-order-status-cancelled {
            border-color: #efd5d2;
            background: #fff4f2;
            color: #a33a32;
        }

        .owner-inventory-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 4px 12px;
            padding: 13px 0;
            border-top: 1px solid #edf1ec;
        }

        .owner-inventory-name {
            color: #394d3f;
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .owner-inventory-detail {
            color: #89938b;
            font-size: 10px;
        }

        .owner-stock-count {
            grid-column: 2;
            grid-row: 1 / span 2;
            color: #1f5a3b;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .owner-stock-empty {
            color: #a33a32;
        }

        .owner-empty {
            margin: 0;
            padding: 16px 0;
            color: #79867c;
            font-size: 12px;
        }

        .owner-shortcuts {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 9px;
            padding: 0 22px 22px;
        }

        .owner-shortcuts a {
            display: flex;
            min-height: 52px;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid #e2e9e1;
            border-radius: 9px;
            background: #f8faf7;
            color: #365845;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease;
        }

        .owner-shortcuts a:hover {
            border-color: #bad1bd;
            background: #f0f6ef;
        }

        @media (max-width: 1100px) {
            .owner-shortcuts {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .admin-layout {
                display: block;
            }

            .admin-topbar {
                padding: 14px 18px;
            }

            .owner-analysis,
            .owner-operational-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 650px) {
            .admin-topbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .admin-info {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .owner-dashboard {
                padding: 23px 15px 34px;
            }

            .owner-dashboard-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .owner-actions {
                width: 100%;
            }

            .owner-actions > * {
                flex: 1 1 auto;
            }

            .owner-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .owner-metric {
                padding: 15px;
                border-right: 1px solid #e8eee7;
                border-bottom: 1px solid #e8eee7;
            }

            .owner-metric:nth-child(2n) {
                border-right: 0;
            }

            .owner-metric:nth-last-child(-n + 2) {
                border-bottom: 0;
            }

            .owner-metric-label {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }

            .owner-metric strong {
                font-size: 21px;
            }

            .owner-card-heading {
                padding: 17px 16px 13px;
            }

            .owner-sales-list,
            .owner-status-list {
                padding-right: 16px;
                padding-left: 16px;
            }

            .owner-card-footer {
                padding-right: 16px;
                padding-left: 16px;
            }

            .owner-order-list,
            .owner-inventory-list {
                padding-right: 16px;
                padding-left: 16px;
            }

            .owner-shortcuts {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                padding-right: 16px;
                padding-left: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <div class="admin-layout">
        @include('admin._sidebar')

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="owner-topbar-heading">
                    <span>Workspace / Owner</span>
                    <h1>Business overview</h1>
                </div>

                <div class="admin-info">
                    <span class="dashboard-profile">
                        <span class="dashboard-profile-mark" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span><small>Owner</small><strong>{{ auth()->user()->name }}</strong></span>
                    </span>
                    @include('notifications._menu')
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="owner-dashboard">
                <section class="owner-dashboard-header">
                    <div>
                        <span class="owner-kicker">Business intelligence · {{ now()->translatedFormat('l, d F Y') }}</span>
                        <h2>Ringkasan bisnis</h2>
                        <p>Pantau performa penjualan, pesanan pelanggan, dan ketersediaan produk.</p>
                    </div>
                    <div class="owner-actions">
                        <a class="owner-action" href="{{ route('laporan-penjualan.index') }}">Lihat laporan <span aria-hidden="true">↗</span></a>
                        <a class="owner-action owner-action-primary" href="{{ route('produk.create') }}"><span aria-hidden="true">＋</span> Tambah produk</a>
                    </div>
                </section>

                <section class="owner-metrics" aria-label="Metrik bisnis">
                    <article class="owner-metric">
                        <span class="owner-metric-label"><span class="owner-metric-icon" aria-hidden="true">Rp</span> Nilai penjualan terbayar</span>
                        <strong>Rp {{ number_format((float) $totalOmzet, 0, ',', '.') }}</strong>
                        <small>Transaksi kasir dan pesanan berstatus dibayar</small>
                    </article>
                    <article class="owner-metric">
                        <span class="owner-metric-label"><span class="owner-metric-icon" aria-hidden="true">↗</span> Total transaksi</span>
                        <strong>{{ number_format($totalTransaksi, 0, ',', '.') }}</strong>
                        <small>Transaksi kasir dan pesanan pelanggan dibayar</small>
                    </article>
                    <article class="owner-metric">
                        <span class="owner-metric-label"><span class="owner-metric-icon" aria-hidden="true">▧</span> Produk terdaftar</span>
                        <strong>{{ number_format($totalProduk, 0, ',', '.') }}</strong>
                        <small>Produk pada katalog</small>
                    </article>
                    <article class="owner-metric">
                        <span class="owner-metric-label"><span class="owner-metric-icon" aria-hidden="true">▤</span> Total stok</span>
                        <strong>{{ number_format($totalStok, 0, ',', '.') }}</strong>
                        <small>Kemasan tercatat di inventaris</small>
                    </article>
                </section>

                @php
                    $recentSaleCeiling = max(1, (float) $transaksiTerbaru->max('total_harga'));
                @endphp
                <section class="owner-analysis" aria-label="Analisis bisnis">
                    <article class="owner-card">
                        <header class="owner-card-heading">
                            <div>
                                <span class="owner-kicker">Penjualan kasir</span>
                                <h3>Nilai transaksi terbaru</h3>
                                <p>Perbandingan nilai dari transaksi kasir terakhir yang tercatat.</p>
                            </div>
                            <span class="owner-period">MAKS. 5 TRANSAKSI</span>
                        </header>
                        <div class="owner-sales-list">
                            @forelse ($transaksiTerbaru as $transaksi)
                                <div class="owner-sale-row">
                                    <span class="owner-sale-product">{{ $transaksi->produk?->nama_produk ?? 'Produk tidak tersedia' }}</span>
                                    <strong class="owner-sale-amount">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</strong>
                                    <time class="owner-sale-time">{{ $transaksi->tanggal_transaksi?->format('d M Y, H:i') ?? 'Waktu tidak tersedia' }}</time>
                                    <span class="owner-sale-track" aria-hidden="true"><i style="width: {{ min(100, max(3, ((float) $transaksi->total_harga / $recentSaleCeiling) * 100)) }}%"></i></span>
                                </div>
                            @empty
                                <p class="owner-empty">Belum ada transaksi kasir untuk ditampilkan.</p>
                            @endforelse
                        </div>
                        <footer class="owner-card-footer">
                            <a class="owner-link" href="{{ route('transaksi.index') }}">Buka transaksi penjualan <span aria-hidden="true">→</span></a>
                        </footer>
                    </article>

                    <article class="owner-card">
                        <header class="owner-card-heading">
                            <div>
                                <span class="owner-kicker">Pesanan pelanggan</span>
                                <h3>Status pesanan</h3>
                                <p>Distribusi seluruh pesanan yang tercatat.</p>
                            </div>
                            <span class="owner-status-total">{{ number_format($totalPesananPelanggan, 0, ',', '.') }} total</span>
                        </header>
                        <div class="owner-status-list">
                            @forelse ($pesananStatusCounts as $status => $jumlah)
                                <div class="owner-status-row">
                                    <span>{{ ucwords(str_replace('_', ' ', $status)) }}</span>
                                    <strong>{{ number_format($jumlah, 0, ',', '.') }}</strong>
                                    <span class="owner-status-track" aria-hidden="true"><i style="width: {{ $totalPesananPelanggan > 0 ? min(100, ($jumlah / $totalPesananPelanggan) * 100) : 0 }}%"></i></span>
                                </div>
                            @empty
                                <p class="owner-empty">Belum ada pesanan pelanggan.</p>
                            @endforelse
                        </div>
                        <footer class="owner-card-footer">
                            <a class="owner-link" href="{{ route('owner.pesanan.index') }}">Kelola pesanan <span aria-hidden="true">→</span></a>
                        </footer>
                    </article>
                </section>

                <section class="owner-operational-grid" aria-label="Aktivitas operasional">
                    <article class="owner-card">
                        <header class="owner-card-heading">
                            <div>
                                <span class="owner-kicker">Aktivitas bisnis</span>
                                <h3>Pesanan terbaru</h3>
                                <p>Pesanan pelanggan terbaru beserta status dan nilai transaksi.</p>
                            </div>
                        </header>
                        <div class="owner-order-list">
                            @forelse ($pesananTerbaru as $pesanan)
                                <div class="owner-order-row">
                                    <div>
                                        <a class="owner-order-code" href="{{ route('owner.pesanan.show', $pesanan) }}">{{ $pesanan->kode_pesanan }}</a>
                                        <div class="owner-order-customer">{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</div>
                                    </div>
                                    <strong class="owner-order-total">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</strong>
                                    <time class="owner-order-date">{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }}</time>
                                    <span class="owner-order-status {{ $pesanan->status === 'dibayar' ? 'owner-order-status-paid' : ($pesanan->status === 'dibatalkan' ? 'owner-order-status-cancelled' : '') }}">{{ ucwords(str_replace('_', ' ', $pesanan->status)) }}</span>
                                </div>
                            @empty
                                <p class="owner-empty">Belum ada pesanan pelanggan.</p>
                            @endforelse
                        </div>
                        <footer class="owner-card-footer">
                            <a class="owner-link" href="{{ route('owner.pesanan.index') }}">Lihat semua pesanan <span aria-hidden="true">→</span></a>
                        </footer>
                    </article>

                    <article class="owner-card">
                        <header class="owner-card-heading">
                            <div>
                                <span class="owner-kicker">Inventaris</span>
                                <h3>Produk terbaru</h3>
                                <p>Stok saat ini untuk lima produk terakhir ditambahkan.</p>
                            </div>
                        </header>
                        <div class="owner-inventory-list">
                            @forelse ($produkTerbaru as $produk)
                                <div class="owner-inventory-row">
                                    <span class="owner-inventory-name">{{ $produk->nama_produk }}</span>
                                    <strong class="owner-stock-count {{ $produk->stok <= 0 ? 'owner-stock-empty' : '' }}">{{ number_format($produk->stok, 0, ',', '.') }} kemasan</strong>
                                    <span class="owner-inventory-detail">{{ $produk->stok <= 0 ? 'Stok kosong' : $produk->jenis_beras }}</span>
                                </div>
                            @empty
                                <p class="owner-empty">Belum ada produk yang tercatat.</p>
                            @endforelse
                        </div>
                        <footer class="owner-card-footer">
                            <a class="owner-link" href="{{ route('produk.index') }}">Buka katalog produk <span aria-hidden="true">→</span></a>
                        </footer>
                    </article>
                </section>

                <section class="owner-card">
                    <header class="owner-card-heading">
                        <div>
                            <span class="owner-kicker">Navigasi manajemen</span>
                            <h3>Akses cepat</h3>
                        </div>
                    </header>
                    <nav class="owner-shortcuts" aria-label="Akses cepat Owner">
                        <a href="{{ route('produk.create') }}">Tambah produk <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('karyawan.create') }}">Tambah karyawan <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('stok-masuk.create') }}">Catat stok masuk <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('transaksi.create') }}">Catat penjualan <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('pergerakan-stok.index') }}">Riwayat stok <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.index') }}">Kelola karyawan <span aria-hidden="true">→</span></a>
                        <a href="{{ route('stok-masuk.index') }}">Stok masuk <span aria-hidden="true">→</span></a>
                        <a href="{{ route('laporan-penjualan.index') }}">Laporan penjualan <span aria-hidden="true">→</span></a>
                        <a href="{{ route('rekomendasi.index') }}">Sistem rekomendasi <span aria-hidden="true">→</span></a>
                        <a href="{{ route('beranda') }}">Lihat beranda <span aria-hidden="true">↗</span></a>
                    </nav>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
