<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi {{ $transaksi->kode_transaksi }} | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 28px 16px;
            background: #f2f5ef;
            color: #26352d;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        .receipt {
            width: min(100%, 420px);
            margin: 0 auto;
            padding: 28px;
            border: 1px solid #dfe7df;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(36, 53, 43, 0.08);
        }

        .receipt-header {
            padding-bottom: 18px;
            border-bottom: 1px dashed #aebcaf;
            text-align: center;
        }

        .brand-mark {
            display: grid;
            width: 42px;
            height: 42px;
            margin: 0 auto 10px;
            place-items: center;
            border-radius: 12px;
            background: #185b3b;
            color: #ffffff;
            font-size: 19px;
            font-weight: 800;
        }

        .store-name {
            margin: 0;
            color: #185b3b;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .receipt-title {
            margin: 5px 0 0;
            color: #526157;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
        }

        .transaction-meta {
            display: grid;
            gap: 7px;
            padding: 16px 0;
            border-bottom: 1px dashed #aebcaf;
            font-size: 12px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .meta-row dt {
            color: #68746b;
        }

        .meta-row dd {
            margin: 0;
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .items {
            width: 100%;
            margin: 14px 0;
            border-collapse: collapse;
            font-size: 12px;
        }

        .items th {
            padding: 0 0 8px;
            color: #68746b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-align: left;
            text-transform: uppercase;
        }

        .items th:last-child,
        .items td:last-child {
            text-align: right;
        }

        .items td {
            padding: 9px 0;
            border-top: 1px solid #edf0ed;
            vertical-align: top;
        }

        .product-name {
            display: block;
            color: #244b34;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .product-detail {
            display: block;
            margin-top: 3px;
            color: #68746b;
            font-size: 11px;
        }

        .totals {
            display: grid;
            gap: 7px;
            padding: 13px 0;
            border-top: 1px dashed #aebcaf;
            border-bottom: 1px dashed #aebcaf;
            font-size: 12px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .total-row strong {
            text-align: right;
        }

        .grand-total {
            margin-top: 3px;
            color: #185b3b;
            font-size: 15px;
            font-weight: 800;
        }

        .receipt-footer {
            padding-top: 14px;
            color: #68746b;
            font-size: 11px;
            text-align: center;
        }

        .receipt-footer p {
            margin: 0;
        }

        .screen-actions {
            display: flex;
            justify-content: center;
            margin: 18px auto 0;
        }

        .print-button {
            min-height: 42px;
            padding: 10px 20px;
            border: 0;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .print-button:hover {
            background: #1c5d38;
        }

        .print-button:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }

        @media print {
            @page {
                size: auto;
                margin: 4mm;
            }

            body {
                padding: 0;
                background: #ffffff;
                color: #000000;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .receipt {
                width: 100%;
                max-width: 72mm;
                padding: 0;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .screen-actions {
                display: none !important;
            }

            .brand-mark {
                background: #185b3b !important;
                color: #ffffff !important;
            }

            .items tr,
            .transaction-meta,
            .totals {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <main class="receipt">
        <header class="receipt-header">
            <span class="brand-mark" aria-hidden="true">B</span>
            <p class="store-name">Grosir Beras Bu Nina</p>
            <h1 class="receipt-title">BUKTI TRANSAKSI PENJUALAN</h1>
        </header>

        <dl class="transaction-meta">
            <div class="meta-row">
                <dt>No. Transaksi</dt>
                <dd>{{ $transaksi->kode_transaksi }}</dd>
            </div>
            <div class="meta-row">
                <dt>Tanggal</dt>
                <dd>{{ $transaksi->tanggal_transaksi?->format('d-m-Y H:i') ?? '-' }}</dd>
            </div>
            <div class="meta-row">
                <dt>Pelanggan</dt>
                <dd>{{ $transaksi->nama_pelanggan ?: 'Pelanggan umum' }}</dd>
            </div>
        </dl>

        <table class="items">
            <thead>
                <tr>
                    <th scope="col">Produk / Jumlah</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <span class="product-name">{{ $transaksi->produk?->nama_produk ?? 'Produk tidak tersedia' }}</span>
                        <span class="product-detail">
                            {{ number_format($transaksi->jumlah, 0, ',', '.') }} kemasan
                            @if ($transaksi->produk?->berat_kg)
                                · {{ $transaksi->produk->berat_kg }} kg/kemasan
                            @endif
                        </span>
                    </td>
                    <td>Rp {{ number_format((float) $transaksi->total_harga, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Harga satuan</td>
                    <td>Rp {{ number_format((float) $transaksi->harga_satuan, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <section class="totals" aria-label="Rincian pembayaran">
            <div class="total-row grand-total">
                <span>Total pembayaran</span>
                <strong>Rp {{ number_format((float) $transaksi->total_harga, 2, ',', '.') }}</strong>
            </div>
            <div class="total-row">
                <span>Uang dibayarkan</span>
                <strong>Rp {{ number_format((float) $transaksi->uang_dibayar, 2, ',', '.') }}</strong>
            </div>
            <div class="total-row">
                <span>Uang kembalian</span>
                <strong>Rp {{ number_format((float) $transaksi->kembalian, 2, ',', '.') }}</strong>
            </div>
            <div class="total-row">
                <span>Metode pembayaran</span>
                <strong>{{ $transaksi->metode_pembayaran ?: 'Tidak tersedia' }}</strong>
            </div>
        </section>

        <footer class="receipt-footer">
            <p>Terima kasih telah berbelanja di Grosir Beras Bu Nina.</p>
        </footer>
    </main>

    <div class="screen-actions">
        <button class="print-button" type="button" onclick="window.print()">Cetak</button>
    </div>
</body>
</html>
