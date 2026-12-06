@extends('layouts.karyawan')

@section('title', 'Catat Stok Masuk')
@section('page-title', 'Catat Stok Masuk')
@section('page-description', 'Tambahkan penerimaan produk ke persediaan.')

@push('styles')
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f7f8f4; color: #24352b; font-family: Arial, sans-serif; }
        .shell { max-width: 900px; margin: 32px auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 18px 22px; border: 1px solid #e3e9e1; border-radius: 16px; background: #ffffff; box-shadow: 0 10px 26px rgba(29,57,36,0.05); margin-bottom: 18px; }
        .title { margin:0; font-size: 28px; }
        .logout { display:inline-flex; min-height:38px; align-items:center; justify-content:center; padding:8px 14px; border:1px solid #e7b8b5; border-radius:999px; background:#fff1f0; color:#a52219; font-weight:700; cursor:pointer; }
        .card { padding:22px; background:#fff; border:1px solid #e5ebe6; border-radius:12px; box-shadow:0 8px 24px rgba(29,57,36,0.04); }
        .form-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:18px 20px; }
        .full { grid-column: 1 / -1; }
        label { display:block; margin-bottom:7px; color:#34483a; font-weight:700; }
        input, select, textarea { width:100%; min-height:46px; padding:10px 12px; border:1px solid #cfd7ce; border-radius:8px; font:inherit; }
        textarea { min-height:120px; resize: vertical; }
        .button-row { display:flex; gap:12px; flex-wrap:wrap; margin-top:20px; }
        .button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:9px 15px; border:1px solid transparent; border-radius:8px; background:#267447; color:#fff; font-weight:700; text-decoration:none; }
        .secondary { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:9px 15px; border:1px solid #dfe9e1; border-radius:8px; background:#edf1eb; color:#35443a; text-decoration:none; font-weight:700; }
        .error { margin-bottom:20px; padding:14px 16px; border:1px solid #e7b8b5; border-radius:9px; background:#fff1f0; color:#912018; }
        .error ul { margin:0; padding-left:20px; }
        @media (max-width:640px) { .header { flex-direction:column; align-items:flex-start; } .form-grid { grid-template-columns:1fr; } }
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

            <form method="POST" action="{{ route('karyawan.stok-masuk.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="full">
                        <label for="produk_id">Produk</label>
                        <select id="produk_id" name="produk_id" required>
                            <option value="">Pilih produk</option>
                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>{{ $produk->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nama_supplier">Nama Supplier</label>
                        <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier') }}" required>
                    </div>

                    <div>
                        <label for="jumlah">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required>
                    </div>

                    <div>
                        <label for="harga_beli">Harga Beli</label>
                        <input type="number" id="harga_beli" name="harga_beli" min="0" step="0.01" value="{{ old('harga_beli') }}">
                    </div>

                    <div>
                        <label for="tanggal_masuk">Tanggal Masuk</label>
                        <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', now()->format('Y-m-d')) }}" required>
                    </div>

                    <div class="full">
                        <label for="catatan">Catatan</label>
                        <textarea id="catatan" name="catatan" placeholder="Opsional">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                <div class="button-row">
                    <button type="submit" class="button">Simpan Stok Masuk</button>
                    <a href="{{ route('karyawan.stok-masuk.index') }}" class="secondary">Kembali</a>
                    <a href="{{ route('karyawan.stok-masuk.index') }}" class="secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>
@endsection
