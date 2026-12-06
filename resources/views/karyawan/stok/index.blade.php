@extends('layouts.karyawan')

@section('title', 'Stok Produk')
@section('page-title', 'Stok Produk')
@section('page-description', 'Pantau riwayat pergerakan stok toko.')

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
            margin-bottom: 16px;
        }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e5ebe6;
            border-radius: 12px;
            background: #ffffff;
        }
        table { width: 100%; min-width: 900px; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #edf0ed; text-align: left; }
        th {
            background: #f2f7f2;
            color: #3d5445;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .empty { padding: 18px; color: #68746b; }
        @media (max-width: 640px) { .header { flex-direction: column; align-items: flex-start; } }
    </style>
@endpush

@section('content')
    <main class="shell">
        <a href="{{ route('karyawan.dashboard') }}" class="back-link">← Kembali</a>

        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
                <div><strong>Stok dan Riwayat Pergerakan</strong></div>
                <a href="{{ route('karyawan.stok-masuk.create') }}" style="display:inline-flex; min-height:40px; align-items:center; justify-content:center; padding:9px 14px; border-radius:8px; background:#267447; color:#ffffff; text-decoration:none; font-weight:700;">+ Catat Stok Masuk</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Stok sebelum</th>
                            <th>Stok sesudah</th>
                            <th>Pengguna</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pergerakanStoks as $pergerakan)
                            <tr>
                                <td>{{ $pergerakan->created_at->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $pergerakan->produk?->nama_produk ?? 'Produk dihapus' }}</td>
                                <td>{{ $pergerakan->labelJenis() }}</td>
                                <td>{{ number_format($pergerakan->jumlah, 0, ',', '.') }}</td>
                                <td>{{ number_format($pergerakan->stok_sebelum, 0, ',', '.') }}</td>
                                <td>{{ number_format($pergerakan->stok_sesudah, 0, ',', '.') }}</td>
                                <td>{{ $pergerakan->pengguna?->name ?? 'Sistem / tidak tersedia' }}</td>
                                <td>{{ $pergerakan->keterangan ?? 'Tidak ada keterangan.' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">Belum ada riwayat pergerakan stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pergerakanStoks->hasPages())
                <div style="padding-top: 18px;">{{ $pergerakanStoks->links() }}</div>
            @endif
        </div>
    </main>
@endsection
