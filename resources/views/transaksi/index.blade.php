<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Penjualan | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f8f2;
            color: #26352d;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 245px;
            flex: 0 0 245px;
            padding: 25px 16px;
            background: #185b3b;
            color: #ffffff;
        }

        .admin-sidebar .brand {
            padding: 0 12px 28px;
            font-size: 25px;
            font-weight: 700;
        }

        .admin-sidebar small {
            display: block;
            margin: 0 12px 12px;
            color: #c5e3d1;
            font-size: 11px;
            text-transform: uppercase;
        }

        .admin-sidebar nav {
            display: grid;
            gap: 5px;
        }

        .admin-sidebar nav a {
            min-width: 0;
            padding: 11px 12px;
            border-radius: 8px;
            color: #edf8f0;
            font-size: 14px;
            line-height: 1.4;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .admin-sidebar nav a:hover,
        .admin-sidebar nav a.active {
            background: #28774e;
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 17px 28px;
            border-bottom: 1px solid #e5ebe6;
            background: #ffffff;
        }

        .admin-topbar h1 {
            margin: 0;
            color: #24352b;
            font-size: 22px;
            line-height: 1.3;
        }

        .admin-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            color: #526157;
            font-size: 13px;
        }

        .admin-info strong {
            color: #34483a;
            overflow-wrap: anywhere;
        }

        .admin-info form {
            margin: 0;
        }

        .logout {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border: 1px solid #e7b8b5;
            border-radius: 8px;
            background: #fff1f0;
            color: #b42318;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout:hover {
            background: #fde7e5;
        }

        .container {
            width: min(100%, 1440px);
            margin: 0 auto;
            padding: 36px 32px 52px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }

        .page-heading h2 {
            margin: 0 0 5px;
            color: #1d5135;
            font-size: clamp(26px, 3vw, 32px);
            font-weight: 750;
            letter-spacing: -0.035em;
            line-height: 1.25;
        }

        .page-heading p {
            margin: 0;
            color: #68746b;
            font-size: 15px;
        }

        .button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 5px 12px rgba(38, 116, 71, 0.16);
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .button:hover {
            background: #1c5d38;
            box-shadow: 0 7px 16px rgba(38, 116, 71, 0.2);
            transform: translateY(-1px);
        }

        .button:focus-visible,
        .logout:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }

        .success,
        .error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 9px;
        }

        .success {
            border: 1px solid #c4d9c7;
            background: #e1efe0;
            color: #267447;
        }

        .error {
            border: 1px solid #e7b8b5;
            background: #fff1f0;
            color: #912018;
        }

        .error ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .summary-card,
        .panel {
            min-width: 0;
            border: 1px solid #e6e8dd;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }

        .summary-card {
            display: flex;
            min-height: 124px;
            align-items: center;
            gap: 14px;
            padding: 20px;
            border-left: 4px solid #78a987;
        }

        .summary-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            place-items: center;
            border-radius: 11px;
            background: #f1f3e7;
            font-size: 22px;
        }

        .summary-label {
            margin: 0 0 4px;
            color: #68746b;
            font-size: 13px;
        }

        .summary-value {
            color: #1d6540;
            font-size: clamp(21px, 2.4vw, 27px);
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .panel {
            margin-bottom: 20px;
            padding: 21px;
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
            color: #244b34;
            font-size: 19px;
            letter-spacing: -0.015em;
            line-height: 1.35;
        }

        .panel-description {
            margin: 4px 0 0;
            color: #68746b;
            font-size: 13px;
        }

        .record-count {
            flex: 0 0 auto;
            padding: 4px 9px;
            border-radius: 999px;
            background: #f1f3e7;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
        }

        .table-wrap {
            width: 100%;
            min-width: 0;
            overflow-x: auto;
            border: 1px solid #e8ebe4;
            border-radius: 10px;
            background: #ffffff;
            scrollbar-color: #b7c8b7 #f2f4ee;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table {
            min-width: 900px;
        }

        .sales-table {
            min-width: 1120px;
        }

        th,
        td {
            padding: 13px 14px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f2f7f2;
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

        td strong,
        .transaction-code {
            color: #244b34;
            overflow-wrap: anywhere;
        }

        .amount {
            color: #1d6540;
            font-weight: 700;
            white-space: nowrap;
        }

        .muted {
            color: #68746b;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid #f0dca4;
            border-radius: 999px;
            background: #fff4d6;
            color: #805b00;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-cancelled {
            border-color: #e8b9b5;
            background: #fff1f0;
            color: #8b2924;
        }

        .status-paid {
            border-color: #c4d9c7;
            background: #e1efe0;
            color: #267447;
        }

        .payment-method {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid #c4d9c7;
            border-radius: 999px;
            background: #f0f4e9;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            padding: 34px 20px;
            border: 1px dashed #d8dfd1;
            border-radius: 10px;
            background: #fbfcf8;
            color: #68746b;
            text-align: center;
        }

        .empty h4 {
            margin: 0 0 5px;
            color: #244b34;
            font-size: 17px;
        }

        .empty p {
            margin: 0;
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
                padding: 24px 16px 40px;
            }

            .page-heading {
                align-items: stretch;
                flex-direction: column;
            }

            .page-heading .button {
                width: 100%;
            }

            .summary-card {
                min-height: 106px;
                padding: 16px;
            }

            .panel {
                padding: 16px;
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

        @media (max-width: 480px) {
            .summary {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            .summary-card {
                min-height: 92px;
            }

            .panel-heading {
                flex-direction: column;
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
                <h1>Transaksi Penjualan</h1>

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
                    <div>
                        <h2>Riwayat Transaksi Penjualan</h2>
                        <p>Pantau pesanan pelanggan dan transaksi kasir, termasuk rincian produk, pembayaran, dan status pesanan.</p>
                    </div>
                    <a class="button" href="{{ route('transaksi.create') }}">+ Transaksi Baru</a>
                </div>

                @if (session('success'))
                    <div class="success" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="error" role="alert">
                        <strong>Periksa kembali informasi berikut:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="summary" aria-label="Ringkasan transaksi penjualan">
                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">🧾</span>
                        <div>
                            <p class="summary-label">Total Transaksi Tercatat</p>
                            <div class="summary-value">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div>
                        </div>
                    </article>

                    <article class="summary-card">
                        <span class="summary-icon" aria-hidden="true">💰</span>
                        <div>
                            <p class="summary-label">Total Penjualan Tercatat</p>
                            <div class="summary-value">Rp {{ number_format((float) $totalOmzet, 0, ',', '.') }}</div>
                        </div>
                    </article>
                </section>

                <section class="panel" aria-labelledby="customer-orders-heading">
                    <div class="panel-heading">
                        <div>
                            <h3 id="customer-orders-heading">Pesanan Pelanggan</h3>
                            <p class="panel-description">
                                Pesanan checkout pelanggan, termasuk yang sudah dibayar, menunggu pembayaran, atau dibatalkan.
                            </p>
                        </div>
                        @if ($pesanansPelanggan->isNotEmpty())
                            <span class="record-count">{{ $pesanansPelanggan->count() }} pesanan</span>
                        @endif
                    </div>

                    @if ($pesanansPelanggan->isEmpty())
                        <div class="empty">
                            <h4>Belum Ada Pesanan Checkout</h4>
                            <p>Pesanan checkout pelanggan akan muncul di sini.</p>
                        </div>
                    @else
                        <div class="table-wrap" role="region" aria-label="Pesanan checkout pelanggan" tabindex="0">
                            <table class="orders-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Kode Pesanan</th>
                                        <th scope="col">Pelanggan</th>
                                        <th scope="col">Ringkasan Produk</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Status Pembayaran</th>
                                        <th scope="col">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pesanansPelanggan as $pesanan)
                                        <tr>
                                            <td><strong>{{ $pesanan->kode_pesanan }}</strong></td>
                                            <td>{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</td>
                                            <td>{{ $pesanan->items->map(fn ($item) => $item->nama_produk.' x '.$item->jumlah)->implode(', ') }}</td>
                                            <td class="amount">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="status {{ $pesanan->status === 'dibayar' ? 'status-paid' : ($pesanan->status === 'dibatalkan' ? 'status-cancelled' : '') }}">
                                                    {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                                                </span>
                                            </td>
                                            <td>{{ ($pesanan->paid_at ?? $pesanan->created_at)->format('d-m-Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="panel" aria-labelledby="sales-heading">
                    <div class="panel-heading">
                        <div>
                            <h3 id="sales-heading">Transaksi Kasir Tercatat</h3>
                            <p class="panel-description">
                                Penjualan kasir ditampilkan di sini; pesanan online berstatus dibayar tercatat pada daftar pesanan di atas.
                            </p>
                        </div>
                        @if ($transaksis->isNotEmpty())
                            <span class="record-count">{{ $transaksis->count() }} transaksi</span>
                        @endif
                    </div>

                    @if ($transaksis->isEmpty())
                        <div class="empty">
                            <h4>Belum Ada Transaksi Penjualan</h4>
                            <p>Transaksi kasir yang berhasil disimpan akan muncul di sini.</p>
                        </div>
                    @else
                        <div class="table-wrap" role="region" aria-label="Transaksi kasir tercatat" tabindex="0">
                            <table class="sales-table">
                                <thead>
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Kode Transaksi</th>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Pelanggan</th>
                                        <th scope="col">Produk</th>
                                        <th scope="col">Jumlah</th>
                                        <th scope="col">Harga Satuan</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Pembayaran</th>
                                        <th scope="col">Metode</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transaksis as $transaksi)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="transaction-code"><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                                            <td>{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                                            <td>{{ $transaksi->nama_pelanggan ?: 'Pelanggan umum' }}</td>
                                            <td>{{ $transaksi->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                            <td>{{ $transaksi->jumlah }} kemasan</td>
                                            <td class="amount">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="amount">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="amount">Rp {{ number_format((float) $transaksi->uang_dibayar, 0, ',', '.') }}</span>
                                                <br>
                                                <span class="muted">
                                                    Kembali: Rp {{ number_format((float) $transaksi->kembalian, 0, ',', '.') }}
                                                </span>
                                            </td>
                                            <td><span class="payment-method">{{ $transaksi->metode_pembayaran }}</span></td>
                                            <td>
                                                <a class="button" href="{{ route('transaksi.cetak', $transaksi) }}"
                                                    aria-label="Cetak bukti transaksi {{ $transaksi->kode_transaksi }}">Cetak</a>
                                            </td>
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
</body>
</html>
