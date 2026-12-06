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
            width: min(100%, 1160px);
            margin: 0 auto;
            padding: 36px 32px 52px;
        }

        .page-heading {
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
            max-width: 720px;
            margin: 0;
            color: #68746b;
            font-size: 15px;
        }

        .card {
            padding: 24px;
            border: 1px solid #e6e8dd;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }

        .card-heading {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0ed;
        }

        .card-heading h3 {
            margin: 0;
            color: #244b34;
            font-size: 18px;
        }

        .card-heading p {
            margin: 4px 0 0;
            color: #68746b;
            font-size: 13px;
        }

        .error {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #e7b8b5;
            border-radius: 9px;
            background: #fff1f0;
            color: #912018;
        }

        .error strong {
            display: block;
            margin-bottom: 5px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 20px;
        }

        .group {
            min-width: 0;
        }

        .group-full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #34483a;
            font-size: 14px;
            font-weight: 700;
        }

        .required {
            color: #b42318;
        }

        input,
        select {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
            background: #ffffff;
            color: #26352d;
            font: inherit;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            border-color: #267447;
            outline: 3px solid #26744724;
        }

        input:focus-visible,
        select:focus-visible {
            border-color: #267447;
            outline: 3px solid #2674472e;
            outline-offset: 1px;
        }

        .help-text {
            display: block;
            margin-top: 5px;
            color: #68746b;
            font-size: 12px;
        }

        .notice {
            display: flex;
            gap: 11px;
            margin-top: 20px;
            padding: 14px 15px;
            border: 1px solid #dce9d9;
            border-radius: 9px;
            background: #f3f5e9;
            color: #35443a;
            font-size: 13px;
        }

        .notice-icon {
            flex: 0 0 auto;
            color: #267447;
            font-size: 17px;
            line-height: 1.4;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #edf0ed;
        }

        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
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
            box-shadow: 0 7px 16px rgba(38, 116, 71, 0.2);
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

        .button:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }

        .empty-products {
            padding: 18px;
            border: 1px solid #dce9d9;
            border-radius: 9px;
            background: #edf4e9;
            color: #35443a;
        }

        .empty-products p {
            margin: 0;
        }

        .empty-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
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

            .card {
                padding: 19px;
            }
        }

        @media (max-width: 520px) {
            .form-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .group-full {
                grid-column: auto;
            }

            .actions,
            .empty-actions {
                flex-direction: column;
            }

            .actions .button,
            .empty-actions .button {
                width: 100%;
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
                <h1>Tambah Transaksi Penjualan</h1>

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
                    <h2>Transaksi Penjualan</h2>
                    <p>Masukkan produk yang dibeli pelanggan dan data pembayarannya.</p>
                </div>

                <section class="card" aria-labelledby="form-heading">
                    <div class="card-heading">
                        <h3 id="form-heading">Informasi Penjualan</h3>
                        <p>Lengkapi detail produk dan pembayaran untuk mencatat transaksi.</p>
                    </div>

                    @if ($errors->any())
                        <div class="error" role="alert">
                            <strong>Transaksi belum dapat disimpan:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($produks->isEmpty())
                        <div class="empty-products" role="status">
                            <p>
                                Belum ada produk dengan stok tersedia.
                                Tambahkan produk atau catat stok masuk terlebih dahulu.
                            </p>
                            <div class="empty-actions">
                                <a class="button primary" href="{{ route('produk.create') }}">Tambah Produk</a>
                                <a class="button secondary" href="{{ route('stok-masuk.create') }}">Catat Stok Masuk</a>
                            </div>
                        </div>
                    @else
                        <form action="{{ route('transaksi.store') }}" method="POST">
                            @csrf

                            <div class="form-grid">
                                <div class="group group-full">
                                    <label for="produk_id">Produk Beras <span class="required">*</span></label>
                                    <select id="produk_id" name="produk_id" required>
                                        <option value="">-- Pilih produk --</option>
                                        @foreach ($produks as $produk)
                                            <option value="{{ $produk->id }}"
                                                @selected((string) old('produk_id') === (string) $produk->id)>
                                                {{ $produk->nama_produk }}
                                                — {{ $produk->berat_kg }} kg/kemasan
                                                — Rp{{ number_format((float) $produk->harga, 0, ',', '.') }}/kemasan
                                                — Stok: {{ $produk->stok }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="help-text">Harga dan jumlah stok per produk ditampilkan untuk membantu pencatatan.</span>
                                </div>

                                <div class="group group-full">
                                    <label for="nama_pelanggan">Nama Pelanggan</label>
                                    <input
                                        id="nama_pelanggan"
                                        name="nama_pelanggan"
                                        type="text"
                                        maxlength="150"
                                        value="{{ old('nama_pelanggan') }}"
                                        placeholder="Nama pelanggan (boleh dikosongkan)"
                                    >
                                </div>

                                <div class="group">
                                    <label for="jumlah">Jumlah Kemasan <span class="required">*</span></label>
                                    <input
                                        id="jumlah"
                                        name="jumlah"
                                        type="number"
                                        min="1"
                                        step="1"
                                        value="{{ old('jumlah', 1) }}"
                                        required
                                    >
                                </div>

                                <div class="group">
                                    <label for="uang_dibayar">Uang Dibayar (Rp) <span class="required">*</span></label>
                                    <input
                                        id="uang_dibayar"
                                        name="uang_dibayar"
                                        type="number"
                                        min="0"
                                        step="1"
                                        value="{{ old('uang_dibayar') }}"
                                        placeholder="Contoh: 1000000"
                                        required
                                    >
                                </div>

                                <div class="group">
                                    <label for="metode_pembayaran">Metode Pembayaran <span class="required">*</span></label>
                                    <select id="metode_pembayaran" name="metode_pembayaran" required>
                                        <option value="">-- Pilih metode --</option>
                                        @foreach (['Tunai', 'Transfer', 'QRIS'] as $metode)
                                            <option value="{{ $metode }}"
                                                @selected(old('metode_pembayaran') === $metode)>
                                                {{ $metode }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="notice">
                                <span class="notice-icon" aria-hidden="true">ⓘ</span>
                                <span>
                                    Total transaksi dihitung oleh server berdasarkan harga produk yang tersimpan di database
                                    dan jumlah kemasan. Jika pembayaran kurang atau stok tidak mencukupi, transaksi akan ditolak.
                                </span>
                            </div>

                            <div class="actions">
                                <button type="submit" class="button primary">Simpan Transaksi</button>
                                <a href="{{ route('transaksi.index') }}" class="button secondary">Batal</a>
                            </div>
                        </form>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
