@extends('layouts.karyawan')

@section('title', 'Dashboard Karyawan Toko')
@section('page-title', 'Ruang kerja operasional')
@section('page-description', 'Pesanan, transaksi, dan persediaan toko dalam satu tampilan.')

@push('styles')
    <style>
        .employee-workspace {
            width: min(100%, 1500px);
            margin: 0 auto;
            padding: 26px clamp(16px, 2.8vw, 36px) 44px;
        }

        .employee-welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 18px;
            padding: 22px 24px;
            border: 1px solid #d5e5d7;
            border-radius: 14px;
            background: #eaf3e9;
        }

        .employee-kicker {
            color: #63806b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .employee-welcome h2 {
            margin: 5px 0;
            color: #183e2b;
            font-size: clamp(24px, 2.6vw, 34px);
            letter-spacing: -0.04em;
            line-height: 1.15;
        }

        .employee-welcome p {
            margin: 0;
            color: #617267;
            font-size: 13px;
        }

        .employee-welcome-copy {
            min-width: 0;
        }

        .employee-primary-action {
            display: inline-flex;
            min-height: 46px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid #15583a;
            border-radius: 9px;
            background: #15583a;
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 6px 14px rgba(21, 88, 58, 0.14);
            transition: background-color 150ms ease, transform 150ms ease, box-shadow 150ms ease;
        }

        .employee-primary-action:hover {
            transform: translateY(-1px);
            border-color: #10472e;
            background: #10472e;
            color: #ffffff;
            box-shadow: 0 9px 18px rgba(21, 88, 58, 0.2);
        }

        .employee-primary-action span {
            font-size: 19px;
            line-height: 1;
        }

        .employee-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .employee-stat {
            display: grid;
            min-width: 0;
            grid-template-columns: auto minmax(0, 1fr);
            align-items: center;
            gap: 4px 11px;
            padding: 15px 16px;
            border: 1px solid #e1e9e1;
            border-radius: 12px;
            background: #ffffff;
        }

        .employee-stat-icon {
            display: grid;
            width: 36px;
            height: 36px;
            grid-row: 1 / span 2;
            place-items: center;
            border-radius: 9px;
            background: #f0f6ef;
            color: #286344;
            font-size: 14px;
            font-weight: 800;
        }

        .employee-stat-label {
            color: #718076;
            font-size: 11px;
            font-weight: 650;
        }

        .employee-stat strong {
            color: #193d2b;
            font-size: clamp(18px, 1.9vw, 24px);
            letter-spacing: -0.035em;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .employee-work-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(275px, 0.75fr);
            align-items: start;
            gap: 16px;
        }

        .employee-main-column,
        .employee-side-column {
            display: grid;
            min-width: 0;
            align-content: start;
            gap: 16px;
        }

        .employee-panel {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e1e9e1;
            border-radius: 13px;
            background: #ffffff;
            box-shadow: 0 7px 20px rgba(27, 55, 39, 0.04);
        }

        .employee-panel-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 17px 19px 14px;
            border-bottom: 1px solid #edf1ec;
        }

        .employee-panel-heading h3 {
            margin: 4px 0 0;
            color: #1b3f2d;
            font-size: 17px;
            letter-spacing: -0.025em;
        }

        .employee-panel-heading p {
            margin: 4px 0 0;
            color: #7a867d;
            font-size: 11px;
        }

        .employee-count {
            display: inline-flex;
            min-width: 30px;
            min-height: 28px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            padding: 4px 8px;
            border: 1px solid #eddcb3;
            border-radius: 999px;
            background: #fbf5e5;
            color: #795f17;
            font-size: 12px;
            font-weight: 800;
        }

        .employee-count-clear {
            border-color: #d3e6d5;
            background: #eff7ee;
            color: #286344;
        }

        .employee-queue-list,
        .employee-order-list,
        .employee-transaction-list {
            display: grid;
            padding: 0 19px;
        }

        .employee-queue-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 6px 12px;
            padding: 14px 0;
            border-bottom: 1px solid #edf1ec;
        }

        .employee-queue-item:last-child,
        .employee-order-item:last-child,
        .employee-transaction-item:last-child {
            border-bottom: 0;
        }

        .employee-order-code {
            color: #23583a;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .employee-order-customer {
            margin-top: 3px;
            color: #79867d;
            font-size: 11px;
        }

        .employee-order-total {
            color: #213f2e;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .employee-order-meta {
            display: flex;
            grid-column: 1 / -1;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: #8a958c;
            font-size: 10px;
        }

        .employee-status {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            padding: 4px 8px;
            border: 1px solid #e7dfc3;
            border-radius: 999px;
            background: #faf6e9;
            color: #76611d;
            font-size: 10px;
            font-weight: 750;
        }

        .employee-status-paid {
            border-color: #d3e6d5;
            background: #eff7ee;
            color: #276344;
        }

        .employee-status-cancelled {
            border-color: #efd5d2;
            background: #fff4f2;
            color: #a33a32;
        }

        .employee-item-action {
            display: inline-flex;
            min-height: 32px;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border: 1px solid #d3e1d3;
            border-radius: 7px;
            background: #f4f8f3;
            color: #286344;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
        }

        .employee-item-action:hover {
            border-color: #a9c5ad;
            background: #eaf3e9;
        }

        .employee-panel-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 19px;
            border-top: 1px solid #edf1ec;
            background: #fbfcfa;
        }

        .employee-panel-footer a {
            color: #286344;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
        }

        .employee-queue-note {
            margin: 0;
            padding: 15px 0;
            color: #748177;
            font-size: 12px;
        }

        .employee-quick-actions {
            display: grid;
            gap: 8px;
            padding: 14px 16px 16px;
        }

        .employee-quick-actions a {
            display: flex;
            min-height: 43px;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 11px;
            border: 1px solid #e2e9e1;
            border-radius: 8px;
            background: #f8faf7;
            color: #345742;
            font-size: 11px;
            font-weight: 750;
            text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease;
        }

        .employee-quick-actions a:hover {
            border-color: #bad1bd;
            background: #f0f6ef;
        }

        .employee-quick-actions a:first-child {
            border-color: #d0e1d1;
            background: #eef6ed;
            color: #1d5b3b;
        }

        .employee-transaction-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 4px 10px;
            padding: 13px 0;
            border-bottom: 1px solid #edf1ec;
        }

        .employee-transaction-product {
            color: #3b5042;
            font-size: 11px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .employee-transaction-amount {
            color: #23583a;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .employee-transaction-meta {
            color: #879188;
            font-size: 10px;
        }

        .employee-stock-summary {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            align-items: center;
            gap: 12px;
            padding: 17px 19px;
        }

        .employee-stock-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border-radius: 10px;
            background: #eff5ed;
            color: #276344;
            font-size: 18px;
        }

        .employee-stock-summary strong {
            display: block;
            color: #1a402d;
            font-size: 22px;
            letter-spacing: -0.04em;
            line-height: 1.1;
        }

        .employee-stock-summary span {
            color: #7b887e;
            font-size: 10px;
        }

        .employee-empty {
            margin: 0;
            padding: 15px 0;
            color: #7b887e;
            font-size: 12px;
        }

        @media (max-width: 1050px) {
            .employee-work-grid {
                grid-template-columns: minmax(0, 1.2fr) minmax(240px, 0.8fr);
            }

            .employee-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .employee-workspace {
                padding: 18px 14px 32px;
            }

            .employee-work-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .employee-welcome {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
                padding: 19px;
            }

            .employee-primary-action {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .employee-stats {
                gap: 8px;
            }

            .employee-stat {
                grid-template-columns: minmax(0, 1fr);
                align-items: start;
                gap: 6px;
                padding: 12px;
            }

            .employee-stat-icon {
                width: 30px;
                height: 30px;
                grid-row: auto;
            }

            .employee-stat strong {
                font-size: 18px;
            }

            .employee-panel-heading {
                padding-right: 14px;
                padding-left: 14px;
            }

            .employee-queue-list,
            .employee-order-list,
            .employee-transaction-list {
                padding-right: 14px;
                padding-left: 14px;
            }

            .employee-panel-footer {
                padding-right: 14px;
                padding-left: 14px;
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
    @php
        $pesananMenungguPembayaran = $pesananTerbaru->where('status', 'menunggu_pembayaran');
    @endphp

    <main class="employee-workspace">
        <section class="employee-welcome">
            <div class="employee-welcome-copy">
                <span class="employee-kicker">Shift operasional · {{ now()->translatedFormat('l, d F Y') }}</span>
                <h2>Selamat bertugas, {{ $karyawan->name }}.</h2>
                <p>Mulai dari pesanan yang perlu ditinjau, lalu lanjutkan pekerjaan kasir dan persediaan.</p>
            </div>
            <a class="employee-primary-action" href="{{ route('karyawan.transaksi.create') }}"><span aria-hidden="true">＋</span> Catat transaksi penjualan</a>
        </section>

        <section class="employee-stats" aria-label="Ringkasan kerja hari ini">
            <article class="employee-stat">
                <span class="employee-stat-icon" aria-hidden="true">↗</span>
                <span class="employee-stat-label">Transaksi hari ini</span>
                <strong>{{ number_format($totalTransaksiHariIni, 0, ',', '.') }}</strong>
            </article>
            <article class="employee-stat">
                <span class="employee-stat-icon" aria-hidden="true">Rp</span>
                <span class="employee-stat-label">Penjualan hari ini</span>
                <strong>Rp {{ number_format((float) $totalPenjualanHariIni, 0, ',', '.') }}</strong>
            </article>
            <article class="employee-stat">
                <span class="employee-stat-icon" aria-hidden="true">!</span>
                <span class="employee-stat-label">Pesanan menunggu</span>
                <strong>{{ number_format($jumlahPesananPerluDiproses, 0, ',', '.') }}</strong>
            </article>
            <article class="employee-stat">
                <span class="employee-stat-icon" aria-hidden="true">▧</span>
                <span class="employee-stat-label">Produk Tersedia</span>
                <strong>{{ number_format($jumlahProdukTersedia, 0, ',', '.') }}</strong>
            </article>
        </section>

        <div class="employee-work-grid">
            <div class="employee-main-column">
                <section class="employee-panel">
                    <header class="employee-panel-heading">
                        <div>
                            <span class="employee-kicker">Perlu ditinjau</span>
                            <h3>Antrian pesanan</h3>
                            <p>Pesanan terbaru dengan status menunggu pembayaran.</p>
                        </div>
                        <span class="employee-count {{ $jumlahPesananPerluDiproses === 0 ? 'employee-count-clear' : '' }}">{{ number_format($jumlahPesananPerluDiproses, 0, ',', '.') }}</span>
                    </header>
                    <div class="employee-queue-list">
                        @forelse ($pesananMenungguPembayaran as $pesanan)
                            <article class="employee-queue-item">
                                <div>
                                    <a class="employee-order-code" href="{{ route('karyawan.pesanan.show', $pesanan) }}">{{ $pesanan->kode_pesanan }}</a>
                                    <div class="employee-order-customer">{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</div>
                                </div>
                                <strong class="employee-order-total">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</strong>
                                <div class="employee-order-meta">
                                    <time>{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }}</time>
                                    <a class="employee-item-action" href="{{ route('karyawan.pesanan.show', $pesanan) }}">Tinjau pesanan</a>
                                </div>
                            </article>
                        @empty
                            @if ($jumlahPesananPerluDiproses > 0)
                                <p class="employee-queue-note">Ada {{ number_format($jumlahPesananPerluDiproses, 0, ',', '.') }} pesanan menunggu. Buka daftar pesanan untuk melihat semuanya.</p>
                            @else
                                <p class="employee-queue-note">Tidak ada pesanan menunggu pembayaran saat ini.</p>
                            @endif
                        @endforelse
                    </div>
                    <footer class="employee-panel-footer">
                        <a href="{{ route('karyawan.pesanan.index') }}">Buka seluruh pesanan <span aria-hidden="true">→</span></a>
                    </footer>
                </section>

                <section class="employee-panel">
                    <header class="employee-panel-heading">
                        <div>
                            <span class="employee-kicker">Aktivitas pesanan</span>
                            <h3>Pesanan terbaru</h3>
                            <p>Lima pesanan terakhir tanpa memandang status.</p>
                        </div>
                    </header>
                    <div class="employee-order-list">
                        @forelse ($pesananTerbaru as $pesanan)
                            <article class="employee-queue-item">
                                <div>
                                    <a class="employee-order-code" href="{{ route('karyawan.pesanan.show', $pesanan) }}">{{ $pesanan->kode_pesanan }}</a>
                                    <div class="employee-order-customer">{{ $pesanan->pelanggan?->name ?? 'Pelanggan tidak tersedia' }}</div>
                                </div>
                                <strong class="employee-order-total">Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</strong>
                                <div class="employee-order-meta">
                                    <span class="employee-status {{ $pesanan->status === 'dibayar' ? 'employee-status-paid' : ($pesanan->status === 'dibatalkan' ? 'employee-status-cancelled' : '') }}">{{ ucwords(str_replace('_', ' ', $pesanan->status)) }}</span>
                                    <time>{{ $pesanan->created_at?->format('d M Y, H:i') ?? '-' }}</time>
                                    <a class="employee-item-action" href="{{ route('karyawan.pesanan.show', $pesanan) }}">Detail</a>
                                </div>
                            </article>
                        @empty
                            <p class="employee-empty">Belum ada pesanan pelanggan.</p>
                        @endforelse
                    </div>
                    <footer class="employee-panel-footer">
                        <a href="{{ route('karyawan.pesanan.index') }}">Lihat daftar pesanan <span aria-hidden="true">→</span></a>
                    </footer>
                </section>
            </div>

            <aside class="employee-side-column">
                <section class="employee-panel">
                    <header class="employee-panel-heading">
                        <div>
                            <span class="employee-kicker">Aksi cepat</span>
                            <h3>Menu pekerjaan</h3>
                            <p>Pintasan ke aktivitas operasional.</p>
                        </div>
                    </header>
                    <nav class="employee-quick-actions" aria-label="Aksi cepat karyawan">
                        <a href="{{ route('karyawan.transaksi.create') }}">Catat transaksi penjualan <span aria-hidden="true">＋</span></a>
                        <a href="{{ route('karyawan.transaksi.index') }}">Riwayat transaksi <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.pesanan.index') }}">Pesanan pelanggan <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.produk.index') }}">Data produk <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.stok.index') }}">Stok produk <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.stok-masuk.create') }}">Catat stok masuk <span aria-hidden="true">＋</span></a>
                    </nav>
                </section>

                <section class="employee-panel">
                    <header class="employee-panel-heading">
                        <div>
                            <span class="employee-kicker">Persediaan</span>
                            <h3>Ketersediaan produk</h3>
                            <p>Produk yang saat ini memiliki stok lebih dari nol.</p>
                        </div>
                    </header>
                    <div class="employee-stock-summary">
                        <span class="employee-stock-icon" aria-hidden="true">▤</span>
                        <div>
                            <strong>{{ number_format($jumlahProdukTersedia, 0, ',', '.') }}</strong>
                            <span>produk tersedia</span>
                        </div>
                    </div>
                    <footer class="employee-panel-footer">
                        <a href="{{ route('karyawan.stok.index') }}">Periksa stok produk <span aria-hidden="true">→</span></a>
                        <a href="{{ route('karyawan.stok-masuk.index') }}">Riwayat stok masuk</a>
                    </footer>
                </section>

                <section class="employee-panel">
                    <header class="employee-panel-heading">
                        <div>
                            <span class="employee-kicker">Kasir</span>
                            <h3>Riwayat Transaksi Terbaru</h3>
                            <p>Lima transaksi kasir terakhir.</p>
                        </div>
                    </header>
                    <div class="employee-transaction-list">
                        @forelse ($transaksiTerbaru as $transaksi)
                            <article class="employee-transaction-item">
                                <span class="employee-transaction-product">{{ $transaksi->produk?->nama_produk ?? 'Produk tidak tersedia' }}</span>
                                <strong class="employee-transaction-amount">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</strong>
                                <span class="employee-transaction-meta">{{ $transaksi->kode_transaksi }} · {{ $transaksi->tanggal_transaksi?->format('d M, H:i') ?? '-' }}</span>
                                <span class="employee-transaction-meta">{{ number_format($transaksi->jumlah, 0, ',', '.') }} kemasan</span>
                            </article>
                        @empty
                            <p class="employee-empty">Belum ada transaksi kasir untuk ditampilkan.</p>
                        @endforelse
                    </div>
                    <footer class="employee-panel-footer">
                        <a href="{{ route('karyawan.transaksi.index') }}">Lihat semua transaksi <span aria-hidden="true">→</span></a>
                    </footer>
                </section>
            </aside>
        </div>
    </main>
@endsection
