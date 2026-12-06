<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | {{ config('app.name') }}</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #f4f7f1 0%, #eef5ee 100%);
            color: #24352b;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 17px 28px;
            border-bottom: 1px solid #e5ebe6;
            background: white;
        }

        .admin-topbar h1 {
            margin: 0;
            color: #24352b;
            font-size: 22px;
            line-height: 1.3;
        }

        .admin-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            color: #526157;
            font-size: 13px;
        }

        .admin-info strong {
            color: #34483a;
            overflow-wrap: anywhere;
        }

        .admin-info form {
            margin: 0;
        }

        .logout {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border: 1px solid #e7b8b5;
            border-radius: 8px;
            background: #fff1f0;
            color: #b42318;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout:hover {
            background: #fde7e5;
        }

        .back-link {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            margin-bottom: 18px;
            padding: 8px 12px;
            border: 1px solid #d7e3d9;
            border-radius: 7px;
            color: #267447;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .back-link:hover {
            background: #edf5ed;
        }

        .back-link:focus-visible,
        .logout:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 2px;
        }

        a {
            color: #267447;
            text-decoration: none;
        }

        main {
            max-width: 750px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.96);
            padding: 30px;
            border: 1px solid #e5e9e2;
            border-radius: 18px;
            box-shadow: 0 18px 42px rgba(36, 53, 43, 0.07);
        }

        h1 { margin-top: 0; color: #244b34; }

        .subtitle {
            color: #68746b;
            margin-bottom: 25px;
        }

        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cfd7ce;
            border-radius: 10px;
            font: inherit;
            background: #fff;
            color: #1c2f28;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #267447;
            box-shadow: 0 0 0 4px rgba(38, 116, 71, 0.12);
        }

        .error {
            color: #b42318;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .file-help {
            display: block;
            margin-top: 6px;
            color: #68746b;
            font-size: 13px;
        }

        .image-preview {
            display: grid;
            width: min(100%, 420px);
            height: 220px;
            place-items: center;
            overflow: hidden;
            margin-bottom: 10px;
            border: 1px solid #e5e9e2;
            border-radius: 14px;
            background: linear-gradient(180deg, #f7faf5 0%, #eef6ef 100%);
            box-shadow: inset 0 0 0 1px rgba(38, 116, 71, 0.04);
        }

        .image-preview img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
        }

        .image-preview img[hidden],
        .image-preview-placeholder[hidden] {
            display: none;
        }

        .image-preview-placeholder {
            padding: 12px;
            color: #526157;
            font-size: 14px;
            text-align: center;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
            align-items: center;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 10px 22px rgba(38, 116, 71, 0.12);
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .primary {
            background: linear-gradient(135deg, #267447 0%, #1d5c3d 100%);
            color: white;
        }

        .secondary {
            background: #edf1eb;
            color: #35443a;
            box-shadow: none;
        }

        @media (max-width: 550px) {
            .admin-topbar {
                gap: 12px;
                flex-wrap: wrap;
                padding: 16px 20px;
            }

            .admin-topbar h1 {
                width: 100%;
            }

            .admin-info {
                justify-content: flex-start;
            }

            .form-card {
                padding: 20px;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    @php
        $currentRouteName = request()->route()?->getName() ?? '';
        $isKaryawanRoute = str_starts_with($currentRouteName, 'karyawan.');
        $logoutRoute = $isKaryawanRoute ? route('karyawan.logout') : route('admin.logout');
        $productIndexRoute = $isKaryawanRoute ? route('karyawan.produk.index') : route('produk.index');
        $productUpdateRoute = $isKaryawanRoute ? route('karyawan.produk.update', $produk->id) : route('produk.update', $produk->id);
    @endphp

    <div class="admin-layout">
        @include('admin._sidebar')

        <div class="admin-main">
            <header class="admin-topbar">
                <h1>Kelola Produk</h1>

                <div class="admin-info">
                    <span>Login sebagai</span>
                    <strong>{{ auth()->user()->name }}</strong>

                    <form action="{{ $logoutRoute }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Keluar</button>
                    </form>
                </div>
            </header>

            <main>
                <a class="back-link" href="{{ $productIndexRoute }}">Kembali ke Katalog</a>

                <div class="form-card">
                    <h1>Edit Produk Beras</h1>
                    <p class="subtitle">
                        Ubah informasi produk di bawah ini, lalu simpan perubahan.
                    </p>

                    @if ($errors->any())
                        <div class="error">
                            <strong>Periksa kembali data:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ $productUpdateRoute }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nama_produk">Nama Produk</label>
                            <input
                                type="text"
                                id="nama_produk"
                                name="nama_produk"
                                value="{{ old('nama_produk', $produk->nama_produk) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="jenis_beras">Jenis Beras</label>
                            <select id="jenis_beras" name="jenis_beras" required>
                                @foreach (['Premium', 'Medium', 'Organik', 'Pandan Wangi', 'IR64', 'Lainnya'] as $jenis)
                                    <option value="{{ $jenis }}"
                                        @selected(old('jenis_beras', $produk->jenis_beras) === $jenis)>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="kualitas">Kualitas</label>
                            <input
                                type="text"
                                id="kualitas"
                                name="kualitas"
                                value="{{ old('kualitas', $produk->kualitas) }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="berat_kg">Berat per Kemasan (kg)</label>
                            <input
                                type="number"
                                id="berat_kg"
                                name="berat_kg"
                                min="1"
                                step="1"
                                value="{{ old('berat_kg', $produk->berat_kg) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="harga">Harga per Kemasan (Rp)</label>
                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                min="0"
                                step="1"
                                value="{{ old('harga', $produk->harga) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok (jumlah kemasan)</label>
                            <input
                                type="number"
                                id="stok"
                                name="stok"
                                min="0"
                                step="1"
                                value="{{ old('stok', $produk->stok) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="keterangan_penyesuaian">Keterangan penyesuaian stok</label>
                            <textarea
                                id="keterangan_penyesuaian"
                                name="keterangan_penyesuaian"
                                aria-describedby="keterangan-penyesuaian-help"
                            >{{ old('keterangan_penyesuaian') }}</textarea>
                            <small id="keterangan-penyesuaian-help">
                                Wajib diisi jika jumlah stok diubah; keterangan akan masuk ke riwayat stok.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="gambar">Foto Produk</label>
                            <div class="image-preview" id="gambar-preview">
                                @if ($produk->gambar)
                                    <img
                                        id="gambar-preview-image"
                                        src="{{ asset('storage/'.$produk->gambar) }}"
                                        alt="Foto {{ $produk->nama_produk }}"
                                        data-existing-src="{{ asset('storage/'.$produk->gambar) }}"
                                    >
                                    <span class="image-preview-placeholder" id="gambar-preview-placeholder" hidden>
                                        Foto belum tersedia
                                    </span>
                                @else
                                    <img id="gambar-preview-image" alt="Pratinjau foto {{ $produk->nama_produk }}" hidden>
                                    <span class="image-preview-placeholder" id="gambar-preview-placeholder">
                                        Foto belum tersedia
                                    </span>
                                @endif
                            </div>
                            <input
                                type="file"
                                id="gambar"
                                name="gambar"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                aria-describedby="gambar-help"
                            >
                            <small id="gambar-help" class="file-help">
                                Opsional. Pilih file untuk mengganti foto saat ini. Format JPG, JPEG, PNG, atau WebP; maksimal 2 MB.
                            </small>
                        </div>

                        <div class="actions">
                            <button type="submit" class="button primary">
                                Simpan Perubahan
                            </button>

                            <a href="{{ $productIndexRoute }}" class="button secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script>
        const gambarInput = document.getElementById('gambar');
        const gambarPreview = document.getElementById('gambar-preview-image');
        const gambarPlaceholder = document.getElementById('gambar-preview-placeholder');
        const gambarExistingSrc = gambarPreview.dataset.existingSrc ?? null;
        let gambarPreviewUrl = null;

        gambarInput.addEventListener('change', () => {
            if (gambarPreviewUrl !== null) {
                URL.revokeObjectURL(gambarPreviewUrl);
                gambarPreviewUrl = null;
            }

            const gambar = gambarInput.files[0];

            if (!gambar) {
                if (gambarExistingSrc !== null) {
                    gambarPreview.src = gambarExistingSrc;
                    gambarPreview.hidden = false;
                    gambarPlaceholder.hidden = true;

                    return;
                }

                gambarPreview.removeAttribute('src');
                gambarPreview.hidden = true;
                gambarPlaceholder.hidden = false;

                return;
            }

            gambarPreviewUrl = URL.createObjectURL(gambar);
            gambarPreview.src = gambarPreviewUrl;
            gambarPreview.hidden = false;
            gambarPlaceholder.hidden = true;
        });
    </script>
</body>
</html>
