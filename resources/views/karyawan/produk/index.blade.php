@extends('layouts.karyawan')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')
@section('page-description', 'Kelola produk dan pantau ketersediaan toko.')

@push('styles')
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f7f8f4;
            color: #24352b;
            font-family: Arial, sans-serif;
        }
        .shell {
            max-width: 1200px;
            margin: 32px auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 18px 22px;
            border: 1px solid #e3e9e1;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 10px 26px rgba(29,57,36,0.05);
            margin-bottom: 18px;
        }
        .title { margin: 0; font-size: 28px; }
        .logout {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border: 1px solid #e7b8b5;
            border-radius: 999px;
            background: #fff1f0;
            color: #a52219;
            font-weight: 700;
            cursor: pointer;
        }
        .card {
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e5ebe6;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(29,57,36,0.04);
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .search {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 420px;
        }
        .search input {
            width: 100%;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
        }
        .button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid #d7e3d9;
            border-radius: 8px;
            background: #edf5ed;
            color: #267447;
            text-decoration: none;
            font-weight: 700;
        }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e5ebe6;
            border-radius: 12px;
            background: #ffffff;
        }
        table { width: 100%; min-width: 760px; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #edf0ed; text-align: left; }
        th {
            background: #f2f7f2;
            color: #3d5445;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .empty { padding: 18px; color: #68746b; }
        @media (max-width: 640px) {
            .header { flex-direction: column; align-items: flex-start; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search { max-width: none; }
            .search form {
                display: grid;
                grid-template-columns: 1fr;
                width: 100%;
            }
            .button, .back-link {
                width: 100%;
            }
            .table-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            .table-actions > * {
                flex: 1 1 110px;
            }
            .table-actions a,
            .table-actions button {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <main class="shell">
        <a href="{{ route('karyawan.dashboard') }}" class="back-link" style="margin-bottom: 16px;">← Kembali</a>

        <div class="card">
            <div class="toolbar">
                <div class="search">
                    <form method="GET" action="{{ route('karyawan.produk.index') }}" style="display:flex; gap:10px; width:100%;">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari produk...">
                        <button type="submit" class="button">Cari</button>
                    </form>
                </div>

                <a href="{{ route('karyawan.produk.create') }}" class="button">+ Tambah Produk</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Jenis</th>
                            <th>Kualitas</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $produk)
                            <tr>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ $produk->jenis_beras }}</td>
                                <td>{{ $produk->kualitas ?: '-' }}</td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>{{ number_format($produk->stok, 0, ',', '.') }}</td>
                                <td>
                                    <div class="table-actions" style="display:flex; gap:8px; flex-wrap:wrap;">
                                        <a href="{{ route('karyawan.produk.edit', $produk) }}" style="display:inline-flex; min-height:32px; align-items:center; justify-content:center; padding:7px 10px; border-radius:8px; background:#edf1eb; color:#35443a; text-decoration:none; font-weight:700;">Edit</a>
                                        <form action="{{ route('karyawan.produk.destroy', $produk) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="display:inline-flex; min-height:32px; align-items:center; justify-content:center; padding:7px 10px; border:1px solid #e7b8b5; border-radius:8px; background:#fff1f0; color:#b42318; font-weight:700; cursor:pointer;">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($produks->hasPages())
                <div style="padding-top: 18px;">{{ $produks->links() }}</div>
            @endif
        </div>
    </main>
@endsection
