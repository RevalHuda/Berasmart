<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f8faf7 0%, #f1f5ee 100%);
            color: #26352d;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
        }

        header {
            padding: 14px 24px;
            border-bottom: 1px solid #e8eee5;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 10px 24px rgba(23, 63, 44, 0.04);
            backdrop-filter: blur(8px);
        }

        .header-inner {
            display: flex;
            width: min(100%, 1320px);
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            margin: 0 auto;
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
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 4px 18px;
        }

        .nav-links a {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            color: #35443a;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .nav-links a[aria-current="page"] {
            color: #267447;
        }

        .nav-links a[aria-current="page"] {
            padding: 0 12px;
            border-radius: 999px;
            background: #edf4e9;
        }

        main {
            width: min(100%, 1320px);
            margin: 0 auto;
            padding: 34px 24px 56px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 18px;
            margin-bottom: 8px;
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

        h1 {
            margin: 0 0 6px;
            color: #1f4634;
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.2;
            letter-spacing: -0.03em;
        }

        .muted {
            color: #68746b;
        }

        .intro {
            margin: 0 0 24px;
            color: #68746b;
        }

        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: #267447;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .button:hover {
            background: #1c5d38;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.14);
            transform: translateY(-1px);
        }

        .button.secondary {
            border-color: #c4d9c7;
            background: #edf4e9;
            color: #267447;
        }

        .button.secondary:hover {
            background: #e1eee0;
            color: #1c5d38;
        }

        .table-wrap {
            overflow: hidden;
            border: 1px solid #e2e9e1;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 17px;
            border-bottom: 1px solid #e9ede8;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #f0f6ed;
            color: #3d5445;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        td {
            font-size: 14px;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fbfcfa;
        }

        .order-code {
            display: block;
            color: #244b34;
            overflow-wrap: anywhere;
        }

        .order-products {
            display: grid;
            gap: 4px;
            min-width: 190px;
            margin: 0;
            padding: 0;
            color: #4f5d53;
            font-size: 13px;
            list-style: none;
        }

        .order-products li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .order-products span:first-child {
            overflow-wrap: anywhere;
        }

        .product-quantity {
            flex: 0 0 auto;
            color: #68746b;
            white-space: nowrap;
        }

        .order-date {
            min-width: 128px;
            color: #59665c;
            white-space: nowrap;
        }

        .amount {
            color: #1d6540;
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 28px;
            padding: 5px 10px;
            border-radius: 999px;
            background: #edf1ed;
            color: #46564a;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
        }

        .status-pending,
        .status-payment-pending {
            background: #fff4d6;
            color: #805b00;
        }

        .status-paid,
        .status-payment-settlement {
            background: #e5f3e7;
            color: #21643b;
        }

        .status-cancelled,
        .status-failed {
            background: #fdebea;
            color: #a3312b;
        }

        .status-review {
            background: #eee9fb;
            color: #5b4788;
        }

        .status-refund {
            background: #e8eef8;
            color: #38577f;
        }

        .status-cell {
            min-width: 145px;
        }

        .status-stack {
            display: grid;
            justify-items: start;
            gap: 6px;
        }

        .status-label {
            color: #758078;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .detail-link {
            white-space: nowrap;
        }

        .empty {
            padding: 50px 24px;
            border: 1px solid #e5e9e2;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.05);
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 66px;
            height: 66px;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #edf4e9;
            color: #267447;
            font-size: 28px;
        }

        .empty h2 {
            margin: 0 0 8px;
            color: #244b34;
            font-size: 22px;
        }

        .empty p {
            margin: 0 0 20px;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
        }

        .pagination-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .pagination a,
        .pagination span {
            padding: 9px 13px;
            border-radius: 9px;
            font-size: 14px;
        }

        .pagination a {
            background: #edf4e9;
            color: #267447;
            font-weight: 700;
            text-decoration: none;
        }

        .pagination a:hover {
            background: #e1eee0;
        }

        .pagination .disabled {
            background: #f0f2ee;
            color: #89938b;
        }

        .button:focus-visible,
        .nav-links a:focus-visible,
        .pagination a:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 8px;
            }

            .nav-links {
                justify-content: center;
            }

            .table-wrap {
                overflow-x: auto;
            }

            table {
                min-width: 900px;
            }
        }

        @media (max-width: 700px) {
            header {
                padding: 14px 16px;
            }

            .nav-links {
                gap: 2px 12px;
            }

            .nav-links a {
                min-height: 32px;
                font-size: 12px;
            }

            main {
                padding: 26px 16px 40px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading .button {
                width: 100%;
            }

            .table-wrap {
                overflow: visible;
                border: 0;
                background: transparent;
                box-shadow: none;
            }

            table,
            tbody,
            tr,
            td {
                display: block;
                width: 100%;
            }

            table {
                min-width: 0;
            }

            thead {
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

            tbody {
                display: grid;
                gap: 12px;
            }

            tbody tr {
                overflow: hidden;
                border: 1px solid #e2e9e1;
                border-radius: 15px;
                background: #ffffff;
                box-shadow: 0 10px 22px rgba(36, 54, 44, 0.05);
            }

            tbody tr:hover {
                background: #ffffff;
            }

            td {
                display: grid;
                grid-template-columns: minmax(100px, 0.75fr) minmax(0, 1.25fr);
                align-items: center;
                gap: 12px;
                padding: 11px 14px;
                border-bottom: 1px solid #e9ede8;
                overflow-wrap: anywhere;
            }

            td::before {
                content: attr(data-label);
                color: #59665c;
                font-size: 12px;
                font-weight: 700;
            }

            tbody tr:last-child td {
                border-bottom: 1px solid #e9ede8;
            }

            tbody tr td:last-child {
                border-bottom: 0;
            }

            .status {
                justify-content: center;
                width: fit-content;
                min-width: 120px;
            }

            .status-stack {
                justify-items: start;
            }

            .order-products {
                min-width: 0;
            }

            .order-products li {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .order-date {
                min-width: 0;
                white-space: normal;
            }

            td[data-label="Detail"] .button {
                width: 100%;
            }

            .pagination {
                align-items: stretch;
            }

            .pagination-links {
                width: 100%;
            }

            .pagination-links a {
                flex: 1;
                text-align: center;
            }

            .pagination .page-count {
                order: -1;
                width: 100%;
                padding-inline: 0;
            }

            .empty {
                padding: 34px 18px;
            }

            .empty .button {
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
        <nav aria-label="Navigasi pelanggan">
            <div class="nav-links">
                <a href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                <a href="{{ route('katalog.index') }}">Katalog Produk</a>
                <a href="{{ route('rekomendasi.index') }}">Rekomendasi Beras</a>
                <a href="{{ route('keranjang.index') }}">Keranjang</a>
                <a href="{{ route('pesanan.index') }}" aria-current="page">Riwayat Pesanan</a>
            </div>
        </nav>
    </div>
</header>
<main>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Aktivitas belanja</span>
            <h1>Riwayat Pesanan</h1>
        </div>
        <a class="button secondary" href="{{ route('pelanggan.dashboard') }}">Kembali ke Dashboard</a>
    </div>
    <p class="intro">Pantau produk, total pembayaran, serta perkembangan status pesanan Anda.</p>

    @if ($pesanans->isEmpty())
        <section class="empty">
            <div class="empty-icon" aria-hidden="true">📦</div>
            <h2>Anda belum memiliki pesanan.</h2>
            <p class="muted">Jelajahi katalog untuk menemukan beras yang Anda butuhkan.</p>
            <a class="button" href="{{ route('katalog.index') }}">Lihat Katalog</a>
        </section>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Kode Pesanan</th>
                        <th scope="col">Tanggal Pemesanan</th>
                        <th scope="col">Produk dan Jumlah</th>
                        <th scope="col">Total Harga</th>
                        <th scope="col">Status Pesanan / Pembayaran</th>
                        <th scope="col">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanans as $pesanan)
                        <tr>
                            <td data-label="Kode pesanan"><strong class="order-code">{{ $pesanan->kode_pesanan }}</strong></td>
                            <td data-label="Tanggal pemesanan"><span class="order-date">{{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}</span></td>
                            <td data-label="Produk dan jumlah">
                                @if ($pesanan->items->isNotEmpty())
                                    <ul class="order-products">
                                        @foreach ($pesanan->items as $item)
                                            <li>
                                                <span>{{ $item->nama_produk }}</span>
                                                <span class="product-quantity">× {{ $item->jumlah }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="muted">Rincian tidak tersedia</span>
                                @endif
                            </td>
                            <td data-label="Total harga"><span class="amount">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</span></td>
                            <td class="status-cell" data-label="Status pesanan / pembayaran">
                                <div class="status-stack">
                                    <span class="status-label">Pesanan</span>
                                    <span class="status {{ $pesanan->status === 'menunggu_pembayaran' ? 'status-pending' : ($pesanan->status === 'dibayar' ? 'status-paid' : ($pesanan->status === 'dibatalkan' ? 'status-cancelled' : '')) }}">
                                        {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                                    </span>
                                    <span class="status-label">Pembayaran</span>
                                    <span class="status
                                        {{ $pesanan->payment_status === 'pending' ? 'status-payment-pending' : '' }}
                                        {{ $pesanan->payment_status === 'settlement' ? 'status-payment-settlement' : '' }}
                                        {{ in_array($pesanan->payment_status, ['deny', 'cancel', 'expire', 'failure'], true) ? 'status-failed' : '' }}
                                        {{ in_array($pesanan->payment_status, ['refund', 'partial_refund'], true) ? 'status-refund' : '' }}
                                        {{ in_array($pesanan->payment_status, ['chargeback', 'partial_chargeback'], true) ? 'status-review' : '' }}">
                                        {{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}
                                    </span>
                                </div>
                            </td>
                            <td data-label="Detail"><a class="button secondary detail-link" href="{{ route('pesanan.show', $pesanan) }}">Lihat Detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($pesanans->hasPages())
            <nav class="pagination" aria-label="Pagination riwayat pesanan">
                <div class="pagination-links">
                    @if ($pesanans->onFirstPage())
                        <span class="disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $pesanans->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    @if ($pesanans->hasMorePages())
                        <a href="{{ $pesanans->nextPageUrl() }}">Berikutnya</a>
                    @else
                        <span class="disabled">Berikutnya</span>
                    @endif
                </div>
                <span class="muted page-count">Halaman {{ $pesanans->currentPage() }} dari {{ $pesanans->lastPage() }}</span>
            </nav>
        @endif
    @endif
</main>
</body>
</html>
