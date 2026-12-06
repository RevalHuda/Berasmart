<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Karyawan Toko | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f4f7f5;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main { min-width: 0; flex: 1; }
        .admin-topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 17px 28px;
            border-bottom: 1px solid #e5ebe6;
            background: #fff;
        }
        .admin-topbar h1 {
            margin: 0;
            color: #24352b;
            font-size: 22px;
        }
        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #526157;
            font-size: 13px;
        }
        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 7px 12px;
            border: 1px solid #e7b8b5;
            border-radius: 8px;
            background: #fff1f0;
            color: #b42318;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .container { width: min(100%, 1200px); margin: 0 auto; padding: 32px 28px 48px; }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .page-title { margin: 0; color: #244b34; font-size: clamp(26px, 3vw, 32px); }
        .subtitle { margin: 6px 0 0; color: #68746b; }
        .actions-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .button,
        .button-secondary,
        .button-danger {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .button {
            background: #267447;
            color: white;
        }
        .button:hover { background: #1c5d38; }
        .button-secondary {
            background: #edf1eb;
            border-color: #dfe9e1;
            color: #35443a;
        }
        .button-danger {
            background: #fff1f0;
            border-color: #e7b8b5;
            color: #b42318;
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
            border-radius: 14px;
            background: white;
            box-shadow: 0 8px 24px rgba(36, 53, 43, 0.05);
        }
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 820px;
        }
        th, td {
            padding: 12px 13px;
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
        }
        tbody tr:hover { background: #fbfcfa; }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .link-button {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border: 1px solid #dfe9e1;
            border-radius: 7px;
            background: #edf1eb;
            color: #35443a;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        .link-button.danger {
            border-color: #e7b8b5;
            background: #fff1f0;
            color: #b42318;
        }
        .empty {
            margin: 0;
            padding: 20px;
            border-radius: 9px;
            background: #f7f8f4;
            color: #68746b;
            text-align: center;
        }
        .pagination { margin-top: 20px; }
        .pagination .links { display: flex; gap: 8px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border: 1px solid #dfe9e1;
            border-radius: 7px;
            background: white;
            color: #35443a;
            text-decoration: none;
        }
        .pagination span[aria-current="page"] {
            background: #267447;
            border-color: #267447;
            color: white;
        }
        @media (max-width: 700px) {
            .admin-layout { display: block; }
            .admin-topbar { flex-direction: column; align-items: flex-start; padding: 16px; }
            .container { padding: 20px 16px 28px; }
            .toolbar { align-items: flex-start; }
        }
    </style>
    @include('_design-system')
</head>
<body>
<div class="admin-layout">
    @include('admin._sidebar')

    <div class="admin-main">
        <header class="admin-topbar">
            <h1>Kelola Karyawan Toko</h1>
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
            <div class="toolbar">
                <div>
                    <h2 class="page-title">Daftar Karyawan</h2>
                    <p class="subtitle">Kelola akun karyawan toko yang dapat masuk ke dashboard operasional.</p>
                </div>
                <div class="actions-row">
                    <a href="{{ route('owner.dashboard') }}" class="button-secondary">Kembali ke Dashboard</a>
                    <a href="{{ route('karyawan.create') }}" class="button">+ Tambah Karyawan</a>
                </div>
            </div>

            @if (session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif

            @if ($karyawans->isEmpty())
                <div class="table-card">
                    <div class="empty">Belum ada akun karyawan toko yang terdaftar.</div>
                </div>
            @else
                <div class="table-card">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($karyawans as $karyawan)
                                    <tr>
                                        <td>{{ $karyawan->name }}</td>
                                        <td>{{ $karyawan->email }}</td>
                                        <td>{{ $karyawan->role }}</td>
                                        <td>
                                            <div class="actions">
                                                <a href="{{ route('karyawan.edit', $karyawan) }}" class="link-button">Edit</a>
                                                <form action="{{ route('karyawan.destroy', $karyawan) }}" method="POST" onsubmit="return confirm('Hapus akun karyawan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-button danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="pagination">
                {{ $karyawans->links() }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
