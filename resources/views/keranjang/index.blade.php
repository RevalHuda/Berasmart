<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | {{ config('app.name') }}</title>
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
            border-radius: 999px;
            color: #35443a;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: #267447;
        }

        .nav-links a[aria-current="page"] {
            padding: 0 12px;
            background: #edf4e9;
            color: #267447;
        }

        main {
            width: min(100%, 1320px);
            margin: 0 auto;
            padding: 34px 24px 56px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 24px;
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

        .page-heading p {
            margin: 0;
        }

        .notice,
        .error {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 9px;
        }

        .notice {
            border: 1px solid #c4d9c7;
            background: #e1efe0;
            color: #267447;
        }

        .error {
            border: 1px solid #e7b8b5;
            background: #fff1f0;
            color: #b42318;
        }

        .error-list {
            display: grid;
            gap: 4px;
        }

        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 24px;
        }

        .table-wrap,
        .summary,
        .empty {
            border: 1px solid #e5e9e2;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 5px 16px #24352b0a;
        }

        .table-wrap {
            min-width: 0;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px 14px;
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

        .product-name {
            display: block;
            color: #244b34;
            font-size: 15px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .product-meta {
            display: block;
            margin-top: 3px;
            font-size: 13px;
        }

        .product-cell {
            display: flex;
            min-width: 220px;
            align-items: center;
            gap: 12px;
        }

        .product-thumb {
            display: grid;
            width: 68px;
            height: 68px;
            flex: 0 0 68px;
            place-items: center;
            overflow: hidden;
            border: 1px solid #e3ebe1;
            border-radius: 12px;
            background: linear-gradient(135deg, #f5faf5, #edf3eb);
            color: #68746b;
            font-size: 11px;
            text-align: center;
        }

        .product-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .product-details {
            min-width: 0;
        }

        .stock {
            display: inline-flex;
            margin-top: 6px;
            padding: 3px 8px;
            border-radius: 999px;
            background: #edf4e9;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
        }

        .stock-empty {
            background: #fff1f0;
            color: #b42318;
        }

        .amount {
            color: #1d6540;
            font-weight: 700;
            white-space: nowrap;
        }

        .quantity-form,
        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        input[type="number"] {
            width: 76px;
            min-height: 40px;
            padding: 7px 9px;
            border: 1px solid #cfd7ce;
            border-radius: 7px;
            background: #ffffff;
            color: #26352d;
            font: inherit;
            text-align: center;
        }

        input[type="number"]:focus {
            border-color: #267447;
            outline: 3px solid #26744726;
        }

        button,
        .button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        button:hover,
        .button:hover {
            background: #1c5d38;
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

        .danger {
            border-color: #e7b8b5;
            background: #fff1f0;
            color: #b42318;
        }

        .danger:hover {
            background: #fde7e5;
            color: #912018;
        }

        .summary {
            display: grid;
            gap: 16px;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.06);
        }

        .summary-title {
            margin: 0;
            color: #244b34;
            font-size: 18px;
        }

        .summary-count {
            margin: -12px 0 0;
            color: #718076;
            font-size: 13px;
        }

        .summary-total {
            padding: 14px 0;
            border-top: 1px solid #e9ede8;
            border-bottom: 1px solid #e9ede8;
        }

        .summary-total strong {
            display: block;
            margin-top: 4px;
            color: #267447;
            font-size: 24px;
            font-weight: 800;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .summary-actions {
            display: grid;
            gap: 9px;
        }

        .summary-actions .button {
            width: 100%;
        }

        .summary-actions .button:first-child {
            min-height: 48px;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.16);
        }

        .button:focus-visible,
        .nav-links a:focus-visible,
        input[type="number"]:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        .empty {
            padding: 44px 24px;
            text-align: center;
            border-color: rgba(217, 227, 220, 0.9);
            border-radius: 18px;
            box-shadow: 0 14px 32px rgba(26, 52, 39, 0.05);
        }

        .empty-icon {
            display: grid;
            width: 68px;
            height: 68px;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 50%;
            background: #edf4e9;
            color: #267447;
            font-size: 30px;
        }

        .empty h2 {
            margin: 0 0 7px;
            color: #244b34;
            font-size: 22px;
        }

        .empty p {
            margin: 0 0 20px;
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

        @media (max-width: 1120px) {
            .cart-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .summary {
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: center;
            }

            .summary-title {
                grid-column: 1 / -1;
            }

            .summary-total {
                padding: 0;
                border: 0;
            }

            .summary-actions {
                display: flex;
                flex-wrap: wrap;
            }

            .summary-actions .button {
                width: auto;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }
        }

        @media (max-width: 700px) {
            header {
                padding: 14px 16px;
            }

            .header-inner {
                flex-direction: column;
                gap: 8px;
            }

            .nav-links {
                justify-content: center;
                gap: 2px 12px;
            }

            .nav-links a {
                min-height: 32px;
                font-size: 12px;
            }

            main {
                padding: 26px 16px 40px;
            }

            .cart-layout {
                gap: 14px;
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
                border: 1px solid #e5e9e2;
                border-radius: 12px;
                background: #ffffff;
                box-shadow: 0 5px 16px #24352b0a;
            }

            tbody tr:hover {
                background: #ffffff;
            }

            td {
                display: grid;
                grid-template-columns: minmax(84px, 0.7fr) minmax(0, 1.3fr);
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

            .quantity-form {
                display: grid;
                grid-template-columns: minmax(90px, 1fr) auto;
                width: 100%;
                gap: 8px;
            }

            .quantity-form input {
                width: 100%;
            }

            .quantity-form button,
            .actions .button,
            .actions button {
                flex: 1 1 auto;
                width: 100%;
            }

            .actions {
                width: 100%;
            }

            .summary {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                padding: 17px;
            }

            .summary-title {
                grid-column: auto;
            }

            .summary-total {
                padding: 12px 0;
                border-top: 1px solid #e9ede8;
                border-bottom: 1px solid #e9ede8;
            }

            .summary-actions {
                display: grid;
            }

            .summary-actions .button {
                width: 100%;
            }

            .product-cell {
                min-width: 0;
                align-items: flex-start;
            }

            .product-thumb {
                width: 58px;
                height: 58px;
                flex-basis: 58px;
            }

            .empty {
                padding: 36px 18px;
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
                <a href="{{ route('keranjang.index') }}" aria-current="page">Keranjang ({{ count(session('cart.items', [])) }})</a>
                <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
            </div>
        </nav>
    </div>
</header>
<main>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Belanja Anda</span>
            <h1>Keranjang Belanja</h1>
            <p class="muted">Periksa produk dan jumlahnya sebelum melanjutkan ke checkout.</p>
        </div>
        @if ($items !== [])
            <a href="{{ route('katalog.index') }}" class="button secondary">Lanjut Belanja</a>
        @endif
    </div>

    @if (session('success'))
        <div class="notice" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="error" role="alert">
            <div class="error-list">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($items === [])
        <div class="empty">
            <div class="empty-icon" aria-hidden="true">🛒</div>
            <h2>Keranjang Anda masih kosong.</h2>
            <p class="muted">Pilih beras dari katalog untuk mulai berbelanja.</p>
            <a class="button" href="{{ route('katalog.index') }}">Kembali ke Katalog</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga Satuan</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Subtotal</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td data-label="Produk">
                                    @if ($item['product'])
                                        <div class="product-cell">
                                            <div class="product-thumb">
                                                @if ($item['product']->gambar)
                                                    <img src="{{ asset('storage/'.$item['product']->gambar) }}" alt="Foto {{ $item['product']->nama_produk }}">
                                                @else
                                                    <span>Foto belum tersedia</span>
                                                @endif
                                            </div>
                                            <div class="product-details">
                                                <strong class="product-name">{{ $item['product']->nama_produk }}</strong>
                                                <span class="product-meta muted">{{ $item['product']->berat_kg }} kg/kemasan</span>
                                                <span class="stock {{ $item['product']->stok < 1 ? 'stock-empty' : '' }}">
                                                    {{ $item['product']->stok > 0 ? 'Stok: '.$item['product']->stok.' kemasan' : 'Stok habis' }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="product-cell">
                                            <div class="product-thumb" aria-hidden="true">—</div>
                                            <strong class="product-name">Produk tidak lagi tersedia</strong>
                                        </div>
                                    @endif
                                </td>
                                <td data-label="Harga satuan">
                                    @if ($item['product'])
                                        <span class="amount">Rp {{ number_format((float) $item['product']->harga, 0, ',', '.') }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td data-label="Jumlah">
                                    @if ($item['product'])
                                        <form class="quantity-form" action="{{ route('keranjang.items.update', $item['product']) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <label class="sr-only" for="jumlah-{{ $item['product_id'] }}">Jumlah {{ $item['product']->nama_produk }}</label>
                                            <input id="jumlah-{{ $item['product_id'] }}" type="number" name="jumlah" min="1" max="{{ $item['product']->stok }}" value="{{ $item['quantity'] }}" required>
                                            <button type="submit">Perbarui</button>
                                        </form>
                                    @else
                                        {{ $item['quantity'] }}
                                    @endif
                                </td>
                                <td data-label="Subtotal">
                                    <span class="amount">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </td>
                                <td data-label="Aksi">
                                    <form class="actions" action="{{ route('keranjang.items.destroy', $item['product_id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <aside class="summary" aria-label="Ringkasan belanja">
                <h2 class="summary-title">Ringkasan Belanja</h2>
                <p class="summary-count">{{ count($items) }} jenis produk di keranjang</p>
                <div class="summary-total">
                    <span class="muted">Total belanja</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-actions">
                    <a href="{{ route('checkout.index') }}" class="button">Lanjut ke Checkout</a>
                    <a href="{{ route('katalog.index') }}" class="button secondary">Kembali ke Katalog</a>
                </div>
            </aside>
        </div>
    @endif
</main>
</body>
</html>
