@push('styles')
    <style>
        .orders-page,
        .order-detail-page {
            width: min(100%, 1560px);
            margin: 0 auto;
            padding: 28px;
        }

        .orders-heading {
            margin-bottom: 20px;
        }

        .orders-heading h2 {
            margin: 0 0 6px;
            color: #174e35;
            font-size: clamp(24px, 2vw, 30px);
            line-height: 1.25;
        }

        .orders-heading p {
            margin: 0;
            color: #68746b;
        }

        .orders-panel,
        .order-panel {
            min-width: 0;
            margin-bottom: 20px;
            padding: 21px;
            border: 1px solid rgba(217, 227, 220, 0.9);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.05);
        }

        .orders-filters {
            display: grid;
            grid-template-columns: minmax(200px, 1.5fr) repeat(2, minmax(160px, 1fr)) auto auto;
            align-items: end;
            gap: 12px;
        }

        .orders-filters label {
            display: grid;
            gap: 6px;
            color: #526357;
            font-size: 12px;
            font-weight: 700;
        }

        .orders-filters input,
        .orders-filters select {
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            border: 1px solid #dce5db;
            border-radius: 9px;
            background: #fff;
            color: #26352d;
            font: inherit;
            font-size: 14px;
        }

        .orders-button,
        .orders-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: #267447;
            color: #fff;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .orders-button:hover,
        .orders-link:hover {
            background: #1c5d38;
            color: #fff;
        }

        .orders-link.secondary {
            border-color: #c4d9c7;
            background: #edf4e9;
            color: #267447;
        }

        .orders-link.secondary:hover {
            background: #e1eee0;
        }

        .orders-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e5ebe3;
            border-radius: 12px;
            background: #fff;
            scrollbar-color: #b7c8b7 #f2f4ee;
        }

        .orders-table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
        }

        .orders-table th,
        .orders-table td {
            padding: 12px 13px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
            text-align: left;
            vertical-align: top;
        }

        .orders-table th {
            background: #f2f7f2;
            color: #3d5445;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .orders-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .order-code {
            color: #1e5838;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .order-product-summary {
            max-width: 240px;
            color: #536258;
            overflow-wrap: anywhere;
        }

        .order-status {
            display: inline-flex;
            padding: 5px 9px;
            border: 1px solid #f0dca4;
            border-radius: 999px;
            background: #fff4d6;
            color: #805b00;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-status.paid {
            border-color: #c4d9c7;
            background: #eaf3e9;
            color: #267447;
        }

        .order-status.cancelled {
            border-color: #e8b9b5;
            background: #fff1f0;
            color: #8b2924;
        }

        .orders-empty {
            margin: 0;
            padding: 28px 18px;
            border: 1px dashed #d8dfd1;
            border-radius: 12px;
            background: #fbfcf8;
            color: #68746b;
            text-align: center;
        }

        .orders-pagination {
            margin-top: 18px;
        }

        .order-detail-title {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .order-detail-title h2 {
            margin: 0;
            color: #174e35;
            font-size: clamp(22px, 2vw, 28px);
            overflow-wrap: anywhere;
        }

        .order-meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .order-meta-item {
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #e5ebe3;
            border-radius: 11px;
            background: #fbfcfa;
        }

        .order-meta-label {
            display: block;
            margin-bottom: 5px;
            color: #68746b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .order-meta-value {
            color: #26352d;
            font-size: 14px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .order-section-title {
            margin: 22px 0 12px;
            color: #244b34;
            font-size: 18px;
        }

        .order-items-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .order-items-table th,
        .order-items-table td {
            padding: 12px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
            text-align: left;
        }

        .order-items-table th {
            background: #f2f7f2;
            color: #3d5445;
            font-size: 11px;
            text-transform: uppercase;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 12px;
            border-bottom: 1px solid #e7ece5;
            color: #435448;
            font-size: 14px;
        }

        .order-total-row:last-child {
            border-bottom: 0;
            color: #1d6540;
            font-size: 17px;
            font-weight: 800;
        }

        .order-location-link {
            color: #267447;
            font-weight: 700;
            text-decoration: none;
        }

        .order-location-link:hover {
            text-decoration: underline;
        }

        .order-note {
            margin: 0;
            padding: 14px;
            border-radius: 10px;
            background: #f7f9f5;
            color: #526357;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1100px) {
            .order-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .orders-page,
            .order-detail-page {
                padding: 20px 16px;
            }

            .orders-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 560px) {
            .orders-filters,
            .order-meta-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .orders-panel,
            .order-panel {
                padding: 16px;
            }

            .orders-filters .orders-button,
            .orders-filters .orders-link {
                width: 100%;
            }
        }
    </style>
@endpush

<section class="orders-page">
    <div class="orders-heading">
        <h2>Daftar Pesanan Pelanggan</h2>
        <p>Data pesanan dari checkout website, terpisah dari transaksi kasir.</p>
    </div>

    <section class="orders-panel" aria-label="Pencarian dan filter pesanan">
        <form class="orders-filters" method="GET" action="{{ route($indexRoute) }}">
            <label>
                Cari kode pesanan atau nama pelanggan
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Contoh: ORD-...">
            </label>
            <label>
                Status pesanan
                <select name="status">
                    <option value="">Semua status pesanan</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Status pembayaran
                <select name="payment_status">
                    <option value="">Semua status pembayaran</option>
                    @foreach ($paymentStatuses as $paymentStatus)
                        <option value="{{ $paymentStatus }}" @selected(($filters['payment_status'] ?? '') === $paymentStatus)>
                            {{ ucwords(str_replace('_', ' ', $paymentStatus)) }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button class="orders-button" type="submit">Terapkan</button>
            <a class="orders-link secondary" href="{{ route($indexRoute) }}">Reset</a>
        </form>
    </section>

    <section class="orders-panel" aria-label="Hasil pesanan pelanggan">
        @if ($pesanans->isEmpty())
            <p class="orders-empty">Tidak ada pesanan pelanggan yang sesuai dengan pencarian.</p>
        @else
            <div class="orders-table-wrap" role="region" aria-label="Tabel daftar pesanan" tabindex="0">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Kode Pesanan</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tanggal Pesanan</th>
                            <th scope="col">Produk</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Kemasan</th>
                            <th scope="col">Berat</th>
                            <th scope="col">Pembayaran</th>
                            <th scope="col">Status Pesanan</th>
                            <th scope="col">Status Pembayaran</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanans as $pesanan)
                            @php
                                $totalKemasan = $pesanan->items->sum('jumlah');
                                $totalBeratKg = $pesanan->items->sum(fn ($item) => $item->berat_kg * $item->jumlah);
                                $ringkasanProduk = $pesanan->items
                                    ->map(fn ($item) => $item->nama_produk.' x '.$item->jumlah)
                                    ->implode(', ');
                            @endphp
                            <tr>
                                <td><span class="order-code">{{ $pesanan->kode_pesanan }}</span></td>
                                <td>
                                    {{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}
                                    @if ($pesanan->pelanggan?->email)
                                        <br><span class="muted">{{ $pesanan->pelanggan->email }}</span>
                                    @endif
                                </td>
                                <td>{{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td><div class="order-product-summary">{{ $ringkasanProduk ?: 'Rincian produk tidak tersedia' }}</div></td>
                                <td>{{ $pesanan->items->count() }}</td>
                                <td>{{ number_format($totalKemasan, 0, ',', '.') }}</td>
                                <td>{{ number_format($totalBeratKg, 0, ',', '.') }} kg</td>
                                <td>Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="order-status {{ $pesanan->status === 'dibayar' ? 'paid' : ($pesanan->status === 'dibatalkan' ? 'cancelled' : '') }}">
                                        {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                                    </span>
                                </td>
                                <td>{{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}</td>
                                <td>
                                    <a class="orders-link secondary" href="{{ route($detailRoute, $pesanan) }}">Detail</a>
                                    <a class="orders-link" href="{{ route($printRoute, $pesanan) }}">Cetak</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="orders-pagination">{{ $pesanans->links() }}</div>
        @endif
    </section>
</section>
