@extends('layouts.karyawan')

@section('title', 'Tambah Transaksi')
@section('page-title', 'Tambah Transaksi Penjualan')
@section('page-description', 'Catat produk dan pembayaran pelanggan di kasir.')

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
            width: min(100%, 1000px);
            margin: 0 auto;
            padding: 36px 28px 48px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 22px 24px;
            border: 1px solid #e6e8dd;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
            margin-bottom: 20px;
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
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .logout:hover {
            background: #fff1f0;
        }
        .card {
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e6e8dd;
            border-radius: 12px;
            box-shadow: 0 8px 22px rgba(36, 53, 43, 0.045);
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 20px;
        }
        .full { grid-column: 1 / -1; }
        .required { color: #b42318; }
        .help-text {
            display: block;
            margin-top: 5px;
            color: #68746b;
            font-size: 12px;
        }
        label {
            display: block;
            margin-bottom: 7px;
            color: #34483a;
            font-weight: 700;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
            font: inherit;
            color: #26352d;
            background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input:focus-visible, select:focus-visible {
            border-color: #267447;
            outline: 3px solid #2674472e;
            outline-offset: 1px;
        }
        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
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
        .btn-secondary {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 15px;
            border: 1px solid #dfe9e1;
            border-radius: 8px;
            background: #edf1eb;
            color: #35443a;
            text-decoration: none;
            font-weight: 700;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-secondary:hover {
            border-color: #c4d9c7;
            background: #e8f2e8;
        }
        .button:focus-visible, .btn-secondary:focus-visible, .logout:focus-visible {
            outline: 3px solid #78a987;
            outline-offset: 3px;
        }
        .error {
            margin-bottom: 20px;
            padding: 14px 16px;
            border: 1px solid #e7b8b5;
            border-radius: 9px;
            background: #fff1f0;
            color: #912018;
        }
        .error ul { margin: 0; padding-left: 20px; }
        @media (max-width: 640px) {
            .shell {
                padding: 20px 16px 32px;
            }
            .header {
                flex-direction: column;
                align-items: flex-start;
                padding: 19px;
            }
            .header form,
            .logout {
                width: 100%;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .card {
                padding: 18px;
            }
            .button-row {
                flex-direction: column;
            }
            .button-row .button,
            .button-row .btn-secondary {
                width: 100%;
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
        <div class="card">
            @if ($errors->any())
                <div class="error">
                    <strong>Periksa kembali input berikut:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('karyawan.transaksi.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="full">
                        <label for="produk_id">Produk <span class="required">*</span></label>
                        <select id="produk_id" name="produk_id" required>
                            <option value="">Pilih produk</option>
                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama_produk }} — Rp {{ number_format((float) $produk->harga, 0, ',', '.') }} (stok: {{ $produk->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jumlah">Jumlah <span class="required">*</span></label>
                        <input id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                    </div>

                    <div>
                        <label for="metode_pembayaran">Metode Pembayaran <span class="required">*</span></label>
                        <select id="metode_pembayaran" name="metode_pembayaran" required>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div>
                        <label for="uang_dibayar">Uang Dibayar (Rp) <span class="required">*</span></label>
                        <input id="uang_dibayar" type="number" step="0.01" min="0" name="uang_dibayar" value="{{ old('uang_dibayar') }}" required>
                        <span class="help-text">Masukkan jumlah uang yang diterima dari pelanggan.</span>
                    </div>

                    <div class="full">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input id="nama_pelanggan" type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Opsional">
                    </div>
                </div>

                <div class="button-row">
                    <button type="submit" class="button">Simpan Transaksi</button>
                    <a href="{{ route('karyawan.transaksi.index') }}" class="btn-secondary">Kembali ke Riwayat</a>
                </div>
            </form>
        </div>
    </main>
@endsection
