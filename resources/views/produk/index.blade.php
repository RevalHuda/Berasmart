<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | {{ config('app.name') }}</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f4f7f1 0%, #eef5ee 100%);
            color: #26352d;
            font-family: "Segoe UI", Arial, sans-serif;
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
            padding: 32px 28px 48px;
        }

        .toolbar {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .page-title {
            margin: 0;
            color: #244b34;
            font-size: clamp(26px, 3vw, 32px);
        }

        .subheading {
            margin: 6px 0 0;
            color: #68746b;
        }

        .actions-row {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .button,
        .button-secondary,
        .button-danger,
        .button-success {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.08);
        }

        .button {
            background: linear-gradient(135deg, #267447 0%, #1d5c3d 100%);
            color: #fff;
        }

        .button:hover {
            background: linear-gradient(135deg, #215f3d 0%, #184c31 100%);
            transform: translateY(-1px);
        }

        .button-secondary {
            background: #edf1eb;
            border-color: #dfe9e1;
            color: #35443a;
        }

        .button-secondary:hover {
            background: #e5ebdf;
            transform: translateY(-1px);
        }

        .button-success {
            background: #eaf6ed;
            border-color: #cfe9d7;
            color: #1c6b3f;
        }

        .button-success:hover {
            background: #dff1e4;
            transform: translateY(-1px);
        }

        .button-danger {
            background: #fff1f0;
            border-color: #e7b8b5;
            color: #b42318;
        }

        .button-danger:hover {
            background: #fde7e5;
            color: #912018;
            transform: translateY(-1px);
        }

        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .search-form input {
            width: min(100%, 340px);
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
            background: #fff;
            color: #1b2b22;
            font: inherit;
        }

        .search-form input:focus {
            outline: 2px solid #b9ddc3;
            border-color: #267447;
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

        .table-card {
            overflow: hidden;
            border: 1px solid #e2e8e0;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 42px rgba(36, 53, 43, 0.07);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
        }

        th, td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf1ed;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: linear-gradient(180deg, #f8fbf7 0%, #f1f7f2 100%);
            color: #28573a;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        td {
            color: #35443a;
            font-size: 14px;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background: #f9fbf9;
        }

        .product-name {
            color: #1d3b2d;
            font-weight: 700;
        }

        .product-image {
            display: inline-flex;
            width: 58px;
            height: 58px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
            background: #f7faf5;
            border: 1px solid #e7efe7;
            flex-shrink: 0;
        }

        .product-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-image span {
            color: #526157;
            font-size: 11px;
            text-align: center;
            line-height: 1.3;
            padding: 6px;
        }

        .status-pill {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 999px;
            background: #eef7f0;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #d9ebdc;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            padding: 38px 24px;
            border: 1px solid #e5e9e2;
            border-radius: 12px;
            background: #fff;
            color: #68746b;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 62px;
            height: 62px;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: #edf4e9;
            font-size: 28px;
        }

        .empty h2 {
            margin: 0 0 7px;
            color: #244b34;
            font-size: 21px;
        }

        .empty p {
            margin: 0;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            padding: 16px 18px 20px;
        }

        .pagination nav {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: 7px 11px;
            border-radius: 8px;
            border: 1px solid #dfe7e0;
            background: #fff;
            color: #2c5740;
            text-decoration: none;
            font-size: 14px;
        }

        .pagination .current {
            background: #267447;
            border-color: #267447;
            color: #fff;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .admin-layout {
                display: block;
            }

            .admin-topbar {
                flex-wrap: wrap;
                padding: 16px 20px;
            }

            .container {
                padding: 24px 16px 40px;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .actions-row {
                width: 100%;
                justify-content: space-between;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
            }

            .button,
            .button-secondary,
            .button-success,
            .button-danger {
                width: 100%;
            }

            .actions {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    @php
        $currentRouteName = request()->route()?->getName() ?? '';
        $isKaryawanRoute = str_starts_with($currentRouteName, 'karyawan.');
        $logoutRoute = $isKaryawanRoute ? route('karyawan.logout') : route('admin.logout');
        $productIndexRoute = $isKaryawanRoute ? route('karyawan.produk.index') : route('produk.index');
        $productCreateRoute = $isKaryawanRoute ? route('karyawan.produk.create') : route('produk.create');
        $productSearchRoute = $isKaryawanRoute ? route('karyawan.produk.index') : route('produk.index');
    @endphp

    <div class="admin-layout">
        @include('admin._sidebar')

        <div class="admin-main">
            <header class="admin-topbar">
                <h1>Kelola Produk</h1>

                <div class="admin-info">
                    <span>Login sebagai</span>
                    <strong>{{ auth()->user()->name }}</strong>

                    <form action="{{ $logoutRoute }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="container">
                <div class="toolbar">
                    <div>
                        <h2 class="page-title">Daftar Produk</h2>
                        <p class="subheading">Kelola produk beras, stok, dan harga secara rapi untuk kebutuhan admin.</p>
                    </div>

                    <div class="actions-row">
                        <a class="button" href="{{ $productCreateRoute }}">+ Tambah Produk</a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="notice" role="status">{{ session('success') }}</div>
                @endif

                @if ($errors->has('produk'))
                    <div class="error" role="alert">{{ $errors->first('produk') }}</div>
                @endif

                <form class="search-form" method="GET" action="{{ $productSearchRoute }}">
                    <input
                        type="search"
                        name="search"
                        value="{{ old('search', $search ?? '') }}"
                        placeholder="Cari nama, jenis, atau kualitas produk"
                        aria-label="Cari produk"
                    >
                    <button type="submit" class="button-secondary">Cari</button>
                    @if ($search ?? false)
                        <a href="{{ $productIndexRoute }}" class="button-secondary">Reset</a>
                    @endif
                </form>

                @if ($produks->isEmpty())
                    <div class="empty">
                        <div class="empty-icon" aria-hidden="true">🌾</div>
                        <h2>Belum Ada Produk</h2>
                        <p>Belum ada produk yang cocok dengan pencarian saat ini. Silakan tambahkan produk baru.</p>
                    </div>
                @else
                    <div class="table-card">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Produk</th>
                                        <th>Jenis Beras</th>
                                        <th>Kualitas</th>
                                        <th>Berat (kg)</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($produks as $produk)
                                        <tr>
                                            <td>{{ $loop->iteration + ($produks->firstItem() - 1) }}</td>
                                            <td>
                                                <div class="actions" style="justify-content:flex-start;">
                                                    <span class="product-image" aria-label="Foto {{ $produk->nama_produk }}">
                                                        @if ($produk->gambar)
                                                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="Foto {{ $produk->nama_produk }}">
                                                        @else
                                                            <span>Foto belum tersedia</span>
                                                        @endif
                                                    </span>
                                                    <span class="product-name">{{ $produk->nama_produk }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $produk->jenis_beras }}</td>
                                            <td>
                                                @if ($produk->kualitas)
                                                    <span class="status-pill">{{ $produk->kualitas }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ number_format($produk->berat_kg, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</td>
                                            <td>{{ number_format($produk->stok, 0, ',', '.') }}</td>
                                            <td>
                                                <div class="actions">
                                                    <a class="button-success" href="{{ $isKaryawanRoute ? route('karyawan.produk.edit', $produk->id) : route('produk.edit', $produk->id) }}">Edit</a>
                                                    <form action="{{ $isKaryawanRoute ? route('karyawan.produk.destroy', $produk->id) : route('produk.destroy', $produk->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ addslashes($produk->nama_produk) }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="button-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($produks->hasPages())
                            <div class="pagination">
                                {{ $produks->links('pagination::simple-bootstrap-4') }}
                            </div>
                        @endif
                    </div>
                @endif
            </main>
        </div>
    </div>
</body>
</html>
