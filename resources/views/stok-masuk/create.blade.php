<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Stok Masuk | {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f5f8f2 0%, #eef5ee 100%);
            color: #26352d;
            font-family: "Segoe UI", Arial, sans-serif;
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
            padding: 32px 28px 48px;
        }

        .page-heading {
            margin-bottom: 22px;
            padding-top: 4px;
        }

        .page-heading h2 {
            margin: 0 0 5px;
            color: #244b34;
            font-size: clamp(26px, 3vw, 32px);
            line-height: 1.25;
        }

        .page-heading p {
            max-width: 720px;
            margin: 0;
            color: #68746b;
        }

        .form-card {
            padding: 24px;
            border: 1px solid #e5e9e2;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 18px 42px rgba(36, 53, 43, 0.07);
        }

        .form-card-heading {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #edf0ed;
        }

        .form-card-heading h3 {
            margin: 0;
            color: #244b34;
            font-size: 18px;
        }

        .form-card-heading p {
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
        select,
        textarea {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 10px;
            background: #ffffff;
            color: #26352d;
            font: inherit;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #267447;
            outline: none;
            box-shadow: 0 0 0 4px rgba(38, 116, 71, 0.12);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .help-text {
            display: block;
            margin-top: 5px;
            color: #68746b;
            font-size: 12px;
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
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .primary {
            background: linear-gradient(135deg, #267447 0%, #1d5c3d 100%);
            color: #ffffff;
            box-shadow: 0 12px 22px rgba(38, 116, 71, 0.12);
        }

        .primary:hover {
            background: linear-gradient(135deg, #205f3d 0%, #184a31 100%);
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
            transform: translateY(-1px);
        }

        .empty-products {
            padding: 20px;
            border: 1px solid #e5e9e2;
            border-radius: 9px;
            background: #f7f8f4;
            color: #526157;
        }

        .empty-products p {
            margin: 0 0 13px;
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

            .form-card {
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

            .actions {
                flex-direction: column;
            }

            .actions .button {
                width: 100%;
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
                <h1>Stok Masuk</h1>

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
                    <h2>Catat Stok Masuk</h2>
                    <p>
                        Catat produk yang diterima dari supplier. Jumlah stok produk akan bertambah
                        setelah data berhasil disimpan.
                    </p>
                </div>

                <section class="form-card" aria-labelledby="form-title">
                    <div class="form-card-heading">
                        <h3 id="form-title">Informasi Penerimaan</h3>
                        <p>Lengkapi rincian penerimaan beras sesuai data supplier.</p>
                    </div>

                    @if ($errors->any())
                        <div class="error" role="alert">
                            <strong>Periksa kembali data berikut:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($produks->isEmpty())
                        <div class="empty-products">
                            <p>Belum ada produk. Tambahkan produk terlebih dahulu di katalog.</p>
                            <a class="button primary" href="{{ route('produk.create') }}">Tambah Produk</a>
                        </div>
                    @else
                        <form action="{{ route('stok-masuk.store') }}" method="POST">
                            @csrf

                            <div class="form-grid">
                                <div class="group group-full">
                                    <label for="produk_id">Produk Beras <span class="required">*</span></label>
                                    <select id="produk_id" name="produk_id" required>
                                        <option value="">-- Pilih produk --</option>
                                        @foreach ($produks as $produk)
                                            <option value="{{ $produk->id }}"
                                                @selected((string) old('produk_id') === (string) $produk->id)>
                                                {{ $produk->nama_produk }} —
                                                {{ $produk->berat_kg }} kg per kemasan
                                                (stok saat ini: {{ $produk->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="group">
                                    <label for="nama_supplier">Nama Supplier <span class="required">*</span></label>
                                    <input
                                        id="nama_supplier"
                                        name="nama_supplier"
                                        type="text"
                                        value="{{ old('nama_supplier') }}"
                                        maxlength="150"
                                        placeholder="Contoh: Toko Beras Sumber Rezeki"
                                        required
                                    >
                                </div>

                                <div class="group">
                                    <label for="jumlah">Jumlah Kemasan Diterima <span class="required">*</span></label>
                                    <input
                                        id="jumlah"
                                        name="jumlah"
                                        type="number"
                                        min="1"
                                        step="1"
                                        value="{{ old('jumlah') }}"
                                        placeholder="Contoh: 20"
                                        required
                                    >
                                </div>

                                <div class="group">
                                    <label for="harga_beli">Harga Beli per Kemasan (Rp)</label>
                                    <input
                                        id="harga_beli"
                                        name="harga_beli"
                                        type="number"
                                        min="0"
                                        step="1"
                                        value="{{ old('harga_beli') }}"
                                        placeholder="Contoh: 300000"
                                    >
                                    <span class="help-text">Opsional, masukkan harga beli untuk satu kemasan.</span>
                                </div>

                                <div class="group">
                                    <label for="tanggal_masuk">Tanggal Penerimaan <span class="required">*</span></label>
                                    <input
                                        id="tanggal_masuk"
                                        name="tanggal_masuk"
                                        type="date"
                                        value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                                        required
                                    >
                                </div>

                                <div class="group group-full">
                                    <label for="catatan">Catatan</label>
                                    <textarea
                                        id="catatan"
                                        name="catatan"
                                        placeholder="Contoh: Kondisi barang sudah diperiksa."
                                    >{{ old('catatan') }}</textarea>
                                </div>
                            </div>

                            <div class="actions">
                                <button class="button primary" type="submit">Simpan Stok Masuk</button>
                                <a class="button secondary" href="{{ route('stok-masuk.index') }}">
                                    Kembali ke Riwayat Stok Masuk
                                </a>
                            </div>
                        </form>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
