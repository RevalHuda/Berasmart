<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f7f9f4 0%, #f1f4ed 100%);
            color: #26352d;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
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
            display: flex;
            min-height: 82px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 28px;
            border-bottom: 1px solid #e3ebdf;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(27, 52, 35, 0.04);
        }

        .admin-topbar h1 {
            margin: 0;
            color: #1d3b2d;
            font-size: clamp(22px, 1.7vw, 28px);
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .admin-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            color: #5d6d63;
            font-size: 13px;
        }

        .admin-info strong {
            color: #203d2d;
            overflow-wrap: anywhere;
        }

        .admin-info form {
            margin: 0;
        }

        .logout {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border: 1px solid rgba(179, 62, 58, 0.18);
            border-radius: 10px;
            background: linear-gradient(135deg, #fff3f2, #ffe4e1);
            color: #b42318;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .logout:hover {
            background: #ffe8e4;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(180, 35, 24, 0.08);
        }

        .container {
            width: min(100%, 1440px);
            margin: 0 auto;
            padding: 36px 32px 48px;
        }

        .page-heading {
            margin-bottom: 24px;
            padding: 23px 26px;
            border: 1px solid rgba(144, 187, 158, 0.35);
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(224, 238, 228, 0.92), rgba(250, 249, 239, 0.94));
            box-shadow: 0 12px 26px rgba(27, 51, 35, 0.045);
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 7px;
            color: #267447;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .page-heading h2 {
            margin: 0 0 5px;
            color: #174e35;
            font-size: clamp(25px, 2.1vw, 32px);
            letter-spacing: -0.03em;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .page-heading p {
            max-width: 800px;
            margin: 0;
            color: #53685f;
            font-size: 15px;
        }

        .panel,
        .summary-card {
            min-width: 0;
            border: 1px solid rgba(217, 227, 220, 0.9);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.045);
        }

        .panel {
            margin-bottom: 20px;
            padding: 22px;
        }

        .panel-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .panel-heading h3 {
            margin: 0;
            color: #1f4634;
            font-size: 19px;
            letter-spacing: -0.02em;
            line-height: 1.35;
        }

        .panel-description {
            margin: 4px 0 0;
            color: #68746b;
            font-size: 13px;
        }

        .filter {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto auto;
            align-items: end;
            gap: 14px;
            padding: 17px;
            border: 1px solid #edf0e8;
            border-radius: 12px;
            background: linear-gradient(135deg, #fbfcf8 0%, #f5f7f0 100%);
        }

        .filter-group {
            min-width: 0;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #34483a;
            font-size: 14px;
            font-weight: 700;
        }

        input[type="date"] {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 9px 11px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
            background: #ffffff;
            color: #26352d;
            font: inherit;
            font-size: 14px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        input[type="date"]:focus-visible {
            border-color: #267447;
            outline: 3px solid #2674472e;
            outline-offset: 1px;
        }

        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .primary {
            background: #267447;
            color: #ffffff;
            box-shadow: 0 5px 12px rgba(38, 116, 71, 0.16);
        }

        .primary:hover {
            background: #1c5d38;
            box-shadow: 0 7px 16px rgba(38, 116, 71, 0.18);
            transform: translateY(-1px);
        }

        .secondary {
            border-color: #d9e1d9;
            background: #f2f5f1;
            color: #35443a;
        }

        .secondary:hover {
            border-color: #c4d9c7;
            background: #e8f2e8;
        }

        .button:focus-visible,
        .logout:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }

        .error {
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #e7b8b5;
            border-radius: 9px;
            background: #fff1f0;
            color: #912018;
        }

        .error p {
            margin: 0;
        }

        .error p + p {
            margin-top: 4px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card {
            display: flex;
            min-height: 120px;
            align-items: center;
            gap: 14px;
            padding: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #fbfcf8 100%);
        }

        .summary-card::before {
            width: 4px;
            align-self: stretch;
            margin: -20px 2px -20px -20px;
            background: linear-gradient(180deg, #5ba56f 0%, #c7dcb9 100%);
            content: "";
        }

        .summary-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            place-items: center;
            border-radius: 11px;
            background: linear-gradient(135deg, #edf7ee, #e2efe3);
            font-size: 22px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .summary-card p {
            margin: 0 0 4px;
            color: #68746b;
            font-size: 13px;
        }

        .summary-card strong {
            color: #185b3b;
            font-size: clamp(21px, 2.2vw, 27px);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.03em;
            overflow-wrap: anywhere;
        }

        .chart-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e7ede3;
            border-radius: 12px;
            background: linear-gradient(180deg, #fcfdf9 0%, #f7faf4 100%);
            scrollbar-color: #b7c8b7 #f2f4ee;
        }

        .chart-wrap svg {
            display: block;
            width: 100%;
            min-width: 520px;
            height: auto;
        }

        .chart-wrap:focus-visible,
        .table-wrap:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }

        .chart-wrap svg line {
            stroke: #e5eadf;
        }

        .chart-wrap svg polyline {
            stroke: #267447;
            stroke-width: 3.5;
            filter: drop-shadow(0 3px 3px rgba(38, 116, 71, 0.14));
        }

        .chart-wrap svg circle {
            fill: #ffffff;
            stroke: #267447;
            stroke-width: 2.5;
            transition: r 0.18s ease;
        }

        .chart-wrap svg text {
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .table-wrap {
            width: 100%;
            min-width: 0;
            overflow-x: auto;
            border: 1px solid #e5ebe2;
            border-radius: 11px;
            background: #ffffff;
            scrollbar-color: #b7c8b7 #f2f4ee;
        }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 15px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f3f6ed;
            color: #3d5445;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fafbf6;
        }

        .amount {
            color: #1d6540;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            padding: 26px 20px;
            border: 1px dashed #d8dfd1;
            border-radius: 12px;
            background: #fbfcf8;
            color: #68746b;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 52px;
            height: 52px;
            place-items: center;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #f1f4e8;
            font-size: 24px;
        }

        .empty h4 {
            margin: 0 0 4px;
            color: #244b34;
            font-size: 16px;
        }

        .empty p {
            margin: 0;
        }

        .chart-note {
            margin: 12px 0 0;
            color: #68746b;
            font-size: 13px;
        }

        footer {
            padding: 20px 16px 25px;
            color: #68746b;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter .button {
                width: 100%;
            }
        }

        @media (max-width: 700px) {
            .admin-layout {
                display: block;
            }

            .admin-sidebar {
                width: 100%;
                padding: 18px 16px;
            }

            .admin-sidebar .brand {
                padding-bottom: 18px;
            }

            .admin-sidebar nav {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .admin-topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px;
            }

            .admin-info {
                justify-content: flex-start;
            }

            .container {
                padding: 22px 16px 36px;
            }

            .page-heading {
                padding: 20px;
            }

            .panel {
                padding: 17px;
            }

            .filter {
                padding: 14px;
            }
        }

        @media (max-width: 480px) {
            .summary,
            .filter {
                grid-template-columns: minmax(0, 1fr);
            }

            .summary {
                gap: 12px;
            }

            .summary-card {
                min-height: 94px;
                padding: 16px;
            }

            .summary-card::before {
                margin: -16px 2px -16px -16px;
            }

            .summary-card strong {
                font-size: 22px;
            }

            .filter .button {
                width: 100%;
            }

            .panel-heading {
                flex-direction: column;
            }

            footer {
                padding: 18px 16px 22px;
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
                <h1>Laporan Penjualan</h1>

                <div class="admin-info">
                    <span>Login sebagai</span>
                    <strong>{{ auth()->user()->name }}</strong>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="container">
                <div class="page-heading">
                    <span class="eyebrow">Analisis dan performa</span>
                    <h2>Ringkasan Laporan Penjualan</h2>
                    <p>
                        Tinjau omzet, jumlah transaksi, dan produk terlaris berdasarkan transaksi
                        kasir serta pesanan pelanggan yang telah dibayar pada periode yang dipilih.
                    </p>
                </div>

                <section class="panel" aria-labelledby="filter-heading">
                    <div class="panel-heading">
                        <h3 id="filter-heading">Filter Periode Laporan</h3>
                        <p class="panel-description">Pilih rentang tanggal untuk menampilkan data penjualan.</p>
                    </div>

                    @if ($errors->any())
                        <div class="error" role="alert">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('laporan-penjualan.index') }}" method="GET" class="filter">
                        <div class="filter-group">
                            <label for="tanggal_awal">Tanggal Awal</label>
                            <input
                                type="date"
                                id="tanggal_awal"
                                name="tanggal_awal"
                                value="{{ $tanggalAwal }}"
                                required
                            >
                        </div>

                        <div class="filter-group">
                            <label for="tanggal_akhir">Tanggal Akhir</label>
                            <input
                                type="date"
                                id="tanggal_akhir"
                                name="tanggal_akhir"
                                value="{{ $tanggalAkhir }}"
                                min="{{ $tanggalAwal }}"
                                required
                            >
                        </div>

                        <button type="submit" class="button primary">Tampilkan Laporan</button>
                        <a href="{{ route('laporan-penjualan.index') }}" class="button secondary">Hari Ini</a>
                    </form>
                </section>

                <section class="summary" aria-label="Ringkasan penjualan">
                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">💰</span>
                        <div>
                            <p>Total Omzet</p>
                            <strong>Rp {{ number_format((float) $totalOmzet, 0, ',', '.') }}</strong>
                        </div>
                    </article>

                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">🧾</span>
                        <div>
                            <p>Jumlah Transaksi</p>
                            <strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
                        </div>
                    </article>

                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">📦</span>
                        <div>
                            <p>Kemasan Terjual</p>
                            <strong>{{ number_format($totalKemasan, 0, ',', '.') }}</strong>
                        </div>
                    </article>
                </section>

                <section class="panel" aria-labelledby="chart-heading">
                    <div class="panel-heading">
                        <h3 id="chart-heading">Grafik Omzet Harian</h3>
                        <p class="panel-description">
                            Periode {{ \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y') }}
                            sampai {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') }}.
                            Grafik menampilkan tanggal yang memiliki transaksi.
                        </p>
                    </div>

                    @if ($penjualanHarian->isEmpty())
                        <div class="empty">
                            <div class="empty-icon" aria-hidden="true">📈</div>
                            <h4>Belum Ada Penjualan pada Periode Ini</h4>
                            <p>Grafik akan ditampilkan setelah terdapat transaksi pada rentang tanggal terpilih.</p>
                        </div>
                    @else
                        <div class="chart-wrap" role="region" aria-label="Grafik omzet harian" tabindex="0">
                            <svg
                                viewBox="0 0 720 300"
                                role="img"
                                aria-label="Grafik omzet penjualan harian"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                @foreach ([0, 1, 2, 3, 4] as $grid)
                                    <line
                                        x1="60"
                                        y1="{{ 20 + $grid * 47.5 }}"
                                        x2="690"
                                        y2="{{ 20 + $grid * 47.5 }}"
                                        stroke="#e5e9e2"
                                        stroke-width="1"
                                    />

                                    <text
                                        x="52"
                                        y="{{ 24 + $grid * 47.5 }}"
                                        font-size="10"
                                        fill="#68746b"
                                        text-anchor="end"
                                    >
                                        {{ number_format($omzetMaksimum * (4 - $grid) / 4, 0, ',', '.') }}
                                    </text>
                                @endforeach

                                @if (count($titikGrafik) > 1)
                                    <polyline
                                        points="{{ $garisGrafik }}"
                                        fill="none"
                                        stroke="#267447"
                                        stroke-width="3"
                                        stroke-linejoin="round"
                                        stroke-linecap="round"
                                    />
                                @endif

                                @foreach ($titikGrafik as $titik)
                                    <circle
                                        cx="{{ $titik['x'] }}"
                                        cy="{{ $titik['y'] }}"
                                        r="4"
                                        fill="#267447"
                                    />

                                    <text
                                        x="{{ $titik['x'] }}"
                                        y="235"
                                        font-size="10"
                                        fill="#68746b"
                                        text-anchor="middle"
                                    >
                                        {{ $titik['label'] }}
                                    </text>

                                    <text
                                        x="{{ $titik['x'] }}"
                                        y="{{ max(12, $titik['y'] - 10) }}"
                                        font-size="10"
                                        fill="#24352b"
                                        text-anchor="middle"
                                    >
                                        {{ number_format($titik['omzet'] / 1000, 0, ',', '.') }} rb
                                    </text>
                                @endforeach

                                <text
                                    x="375"
                                    y="275"
                                    font-size="12"
                                    fill="#68746b"
                                    text-anchor="middle"
                                >
                                    Tanggal transaksi
                                </text>
                            </svg>
                        </div>

                        <p class="chart-note">
                            Label “rb” pada titik grafik menunjukkan nilai omzet dalam ribuan rupiah.
                            Nilai omzet lengkap dapat dilihat pada tabel di bawah.
                        </p>
                    @endif
                </section>

                <section class="panel" aria-labelledby="best-selling-heading">
                    <div class="panel-heading">
                        <h3 id="best-selling-heading">Produk Terlaris</h3>
                        <p class="panel-description">
                            Diurutkan berdasarkan jumlah kemasan yang terjual selama periode laporan.
                        </p>
                    </div>

                    @if ($produkTerlaris->isEmpty())
                        <div class="empty">
                            <div class="empty-icon" aria-hidden="true">🌾</div>
                            <h4>Belum Ada Produk Terjual</h4>
                            <p>Data produk terlaris akan muncul setelah penjualan tercatat pada periode ini.</p>
                        </div>
                    @else
                        <div class="table-wrap" role="region" aria-label="Daftar produk terlaris" tabindex="0">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Peringkat</th>
                                        <th scope="col">Nama Produk</th>
                                        <th scope="col">Kemasan Terjual</th>
                                        <th scope="col">Omzet Produk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($produkTerlaris as $produk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $produk->nama_produk }}</td>
                                            <td>{{ number_format($produk->total_terjual, 0, ',', '.') }} kemasan</td>
                                            <td class="amount">Rp {{ number_format((float) $produk->total_omzet, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="panel" aria-labelledby="daily-sales-heading">
                    <div class="panel-heading">
                        <h3 id="daily-sales-heading">Rincian Omzet Harian</h3>
                        <p class="panel-description">Rangkuman kemasan terjual dan omzet pada setiap tanggal dengan transaksi.</p>
                    </div>

                    @if ($penjualanHarian->isEmpty())
                        <div class="empty">
                            <h4>Tidak Ada Rincian Penjualan</h4>
                            <p>Tidak ada data penjualan untuk ditampilkan pada periode ini.</p>
                        </div>
                    @else
                        <div class="table-wrap" role="region" aria-label="Rincian omzet harian" tabindex="0">
                            <table>
                                <thead>
                                    <tr>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Kemasan Terjual</th>
                                        <th scope="col">Omzet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($penjualanHarian as $harian)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($harian->tanggal)->format('d-m-Y') }}</td>
                                            <td>{{ number_format($harian->jumlah_kemasan, 0, ',', '.') }} kemasan</td>
                                            <td class="amount">Rp {{ number_format((float) $harian->omzet, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>

    <footer>
        {{ config('app.name') }} — Sistem Informasi Penjualan Grosir Beras Berbasis Web
    </footer>
</body>
</html>
