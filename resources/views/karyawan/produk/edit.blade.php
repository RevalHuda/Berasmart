@extends('layouts.karyawan')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('page-description', 'Perbarui informasi produk yang tersedia.')

@push('styles')
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f7f8f4; color: #24352b; font-family: Arial, sans-serif; }
        .shell { max-width: 900px; margin: 32px auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 18px 22px; border: 1px solid #e3e9e1; border-radius: 16px; background: #fff; box-shadow: 0 10px 26px rgba(29,57,36,0.05); margin-bottom: 18px; }
        .title { margin: 0; font-size: 28px; }
        .logout { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; padding: 8px 14px; border: 1px solid #e7b8b5; border-radius: 999px; background: #fff1f0; color: #a52219; font-weight: 700; cursor: pointer; }
        .card { background: #fff; border: 1px solid #e5ebe6; border-radius: 12px; padding: 22px; box-shadow: 0 8px 24px rgba(29,57,36,0.04); }
        .back-link { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:8px 12px; border:1px solid #d7e3d9; border-radius:8px; background:#edf5ed; color:#267447; text-decoration:none; font-weight:700; margin-bottom:16px; }
        .form-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px 20px; }
        .full { grid-column:1 / -1; }
        label { display:block; margin-bottom:7px; color:#34483a; font-weight:700; }
        input, select, textarea { width:100%; min-height:46px; padding:10px 12px; border:1px solid #cfd7ce; border-radius:8px; font:inherit; }
        textarea { min-height:120px; resize: vertical; }
        .button-row { display:flex; gap:12px; flex-wrap:wrap; margin-top:20px; }
        .button { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:9px 15px; border:1px solid transparent; border-radius:8px; background:#267447; color:#fff; text-decoration:none; font-weight:700; }
        .btn-secondary { display:inline-flex; min-height:42px; align-items:center; justify-content:center; padding:9px 15px; border:1px solid #dfe9e1; border-radius:8px; background:#edf1eb; color:#35443a; text-decoration:none; font-weight:700; }
        .error { margin-bottom:20px; padding:14px 16px; border:1px solid #e7b8b5; border-radius:9px; background:#fff1f0; color:#912018; }
        .error ul { margin:0; padding-left:20px; }
        .file-help { display:block; margin-top:6px; color:#68746b; font-size:13px; }
        .preview { display:grid; width:min(100%,420px); height:220px; place-items:center; overflow:hidden; margin-bottom:10px; border:1px solid #e5e9e2; border-radius:10px; background:#f7faf5; }
        .preview img { display:block; width:100%; height:100%; object-fit:contain; }
        .preview img[hidden] { display:none; }
        .placeholder { padding:12px; color:#526157; text-align:center; }
        @media (max-width:640px) { .header { flex-direction:column; align-items:flex-start; } .form-grid { grid-template-columns:1fr; } }
    </style>
@endpush

@section('content')
    <main class="shell">
        <a href="{{ route('karyawan.produk.index') }}" class="back-link">← Kembali</a>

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

            <form action="{{ route('karyawan.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="full">
                        <label for="nama_produk">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                    </div>

                    <div>
                        <label for="jenis_beras">Jenis Beras</label>
                        <select id="jenis_beras" name="jenis_beras" required>
                            @foreach (['Premium', 'Medium', 'Organik', 'Pandan Wangi', 'IR64', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_beras', $produk->jenis_beras) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kualitas">Kualitas</label>
                        <input type="text" id="kualitas" name="kualitas" value="{{ old('kualitas', $produk->kualitas) }}">
                    </div>

                    <div>
                        <label for="berat_kg">Berat per Kemasan (kg)</label>
                        <input type="number" id="berat_kg" name="berat_kg" min="1" step="1" value="{{ old('berat_kg', $produk->berat_kg) }}" required>
                    </div>

                    <div>
                        <label for="harga">Harga per Kemasan (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" step="1" value="{{ old('harga', $produk->harga) }}" required>
                    </div>

                    <div>
                        <label for="stok">Stok (jumlah kemasan)</label>
                        <input type="number" id="stok" name="stok" min="0" step="1" value="{{ old('stok', $produk->stok) }}" required>
                    </div>

                    <div class="full">
                        <label for="keterangan_penyesuaian">Keterangan penyesuaian stok</label>
                        <textarea id="keterangan_penyesuaian" name="keterangan_penyesuaian" aria-describedby="keterangan-penyesuaian-help">{{ old('keterangan_penyesuaian') }}</textarea>
                        <small id="keterangan-penyesuaian-help" class="file-help">Wajib diisi jika jumlah stok diubah; keterangan akan masuk ke riwayat stok.</small>
                    </div>

                    <div class="full">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <div class="full">
                        <label for="gambar">Foto Produk</label>
                        <div class="preview" id="gambar-preview">
                            @if ($produk->gambar)
                                <img id="gambar-preview-image" src="{{ asset('storage/' . $produk->gambar) }}" alt="Foto {{ $produk->nama_produk }}" data-existing-src="{{ asset('storage/' . $produk->gambar) }}">
                                <span class="placeholder" id="gambar-preview-placeholder" hidden>Foto belum tersedia</span>
                            @else
                                <img id="gambar-preview-image" alt="Pratinjau foto {{ $produk->nama_produk }}" hidden>
                                <span class="placeholder" id="gambar-preview-placeholder">Foto belum tersedia</span>
                            @endif
                        </div>
                        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <small class="file-help">Opsional. Pilih file untuk mengganti foto saat ini. Format JPG, JPEG, PNG, atau WebP; maksimal 2 MB.</small>
                    </div>
                </div>

                <div class="button-row">
                    <button type="submit" class="button">Simpan Perubahan</button>
                    <a href="{{ route('karyawan.produk.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>

@endsection

@push('scripts')
    <script>
        const gambarInput = document.getElementById('gambar');
        const gambarPreview = document.getElementById('gambar-preview-image');
        const gambarPlaceholder = document.getElementById('gambar-preview-placeholder');
        const existingSrc = gambarPreview.dataset.existingSrc ?? null;
        let previewUrl = null;

        gambarInput.addEventListener('change', () => {
            if (previewUrl !== null) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            const file = gambarInput.files[0];
            if (!file) {
                if (existingSrc !== null) {
                    gambarPreview.src = existingSrc;
                    gambarPreview.hidden = false;
                    gambarPlaceholder.hidden = true;
                    return;
                }

                gambarPreview.removeAttribute('src');
                gambarPreview.hidden = true;
                gambarPlaceholder.hidden = false;
                return;
            }

            previewUrl = URL.createObjectURL(file);
            gambarPreview.src = previewUrl;
            gambarPreview.hidden = false;
            gambarPlaceholder.hidden = true;
        });
    </script>
@endpush
