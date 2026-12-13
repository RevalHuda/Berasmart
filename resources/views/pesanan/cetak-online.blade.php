<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembelian {{ $pesanan->kode_pesanan }} | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px 12px;
            background: #f2f5ef;
            color: #26352d;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        .receipt {
            width: min(100%, 700px);
            margin: 0 auto;
            padding: 22px;
            border: 1px solid #dfe7df;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(36, 53, 43, 0.08);
        }

        .receipt-header {
            padding-bottom: 14px;
            border-bottom: 1px dashed #aebcaf;
            text-align: center;
        }

        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            margin: 0 auto 7px;
            place-items: center;
            border-radius: 12px;
            background: #185b3b;
            color: #ffffff;
            font-size: 17px;
            font-weight: 800;
        }

        .store-name {
            margin: 0;
            color: #185b3b;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .receipt-title {
            margin: 4px 0 0;
            color: #526157;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.07em;
        }

        .order-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px 14px;
            padding: 12px 0;
            border-bottom: 1px dashed #aebcaf;
            font-size: 11px;
        }

        .meta-row {
            display: grid;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1fr);
            align-items: start;
            gap: 8px;
        }

        .meta-row dt {
            color: #68746b;
            overflow-wrap: anywhere;
        }

        .meta-row dd {
            margin: 0;
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .section-title {
            margin: 14px 0 6px;
            color: #244b34;
            font-size: 12px;
        }

        .items {
            width: 100%;
            margin: 0 0 8px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11px;
        }

        .items th {
            padding: 7px 6px;
            background: #f2f7f2;
            color: #526157;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-align: left;
            text-transform: uppercase;
        }

        .items td {
            padding: 7px 6px;
            border-bottom: 1px solid #edf0ed;
            vertical-align: top;
        }

        .items th:first-child,
        .items td:first-child {
            width: 40%;
            text-align: left;
        }

        .items th:nth-child(2),
        .items td:nth-child(2) {
            width: 17%;
        }

        .items th:nth-child(3),
        .items td:nth-child(3) {
            width: 22%;
        }

        .items th:nth-child(4),
        .items td:nth-child(4) {
            width: 21%;
        }

        .items th:nth-child(n + 2),
        .items td:nth-child(n + 2) {
            text-align: right;
        }

        .product-name {
            display: block;
            color: #244b34;
            font-weight: 700;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }

        .product-detail {
            display: block;
            margin-top: 2px;
            color: #68746b;
            font-size: 10px;
            line-height: 1.35;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
            padding: 11px 12px;
            border: 1px solid #dce8dd;
            border-radius: 8px;
            background: #f2f7f2;
            color: #185b3b;
            font-size: 14px;
            font-weight: 800;
        }

        .total-row strong {
            text-align: right;
            white-space: nowrap;
        }

        .screen-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 14px auto 0;
        }

        .screen-actions a,
        .print-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border: 1px solid #c4d9c7;
            border-radius: 8px;
            background: #edf4e9;
            color: #267447;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .print-button {
            border-color: #267447;
            background: #267447;
            color: #ffffff;
        }

        @media (max-width: 600px) {
            .receipt {
                padding: 16px 12px;
            }

            .order-meta {
                grid-template-columns: minmax(0, 1fr);
            }

            .items {
                font-size: 10px;
            }

            .items th,
            .items td {
                padding: 6px 3px;
            }

            .screen-actions {
                flex-direction: column;
            }

            .screen-actions a,
            .print-button {
                width: min(100%, 360px);
                align-self: center;
            }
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
                max-width: 190mm;
                padding: 0 2mm;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .receipt-header {
                padding-bottom: 10px;
            }

            .order-meta {
                gap: 5px 10px;
                padding: 9px 0;
                font-size: 10px;
            }

            .section-title {
                margin: 10px 0 5px;
            }

            .items {
                margin-bottom: 5px;
                font-size: 10px;
            }

            .items th,
            .items td {
                padding: 5px 4px;
            }

            .product-detail {
                font-size: 9px;
            }

            .total-row {
                margin-top: 5px;
                padding: 9px 10px;
            }

            .screen-actions {
                display: none !important;
            }

            .receipt-header,
            .meta-row,
            .items tr,
            .section-title,
            .total-row {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .brand-mark {
                background: #185b3b !important;
                color: #ffffff !important;
            }
        }
    </style>
</head>
<body>
    <main class="receipt">
        <header class="receipt-header">
            <span class="brand-mark" aria-hidden="true">B</span>
            <p class="store-name">Grosir Beras Bu Nina</p>
            <h1 class="receipt-title">BUKTI PEMBELIAN ONLINE</h1>
        </header>

        <dl class="order-meta">
            <div class="meta-row">
                <dt>Kode pesanan</dt>
                <dd>{{ $pesanan->kode_pesanan }}</dd>
            </div>
            <div class="meta-row">
                <dt>Tanggal pemesanan</dt>
                <dd>{{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
            </div>
            <div class="meta-row">
                <dt>Nama pelanggan</dt>
                <dd>{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</dd>
            </div>
            <div class="meta-row">
                <dt>Status pesanan</dt>
                <dd>{{ ucwords(str_replace('_', ' ', $pesanan->status)) }}</dd>
            </div>
            @if ($pesanan->payment_type)
                <div class="meta-row">
                    <dt>Metode pembayaran</dt>
                    <dd>{{ strtoupper(str_replace('_', ' ', $pesanan->payment_type)) }}</dd>
                </div>
            @endif
            <div class="meta-row">
                <dt>Status pembayaran</dt>
                <dd>{{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}</dd>
            </div>
        </dl>

        @if (filled($pesanan->alamat_pengiriman) || $pesanan->jarak_pengiriman_meter !== null)
            <h2 class="section-title">Informasi Pengiriman</h2>
            <dl class="order-meta">
                @if (filled($pesanan->alamat_pengiriman))
                    <div class="meta-row">
                        <dt>Alamat pengiriman</dt>
                        <dd>{{ $pesanan->alamat_pengiriman }}</dd>
                    </div>
                @endif
                @if ($pesanan->jarak_pengiriman_meter !== null)
                    <div class="meta-row">
                        <dt>Jarak pengiriman</dt>
                        <dd>{{ number_format((float) $pesanan->jarak_pengiriman_meter / 1000, 2, ',', '.') }} km</dd>
                    </div>
                @endif
            </dl>
        @endif

        <h2 class="section-title">Rincian Produk</h2>
        <table class="items">
            <thead>
                <tr>
                    <th scope="col">Produk</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Harga satuan</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan->items as $item)
                    <tr>
                        <td>
                            <span class="product-name">{{ $item->nama_produk }}</span>
                            <span class="product-detail">{{ number_format($item->berat_kg, 0, ',', '.') }} kg/kemasan</span>
                        </td>
                        <td>{{ number_format($item->jumlah, 0, ',', '.') }} kemasan</td>
                        <td>Rp {{ number_format((float) $item->harga_satuan, 2, ',', '.') }}</td>
                        <td>Rp {{ number_format((float) $item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Rincian produk tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="total-row">
            <span>Total pembayaran</span>
            <strong>Rp {{ number_format((float) $pesanan->total_harga, 2, ',', '.') }}</strong>
        </div>
    </main>

    <div class="screen-actions">
        <a href="{{ route($indexRoute) }}">Kembali ke daftar pesanan</a>
        <button class="print-button" type="button" onclick="window.print()">Cetak</button>
    </div>
</body>
</html>
