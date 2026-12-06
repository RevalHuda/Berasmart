@push('styles')
    <style>
        .orders-page,
        .order-detail-page {
            width: min(100%, 1560px);
            margin: 0 auto;
            padding: 28px;
        }

        .orders-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border: 1px solid #c4d9c7;
            border-radius: 9px;
            background: #edf4e9;
            color: #267447;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .orders-link:hover {
            background: #e1eee0;
        }

        .order-panel {
            min-width: 0;
            margin-bottom: 20px;
            padding: 22px;
            border: 1px solid rgba(217, 227, 220, 0.9);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.05);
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

        .order-status {
            display: inline-flex;
            padding: 5px 9px;
            border: 1px solid #f0dca4;
            border-radius: 999px;
            background: #fff4d6;
            color: #805b00;
            font-size: 11px;
            font-weight: 700;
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

        .order-section-title {
            margin: 24px 0 12px;
            color: #244b34;
            font-size: 19px;
        }

        .order-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e5ebe3;
            border-radius: 12px;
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
            vertical-align: top;
        }

        .order-items-table th {
            background: #f2f7f2;
            color: #3d5445;
            font-size: 11px;
            text-transform: uppercase;
        }

        .order-items-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px;
            border-bottom: 1px solid #e7ece5;
            color: #435448;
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
            overflow-wrap: anywhere;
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

        @media (max-width: 1050px) {
            .order-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .order-detail-page {
                padding: 20px 16px;
            }
        }

        @media (max-width: 560px) {
            .order-meta-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .order-panel {
                padding: 16px;
            }
        }
    </style>
@endpush

@php
    $totalJenisProduk = $pesanan->items->count();
    $totalKemasan = $pesanan->items->sum('jumlah');
    $totalBeratKg = $pesanan->items->sum(fn ($item) => $item->berat_kg * $item->jumlah);
    $hasDeliveryLocation = filled($pesanan->alamat_pengiriman)
        && filled($pesanan->latitude_pengiriman)
        && filled($pesanan->longitude_pengiriman);
    $mapLatitude = $hasDeliveryLocation ? number_format((float) $pesanan->latitude_pengiriman, 7, '.', '') : null;
    $mapLongitude = $hasDeliveryLocation ? number_format((float) $pesanan->longitude_pengiriman, 7, '.', '') : null;
@endphp

