<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f7f5;
            color: #26352d;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main { min-width: 0; flex: 1; }
        .content { width: min(100%, 1440px); margin: 0 auto; padding: 28px; }
        .heading { margin-bottom: 20px; }
        .heading h1 { margin: 0 0 5px; color: #244b34; font-size: 28px; }
        .heading p { margin: 0; color: #68746b; }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e5e9e2;
            border-radius: 12px;
            background: white;
        }
        table { width: 100%; min-width: 980px; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #e5e9e2; text-align: left; vertical-align: top; }
        th { background: #edf3ed; color: #34483a; font-size: 13px; }
        td { font-size: 14px; }
        .empty { padding: 26px; color: #68746b; text-align: center; }
        .pagination { padding: 16px; }
        .pagination nav { display: flex; justify-content: center; }

        @media (max-width: 760px) {
            .admin-layout { display: block; }
            .content { padding: 20px 14px; }
            .heading h1 { font-size: 24px; }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <div class="admin-layout">
        @include('admin._sidebar')

        <main class="admin-main">
            <section class="content">
                <div class="heading">
                    <h1>Riwayat Pergerakan Stok</h1>
                    <p>Catatan stok awal, penyesuaian, barang masuk, penjualan, checkout, dan pembatalan.</p>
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
                                <th>Referensi / keterangan</th>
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
                                    <td>
                                        @if ($pergerakan->referensi_tipe)
                                            {{ $pergerakan->referensi_tipe }}
                                            @if ($pergerakan->referensi_id)
                                                #{{ $pergerakan->referensi_id }}
                                            @endif
                                            <br>
                                        @endif
                                        {{ $pergerakan->keterangan ?? 'Tidak ada keterangan.' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty" colspan="8">Belum ada riwayat pergerakan stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($pergerakanStoks->hasPages())
                        <div class="pagination">{{ $pergerakanStoks->links() }}</div>
                    @endif
                </div>
            </section>
        </main>
    </div>
</body>
</html>
