@extends('layouts.karyawan')

@section('title', 'Transaksi Penjualan')
@section('page-title', 'Transaksi Penjualan')
@section('page-description', 'Ringkasan dan riwayat penjualan kasir toko.')

@push('styles')
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f7f8f2;
            color: #24352b;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
        }
        .shell {
            width: min(100%, 1240px);
            margin: 0 auto;
            padding: 36px 28px 48px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 22px 24px;
            border: 1px solid #e6e8dd;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }
        .title {
            margin: 0;
            color: #1d5135;
            font-size: clamp(24px, 3vw, 30px);
            letter-spacing: -0.035em;
            line-height: 1.25;
        }
        .subtitle {
            margin: 7px 0 0;
            color: #68746b;
            font-size: 14px;
        }
        .logout {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border: 1px solid #e7b8b5;
            border-radius: 8px;
            background: #fff7f5;
            color: #a52219;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .logout:hover {
            background: #fff1f0;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin: 20px 0;
        }
        .card {
            padding: 22px;
            border: 1px solid #e6e8dd;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }
        .label {
            display: block;
            margin-bottom: 10px;
            color: #68746b;
            font-size: 13px;
            letter-spacing: 0.03em;
        }
        .value {
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 700;
            color: #185b3b;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 22px 0 14px;
            flex-wrap: wrap;
        }
        .section-heading {
            margin: 24px 0 12px;
        }
        .section-heading h2 {
            margin: 0;
            color: #244b34;
            font-size: 19px;
            letter-spacing: -0.02em;
        }
        .section-heading p {
            margin: 4px 0 0;
            color: #68746b;
            font-size: 13px;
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
            box-shadow: 0 5px 12px rgba(38, 116, 71, 0.16);
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        .button:hover {
            background: #1c5d38;
            box-shadow: 0 7px 16px rgba(38, 116, 71, 0.2);
            transform: translateY(-1px);
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid #d7e3d9;
            border-radius: 8px;
            background: #f1f3e7;
            color: #267447;
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .table-wrap {
            overflow-x: auto;
            background: #ffffff;
            border: 1px solid #e6e8dd;
            border-radius: 10px;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.035);
            scrollbar-color: #b7c8b7 #f2f4ee;
        }
        .table-wrap:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }
        table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 15px;
            border-bottom: 1px solid #edf0ed;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background: #f4f5ec;
            color: #3d5445;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            white-space: nowrap;
        }
        tbody tr:last-child td {
            border-bottom: 0;
        }
        tbody tr:hover {
            background: #fafbf6;
        }
        td:first-child {
            color: #244b34;
            font-weight: 700;
        }
        td:nth-child(6),
        .amount {
            color: #1d6540;
            font-weight: 700;
            white-space: nowrap;
        }
        .payment-method {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid #c4d9c7;
            border-radius: 999px;
            background: #f0f4e9;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .status {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border: 1px solid #e8ddb7;
            border-radius: 999px;
            background: #fbf5df;
            color: #785f16;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .status-paid {
            border-color: #c4d9c7;
            background: #eaf3e9;
            color: #267447;
        }
        .status-cancelled {
            border-color: #e8b9b5;
            background: #fff1f0;
            color: #8b2924;
        }
        .table-panel {
            min-width: 0;
            padding: 19px;
            border: 1px solid #e6e8dd;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }
        .empty {
            padding: 20px;
            color: #68746b;
            text-align: center;
        }
        .empty {
            padding: 18px;
            color: #68746b;
        }
        .button:focus-visible,
        .back-link:focus-visible,
        .logout:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }
        @media (max-width: 640px) {
            .shell {
                padding: 20px 16px 32px;
            }
            .topbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 19px;
            }
            .topbar form,
            .logout {
                width: 100%;
            }
            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .card {
                padding: 18px;
            }
            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }
            .toolbar .button {
                width: 100%;
            }
            .table-panel {
                padding: 14px;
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
@endpush

@section('content')
    <main class="shell">
        <section class="summary-grid">
            <div class="card">
                <span class="label">Penjualan tercatat (kasir + pesanan dibayar)</span>
                <span class="value">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="card">
                <span class="label">Transaksi tercatat (kasir + pesanan dibayar)</span>
                <span class="value">{{ number_format($jumlahTransaksi ?? 0, 0, ',', '.') }}</span>
            </div>
        </section>

        <a href="{{ route('karyawan.dashboard') }}" class="back-link">← Kembali</a>

        <div class="toolbar">
            <div>
                <strong>Transaksi Kasir</strong>
                <div class="subtitle">Penjualan yang dicatat langsung melalui kasir.</div>
            </div>
            <a href="{{ route('karyawan.transaksi.create') }}" class="button">+ Tambah Transaksi</a>
        </div>

        <div class="table-panel">
            <div class="table-wrap" role="region" aria-label="Riwayat transaksi kasir" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Produk</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Harga Satuan</th>
                            <th scope="col">Total</th>
                            <th scope="col">Dibayar</th>
                            <th scope="col">Metode</th>
                            <th scope="col">Waktu</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $transaksi)
                            <tr>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>{{ $transaksi->nama_pelanggan ?: 'Pelanggan umum' }}</td>
                                <td>{{ $transaksi->produk?->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                <td>{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                                <td class="amount">Rp {{ number_format((float) $transaksi->harga_satuan, 0, ',', '.') }}</td>
                                <td class="amount">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</td>
                                <td class="amount">Rp {{ number_format((float) $transaksi->uang_dibayar, 0, ',', '.') }}</td>
                                <td><span class="payment-method">{{ $transaksi->metode_pembayaran }}</span></td>
                                <td>{{ $transaksi->tanggal_transaksi?->format('d-m-Y H:i') ?? '-' }}</td>
                                <td>
                                    <a class="button" href="{{ route('karyawan.transaksi.cetak', $transaksi) }}"
                                        aria-label="Cetak bukti transaksi {{ $transaksi->kode_transaksi }}">Cetak</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="empty">Belum ada transaksi kasir untuk ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <section aria-labelledby="customer-orders-heading">
            <div class="section-heading">
                <h2 id="customer-orders-heading">Pesanan Pelanggan</h2>
                <p>Pesanan online tampil dengan status pembayaran terkini. Hanya pesanan dibayar yang masuk ke ringkasan penjualan.</p>
            </div>

            <div class="table-panel">
                <div class="table-wrap" role="region" aria-label="Daftar pesanan pelanggan" tabindex="0">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Nomor Pesanan</th>
                                <th scope="col">Pelanggan</th>
                                <th scope="col">Produk</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status Pesanan</th>
                                <th scope="col">Status Pembayaran</th>
                                <th scope="col">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesanansPelanggan as $pesanan)
                                <tr>
                                    <td><strong>{{ $pesanan->kode_pesanan }}</strong></td>
                                    <td>{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</td>
                                    <td>{{ $pesanan->items->map(fn ($item) => $item->nama_produk)->implode(', ') ?: 'Rincian produk tidak tersedia' }}</td>
                                    <td>{{ number_format($pesanan->items->sum('jumlah'), 0, ',', '.') }} kemasan</td>
                                    <td class="amount">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="status {{ $pesanan->status === 'dibayar' ? 'status-paid' : ($pesanan->status === 'dibatalkan' ? 'status-cancelled' : '') }}">
                                            {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}</td>
                                    <td>{{ ($pesanan->paid_at ?? $pesanan->created_at)->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">Belum ada pesanan pelanggan untuk ditampilkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
@endsection
