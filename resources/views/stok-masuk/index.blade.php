<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok Masuk | {{ config('app.name') }}</title>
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
            width: min(100%, 1440px);
            margin: 0 auto;
            padding: 32px 28px 48px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
            padding: 6px 0 0;
        }

        .page-heading h2 {
            margin: 0 0 5px;
            color: #244b34;
            font-size: clamp(26px, 3vw, 32px);
            line-height: 1.25;
        }

        .page-heading p {
            margin: 0;
            color: #68746b;
        }

        .button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: linear-gradient(135deg, #267447 0%, #1d5c3d 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 12px 22px rgba(38, 116, 71, 0.12);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .button:hover {
            background: linear-gradient(135deg, #205f3d 0%, #184a31 100%);
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(38, 116, 71, 0.14);
        }

        .success {
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid #c4d9c7;
            border-radius: 9px;
            background: #e1efe0;
            color: #267447;
        }

        .history-card {
            min-width: 0;
            padding: 18px;
            border: 1px solid #e5e9e2;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 18px 42px rgba(36, 53, 43, 0.07);
        }

        .table-heading {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin: 0 0 14px;
        }

        .table-heading h3 {
            margin: 0;
            color: #244b34;
            font-size: 18px;
        }

        .table-heading span {
            color: #68746b;
            font-size: 13px;
        }

        .table-wrap {
            width: 100%;
            min-width: 0;
            overflow-x: auto;
            border: 1px solid #e8ede8;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 13px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: linear-gradient(180deg, #f8fbf7 0%, #f1f7f2 100%);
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

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background: #f9fbf9;
        }

        .quantity {
            color: #185b3b;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            padding: 34px 20px;
            color: #68746b;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            width: 58px;
            height: 58px;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: #edf4e9;
            font-size: 27px;
        }

        .empty h3 {
            margin: 0 0 5px;
            color: #244b34;
            font-size: 19px;
        }

        .empty p {
            margin: 0 0 16px;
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

            .table-wrap {
                border-radius: 14px;
            }

            .history-card {
                padding: 14px;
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
                    <div>
                        <h2>Riwayat Stok Masuk</h2>
                        <p>Catatan penerimaan beras dari supplier dan penambahan stok produk.</p>
                    </div>
                    <a class="button" href="{{ route('stok-masuk.create') }}">+ Catat Stok Masuk</a>
                </div>

                @if (session('success'))
                    <div class="success" role="status">{{ session('success') }}</div>
                @endif

                <section class="history-card" aria-labelledby="history-title">
                    <div class="table-heading">
                        <h3 id="history-title">Catatan Penerimaan</h3>
                        @if ($stokMasuks->isNotEmpty())
                            <span>{{ $stokMasuks->count() }} catatan</span>
                        @endif
                    </div>

                    @if ($stokMasuks->isEmpty())
                        <div class="empty">
                            <div class="empty-icon" aria-hidden="true">📦</div>
                            <h3>Belum Ada Riwayat Stok Masuk</h3>
                            <p>Catatan penerimaan barang akan muncul di sini setelah stok masuk dicatat.</p>
                            <a class="button" href="{{ route('stok-masuk.create') }}">Catat Stok Masuk</a>
                        </div>
                    @else
                        <div class="table-wrap" role="region" aria-label="Riwayat stok masuk" tabindex="0">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Tanggal</th>
                                        <th>Nama Produk</th>
                                        <th>Supplier</th>
                                        <th>Jumlah</th>
                                        <th>Harga Beli/Kemasan</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stokMasuks as $stokMasuk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $stokMasuk->tanggal_masuk->format('d-m-Y') }}</td>
                                            <td>{{ $stokMasuk->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                            <td>{{ $stokMasuk->nama_supplier }}</td>
                                            <td class="quantity">{{ $stokMasuk->jumlah }} kemasan</td>
                                            <td>
                                                @if ($stokMasuk->harga_beli !== null)
                                                    Rp {{ number_format((float) $stokMasuk->harga_beli, 0, ',', '.') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>{{ $stokMasuk->catatan ?: '—' }}</td>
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