<main class="order-detail-page">
    <section class="order-panel">
        <div class="order-detail-title">
            <h2>Pesanan {{ $pesanan->kode_pesanan }}</h2>
            <div class="whatsapp-actions">
                @forelse ($whatsappLinks as $whatsappLink)
                    <a
                        class="notification-action"
                        href="{{ $whatsappLink['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >Kirim WhatsApp ({{ $whatsappLink['label'] }})</a>
                @empty
                    <p class="whatsapp-unconfigured">
                        Nomor WhatsApp belum diatur pada konfigurasi aplikasi.
                        Atur {{ auth()->user()->isOwner() ? 'WHATSAPP_OWNER_NUMBER' : 'WHATSAPP_KARYAWAN_NUMBERS' }}.
                    </p>
                @endforelse
                <a class="orders-link" href="{{ route($indexRoute) }}">Kembali ke Daftar Pesanan</a>
            </div>
        </div>

        <div class="order-meta-grid">
            <div class="order-meta-item">
                <span class="order-meta-label">Tanggal pemesanan</span>
                <div class="order-meta-value">{{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Nama pelanggan</span>
                <div class="order-meta-value">{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Email pelanggan</span>
                <div class="order-meta-value">{{ $pesanan->pelanggan?->email ?? 'Tidak tersedia' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Status pesanan</span>
                <div class="order-meta-value">
                    <span class="order-status {{ $pesanan->status === 'dibayar' ? 'paid' : ($pesanan->status === 'dibatalkan' ? 'cancelled' : '') }}">
                        {{ ucwords(str_replace('_', ' ', $pesanan->status)) }}
                    </span>
                </div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Status pembayaran</span>
                <div class="order-meta-value">
                    <span class="order-status {{ $pesanan->payment_status === 'settlement' ? 'paid' : '' }}">
                        {{ $pesanan->payment_status ? ucwords(str_replace('_', ' ', $pesanan->payment_status)) : 'Belum dimulai' }}
                    </span>
                </div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Jumlah jenis produk</span>
                <div class="order-meta-value">{{ number_format($totalJenisProduk, 0, ',', '.') }} jenis</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Total kemasan</span>
                <div class="order-meta-value">{{ number_format($totalKemasan, 0, ',', '.') }} kemasan</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Total berat</span>
                <div class="order-meta-value">{{ number_format($totalBeratKg, 0, ',', '.') }} kg</div>
            </div>
        </div>

        <h3 class="order-section-title">Rincian Produk</h3>
        <div class="order-table-wrap">
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th scope="col">Produk</th>
                        <th scope="col">Berat/Kemasan</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Harga Satuan</th>
                        <th scope="col">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan->items as $item)
                        <tr>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ number_format($item->berat_kg, 0, ',', '.') }} kg</td>
                            <td>{{ number_format($item->jumlah, 0, ',', '.') }} kemasan</td>
                            <td>Rp {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada item pada pesanan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="order-total-row"><span>Total jenis produk</span><strong>{{ number_format($totalJenisProduk, 0, ',', '.') }}</strong></div>
        <div class="order-total-row"><span>Total kemasan</span><strong>{{ number_format($totalKemasan, 0, ',', '.') }}</strong></div>
        <div class="order-total-row"><span>Total berat</span><strong>{{ number_format($totalBeratKg, 0, ',', '.') }} kg</strong></div>
        <div class="order-total-row"><span>Total pembayaran</span><strong>Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</strong></div>

        <h3 class="order-section-title">Informasi Pengiriman</h3>
        @if ($hasDeliveryLocation)
            <div class="order-meta-grid">
                <div class="order-meta-item">
                    <span class="order-meta-label">Alamat atau petunjuk lokasi</span>
                    <div class="order-meta-value">{{ $pesanan->alamat_pengiriman }}</div>
                </div>
                <div class="order-meta-item">
                    <span class="order-meta-label">Latitude dan longitude</span>
                    <div class="order-meta-value">{{ $mapLatitude }}, {{ $mapLongitude }}</div>
                </div>
                <div class="order-meta-item">
                    <span class="order-meta-label">Jarak pengiriman</span>
                    <div class="order-meta-value">
                        {{ $pesanan->jarak_pengiriman_meter !== null
                            ? number_format((float) $pesanan->jarak_pengiriman_meter / 1000, 2, ',', '.').' km'
                            : '-' }}
                    </div>
                </div>
            </div>
            <p>
                <a
                    class="order-location-link"
                    href="https://www.openstreetmap.org/?mlat={{ $mapLatitude }}&amp;mlon={{ $mapLongitude }}#map=16/{{ $mapLatitude }}/{{ $mapLongitude }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >Lihat Lokasi di OpenStreetMap</a>
            </p>
        @else
            <p class="order-note">Informasi lokasi pengiriman tidak tersedia</p>
        @endif

        <h3 class="order-section-title">Informasi Pembayaran Midtrans</h3>
        <div class="order-meta-grid">
            <div class="order-meta-item">
                <span class="order-meta-label">Metode pembayaran</span>
                <div class="order-meta-value">{{ $pesanan->payment_type ? strtoupper(str_replace('_', ' ', $pesanan->payment_type)) : 'Belum tersedia' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">ID pesanan Midtrans</span>
                <div class="order-meta-value">{{ $pesanan->midtrans_order_id ?: 'Belum tersedia' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">ID transaksi Midtrans</span>
                <div class="order-meta-value">{{ $pesanan->midtrans_transaction_id ?: 'Belum tersedia' }}</div>
            </div>
            <div class="order-meta-item">
                <span class="order-meta-label">Waktu pembayaran</span>
                <div class="order-meta-value">{{ $pesanan->paid_at?->format('d/m/Y H:i') ?? 'Belum dibayar' }}</div>
            </div>
        </div>

        @if (filled($pesanan->catatan))
            <h3 class="order-section-title">Catatan Pesanan</h3>
            <p class="order-note">{{ $pesanan->catatan }}</p>
        @endif
    </section>
</main>
