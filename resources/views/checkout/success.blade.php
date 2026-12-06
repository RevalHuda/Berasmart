<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | {{ config('app.name') }}</title>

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
            width: min(100%, 1080px);
            margin: 0 auto;
            padding: 34px 24px 56px;
        }

        .confirmation {
            margin-bottom: 20px;
            padding: 28px;
            border: 1px solid rgba(144, 187, 158, 0.38);
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(224, 238, 228, 0.95), rgba(245, 247, 241, 0.96));
            box-shadow: 0 12px 24px rgba(27, 51, 35, 0.045);
        }

        .confirmation-head {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .confirmation-icon {
            display: grid;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            place-items: center;
            border-radius: 50%;
            background: #267447;
            color: #fff;
            font-size: 26px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.18);
        }

        .eyebrow {
            margin: 0 0 6px;
            color: #267447;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: #174e35;
            font-size: clamp(26px, 3vw, 34px);
            line-height: 1.25;
            letter-spacing: -0.03em;
        }

        .confirmation-copy {
            margin: 7px 0 0;
            color: #5d6a60;
        }

        .panel {
            padding: 28px;
            border: 1px solid #e2e9e1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.06);
        }

        .order-meta {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .meta-item {
            min-width: 0;
            padding: 15px 16px;
            border: 1px solid #e6ede5;
            border-radius: 12px;
            background: linear-gradient(145deg, #fff, #fbfcfa);
        }

        .meta-label {
            display: block;
            margin-bottom: 6px;
            color: #68746b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .meta-value {
            color: #26352d;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 28px;
            padding: 4px 9px;
            border-radius: 999px;
            background: #edf1ed;
            color: #46564a;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .status-pending {
            background: #fff4d6;
            color: #805b00;
        }

        .status-paid,
        .status-settlement {
            background: #e5f3e7;
            color: #21643b;
        }

        .status-cancelled,
        .status-expired,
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

        .meta-value .status {
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .payment-note {
            margin: -5px 0 22px;
            padding: 14px 16px;
            border: 1px solid #f0dfab;
            border-left: 4px solid #d5b65b;
            border-radius: 10px;
            background: #fff9e9;
            color: #715b20;
            font-size: 14px;
        }

        .cancelled-note {
            border-color: #efc9c6;
            border-left-color: #c85d55;
            background: #fff1f0;
            color: #8b2924;
        }

        .notice {
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 14px;
        }

        .notice-success {
            border: 1px solid #c4d9c7;
            background: #edf4e9;
            color: #245d38;
        }

        .notice-error {
            border: 1px solid #e8b9b5;
            background: #fff1f0;
            color: #8b2924;
        }

        .section-heading {
            margin: 0 0 6px;
            color: #244b34;
            font-size: 21px;
            line-height: 1.3;
        }

        .section-intro {
            margin: 0 0 10px;
            color: #68746b;
            font-size: 14px;
        }

        .delivery-info {
            margin: 24px 0;
            padding: 20px;
            border: 1px solid #e3ebe1;
            border-radius: 12px;
            background: #f8faf6;
        }

        .delivery-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 15px;
        }

        .delivery-item {
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #e6ede5;
            border-radius: 10px;
            background: #fff;
        }

        .delivery-label {
            display: block;
            margin-bottom: 5px;
            color: #68746b;
            font-size: 12px;
            font-weight: 700;
        }

        .delivery-value {
            color: #26352d;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .map-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            margin-top: 15px;
            padding: 9px 13px;
            border: 1px solid #c4d9c7;
            border-radius: 9px;
            background: #edf4e9;
            color: #267447;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .map-link:hover {
            background: #e1eee0;
            color: #1c5d38;
        }

        .order-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            padding: 17px 0;
            border-bottom: 1px solid #e9ede8;
        }

        .product-name {
            display: block;
            color: #26352d;
            font-size: 15px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .product-meta {
            margin-top: 4px;
            color: #68746b;
            font-size: 13px;
        }

        .subtotal {
            flex: 0 0 auto;
            color: #1d6540;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .empty {
            padding: 20px;
            border: 1px dashed #dce5db;
            border-radius: 12px;
            background: #f7f9f5;
            color: #68746b;
            text-align: center;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            margin-top: 4px;
            padding-top: 17px;
            border-top: 1px solid #e9ede8;
            color: #1d6540;
            font-size: 19px;
            font-weight: 800;
        }

        .total span:last-child {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .customer-note {
            margin: 20px 0 0;
            padding: 15px 16px;
            border: 1px solid #e8ede6;
            border-radius: 11px;
            background: #f7f9f5;
            overflow-wrap: anywhere;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .actions form {
            display: flex;
            flex: 1 1 220px;
        }

        .button {
            display: inline-flex;
            min-height: 44px;
            flex: 1 1 220px;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: #267447;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .button:hover {
            background: #1c5d38;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.14);
            transform: translateY(-1px);
        }

        .secondary {
            border-color: #c4d9c7;
            background: #edf4e9;
            color: #267447;
        }

        .secondary:hover {
            background: #e1eee0;
            color: #1c5d38;
        }

        .button.danger {
            background: #a3312b;
            color: #fff;
        }

        .button.danger:hover {
            background: #842721;
        }

        .button:focus-visible,
        .nav-links a:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        .actions form:first-child .button {
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.16);
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 8px;
            }

            .nav-links {
                justify-content: center;
            }

            .order-meta {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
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
                padding: 24px 16px 40px;
            }

            .confirmation {
                padding: 21px 18px;
            }

            .confirmation-head {
                gap: 12px;
            }

            .confirmation-icon {
                width: 44px;
                height: 44px;
                flex-basis: 44px;
                font-size: 22px;
            }

            .panel {
                padding: 19px 17px;
            }

            .order-meta {
                grid-template-columns: minmax(0, 1fr);
                gap: 8px;
                margin-bottom: 20px;
            }

            .delivery-details {
                grid-template-columns: minmax(0, 1fr);
                gap: 8px;
            }

            .meta-item {
                padding: 11px 13px;
            }

            .order-row {
                grid-template-columns: minmax(0, 1fr);
                gap: 6px;
            }

            .subtotal {
                justify-self: start;
                font-size: 14px;
            }

            .total {
                font-size: 16px;
            }

            .actions {
                display: grid;
            }

            .button {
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
    <section class="confirmation" aria-labelledby="confirmation-title">
        <div class="confirmation-head">
            <div class="confirmation-icon" aria-hidden="true">
                {{ $pesanan->status === 'dibayar' && ! in_array($pesanan->payment_status, ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true) ? '✓' : '!' }}
            </div>

            <div>
                <p class="eyebrow">
                    @if ($pesanan->status === 'dibatalkan')
                        Pesanan dibatalkan
                    @elseif (in_array($pesanan->payment_status, ['refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true))
                        Status pembayaran diperbarui
                    @elseif ($pesanan->status === 'dibayar')
                        Pembayaran berhasil
                    @else
                        Pesanan berhasil dibuat
                    @endif
                </p>

                <h1 id="confirmation-title">
                    @if ($pesanan->payment_status === 'refund')
                        Pembayaran telah dikembalikan
                    @elseif ($pesanan->payment_status === 'partial_refund')
                        Pengembalian dana sebagian
                    @elseif (in_array($pesanan->payment_status, ['chargeback', 'partial_chargeback'], true))
                        Pembayaran sedang ditinjau
                    @elseif ($pesanan->status === 'dibayar')
                        Terima kasih, pembayaran Anda berhasil
                    @elseif ($pesanan->status === 'dibatalkan')
                        Pesanan telah dibatalkan
                    @else
                        Detail Pesanan Anda
                    @endif
                </h1>

                <p class="confirmation-copy">
                    Periksa detail pesanan dan status pembayaran Anda di bawah ini.
                </p>
            </div>
        </div>
    </section>

    <section class="panel" aria-label="Detail pesanan">
        @if (session('success'))
            <div class="notice notice-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="notice notice-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->has('pesanan'))
            <div class="notice notice-error" role="alert">
                {{ $errors->first('pesanan') }}
            </div>
        @endif

        <div class="order-meta">
            <div class="meta-item">
                <span class="meta-label">Nomor pesanan</span>
                <span class="meta-value">{{ $pesanan->kode_pesanan }}</span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Waktu pemesanan</span>
                <span class="meta-value">
                    {{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Status pesanan</span>
                <span class="status
                    {{ $pesanan->status === 'menunggu_pembayaran' ? 'status-pending' : '' }}
                    {{ $pesanan->status === 'dibayar' ? 'status-paid' : '' }}
                    {{ $pesanan->status === 'dibatalkan' ? 'status-cancelled' : '' }}">
                    {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                </span>
            </div>

            <div class="meta-item">
                <span class="meta-label">Status pembayaran</span>
                <span class="meta-value">
                    <span class="status
                        {{ $pesanan->payment_status === 'pending' ? 'status-pending' : '' }}
                        {{ $pesanan->payment_status === 'settlement' ? 'status-settlement' : '' }}
                        {{ in_array($pesanan->payment_status, ['deny', 'cancel', 'expire', 'failure'], true) ? 'status-failed' : '' }}
                        {{ in_array($pesanan->payment_status, ['refund', 'partial_refund'], true) ? 'status-refund' : '' }}
                        {{ in_array($pesanan->payment_status, ['chargeback', 'partial_chargeback'], true) ? 'status-review' : '' }}">
                        {{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}
                    </span>
                </span>
            </div>
        </div>

        <section class="delivery-info" aria-labelledby="delivery-info-heading">
            <h2 id="delivery-info-heading" class="section-heading">Informasi Pengiriman</h2>
            @if (filled($pesanan->alamat_pengiriman) && filled($pesanan->latitude_pengiriman) && filled($pesanan->longitude_pengiriman))
                @php
                    $mapLatitude = number_format((float) $pesanan->latitude_pengiriman, 7, '.', '');
                    $mapLongitude = number_format((float) $pesanan->longitude_pengiriman, 7, '.', '');
                @endphp
                <div class="delivery-details">
                    <div class="delivery-item">
                        <span class="delivery-label">Alamat atau petunjuk lokasi</span>
                        <div class="delivery-value">{{ $pesanan->alamat_pengiriman }}</div>
                    </div>
                    <div class="delivery-item">
                        <span class="delivery-label">Jarak pengiriman</span>
                        <div class="delivery-value">
                            {{ $pesanan->jarak_pengiriman_meter !== null
                                ? number_format((float) $pesanan->jarak_pengiriman_meter / 1000, 2, ',', '.').' km'
                                : '-' }}
                        </div>
                    </div>
                    <div class="delivery-item">
                        <span class="delivery-label">Koordinat lokasi</span>
                        <div class="delivery-value">{{ $mapLatitude }}, {{ $mapLongitude }}</div>
                    </div>
                </div>
                <a
                    class="map-link"
                    href="https://www.openstreetmap.org/?mlat={{ $mapLatitude }}&amp;mlon={{ $mapLongitude }}#map=16/{{ $mapLatitude }}/{{ $mapLongitude }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >Lihat Lokasi di OpenStreetMap</a>
            @else
                <p class="section-intro">Informasi lokasi pengiriman tidak tersedia</p>
            @endif
        </section>

        @if ($pesanan->status === 'menunggu_pembayaran')
            <p class="payment-note">
                Pesanan menunggu pembayaran. Klik tombol Bayar Sekarang untuk melanjutkan ke halaman pembayaran Midtrans. Pembayaran belum tercatat sebagai penjualan lunas.
            </p>
        @elseif ($pesanan->status === 'dibatalkan')
            <p class="payment-note cancelled-note">
                Pesanan ini telah dibatalkan dan stok telah dikembalikan.
            </p>
        @elseif ($pesanan->payment_status === 'refund')
            <div class="notice">
                Midtrans telah mengonfirmasi pengembalian dana untuk transaksi ini.
            </div>
        @elseif ($pesanan->payment_status === 'partial_refund')
            <div class="notice">
                Midtrans telah mengonfirmasi pengembalian dana sebagian untuk transaksi ini.
            </div>
        @elseif (in_array($pesanan->payment_status, ['chargeback', 'partial_chargeback'], true))
            <div class="notice">
                Transaksi sedang ditinjau oleh penyedia pembayaran.
            </div>
        @elseif ($pesanan->status === 'dibayar')
            <div class="notice notice-success">
                Pembayaran telah dikonfirmasi.
                @if ($pesanan->paid_at)
                    Waktu pembayaran: {{ $pesanan->paid_at->format('d/m/Y H:i') }}.
                @endif
            </div>
        @endif

        @if ($pesanan->payment_type)
            <p class="section-intro">
                Metode pembayaran:
                <strong>{{ strtoupper(str_replace('_', ' ', $pesanan->payment_type)) }}</strong>
            </p>
        @endif

        <h2 class="section-heading">Ringkasan Pesanan</h2>
        <p class="section-intro">Rincian produk dan jumlah pada pesanan Anda.</p>

        @forelse ($pesanan->items as $item)
            <div class="order-row">
                <div>
                    <strong class="product-name">{{ $item->nama_produk }}</strong>
                    <div class="product-meta">
                        {{ $item->berat_kg }} kg/kemasan ·
                        {{ $item->jumlah }} kemasan x
                        Rp {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}
                    </div>
                </div>

                <strong class="subtotal">
                    Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                </strong>
            </div>
        @empty
            <div class="empty">Belum ada item pada pesanan ini.</div>
        @endforelse

        <div class="total">
            <span>Total Pesanan</span>
            <span>Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</span>
        </div>

        @if ($pesanan->catatan)
            <p class="customer-note">
                <strong>Catatan:</strong> {{ $pesanan->catatan }}
            </p>
        @endif

        <div class="actions">
            @if ($pesanan->status === 'menunggu_pembayaran')
                <form action="{{ route('pesanan.bayar', $pesanan) }}" method="POST">
                    @csrf
                    <button class="button" type="submit">
                        Bayar Sekarang
                    </button>
                </form>

                <form
                    action="{{ route('pesanan.cancel', $pesanan) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
                >
                    @csrf
                    <button class="button danger" type="submit">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif

            <a class="button secondary" href="{{ route('pesanan.index') }}">
                Kembali ke Riwayat Pesanan
            </a>

            <a class="button secondary" href="{{ route('katalog.index') }}">
                Lanjut Belanja
            </a>
        </div>
    </section>
</main>
</body>
</html>
