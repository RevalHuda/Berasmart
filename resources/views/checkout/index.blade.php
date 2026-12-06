<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | {{ config('app.name') }}</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f8faf7 0%, #f1f5ee 100%);
            color: #26352d;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
        }

        header {
            padding: 14px 24px;
            border-bottom: 1px solid #e8eee5;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 10px 24px rgba(23, 63, 44, 0.04);
            backdrop-filter: blur(8px);
        }

        .header-inner {
            display: flex;
            width: min(100%, 1320px);
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            margin: 0 auto;
        }

        .logo {
            color: #1c5d3b;
            font-size: clamp(22px, 2vw, 28px);
            font-weight: 800;
            letter-spacing: -0.04em;
            white-space: nowrap;
        }

        nav {
            display: flex;
            min-width: 0;
            align-items: center;
            justify-content: flex-end;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 4px 18px;
        }

        .nav-links a {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            color: #35443a;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: #267447;
        }

        .nav-links a[aria-current="page"] {
            padding: 0 12px;
            border-radius: 999px;
            background: #edf4e9;
            color: #267447;
        }

        main {
            width: min(100%, 1248px);
            margin: 0 auto;
            padding: 34px 24px 56px;
        }

        .page-heading {
            margin-bottom: 24px;
            padding: 25px 28px;
            border: 1px solid rgba(144, 187, 158, 0.35);
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(224, 238, 228, 0.9), rgba(245, 247, 241, 0.9));
            box-shadow: 0 12px 24px rgba(27, 51, 35, 0.045);
        }

        h1 {
            margin: 0 0 7px;
            color: #174e35;
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.2;
            letter-spacing: -0.03em;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 6px;
            color: #267447;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .muted {
            color: #68746b;
        }

        .page-heading p {
            max-width: 720px;
            margin: 0;
        }

        .error,
        .warning {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 9px;
        }

        .error {
            border: 1px solid #e7b8b5;
            background: #fff1f0;
            color: #b42318;
        }

        .error-list {
            display: grid;
            gap: 4px;
        }

        .warning {
            border: 1px solid #f0d999;
            background: #fff4d6;
            color: #805b00;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(320px, 390px);
            align-items: start;
            gap: 24px;
        }

        .panel,
        .empty {
            border: 1px solid #e5e9e2;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 5px 16px #24352b0a;
        }

        .order-summary {
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.06);
        }

        .section-heading {
            margin: 0 0 6px;
            color: #244b34;
            font-size: 20px;
            line-height: 1.3;
        }

        .section-intro {
            margin: 0 0 12px;
            font-size: 14px;
        }

        .order-item {
            display: grid;
            grid-template-columns: 72px minmax(0, 1fr) auto;
            align-items: center;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid #e9ede8;
        }

        .order-item:last-of-type {
            border-bottom: 0;
        }

        .item-name {
            display: block;
            color: #26352d;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .item-image {
            display: grid;
            width: 72px;
            height: 72px;
            place-items: center;
            overflow: hidden;
            border: 1px solid #e3ebe1;
            border-radius: 12px;
            background: linear-gradient(135deg, #f5faf5, #edf3eb);
            color: #68746b;
            font-size: 10px;
            text-align: center;
        }

        .item-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .item-copy {
            min-width: 0;
        }

        .item-meta {
            margin-top: 4px;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .item-subtotal {
            flex: 0 0 auto;
            color: #1d6540;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .grand-total {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding-top: 17px;
            border-top: 1px solid #e9ede8;
            color: #267447;
            font-size: 18px;
            font-weight: 700;
        }

        .grand-total strong {
            text-align: right;
            font-size: 20px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .checkout-form {
            display: grid;
            gap: 14px;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(36, 54, 44, 0.06);
        }

        .checkout-form h2 {
            margin: 0;
            color: #244b34;
            font-size: 19px;
            line-height: 1.3;
        }

        .checkout-form p {
            margin: -8px 0 2px;
            font-size: 14px;
        }

        label {
            color: #34483a;
            font-size: 14px;
            font-weight: 700;
        }

        textarea {
            width: 100%;
            min-height: 132px;
            padding: 12px;
            border: 1px solid #cfd7ce;
            border-radius: 8px;
            background: #ffffff;
            color: #26352d;
            font: inherit;
            resize: vertical;
        }

        textarea:focus-visible {
            border-color: #267447;
            outline: 3px solid #26744726;
            outline-offset: 1px;
        }

        .delivery-location {
            display: grid;
            gap: 10px;
            padding: 16px;
            border: 1px solid #e3ebe1;
            border-radius: 12px;
            background: #fbfcfa;
        }

        .delivery-location h3 {
            margin: 0;
            color: #244b34;
            font-size: 16px;
        }

        .delivery-location .location-description {
            margin: -6px 0 2px;
            font-size: 13px;
        }

        .location-map {
            width: 100%;
            height: 340px;
            overflow: hidden;
            border: 1px solid #dfe7dd;
            border-radius: 10px;
            background: #e9eee7;
            z-index: 0;
        }

        .location-status {
            min-height: 24px;
            margin: 0;
            color: #59665c;
            font-size: 13px;
        }

        .location-coordinates {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .status-label {
            display: block;
            margin-bottom: 4px;
            color: #68746b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .coordinate-value {
            display: block;
            padding: 9px 11px;
            border: 1px solid #e4eae2;
            border-radius: 8px;
            background: #ffffff;
            color: #345341;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .map-load-error {
            padding: 12px;
            border: 1px solid #e7b8b5;
            border-radius: 8px;
            background: #fff1f0;
            color: #b42318;
            font-size: 13px;
        }

        .field-error {
            margin-top: -7px;
            color: #b42318;
            font-size: 13px;
        }

        .actions {
            display: grid;
            gap: 9px;
            margin-top: 8px;
        }

        button,
        .button {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        button:hover,
        .button:hover {
            background: #1c5d38;
        }

        .secondary {
            border-color: #c4d9c7;
            background: #edf4e9;
            color: #267447;
        }

        .secondary:hover {
            background: #e1eee0;
            color: #1c5d38;
        }

        button:focus-visible,
        .button:focus-visible,
        .nav-links a:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        .actions button[type="submit"] {
            min-height: 48px;
            box-shadow: 0 8px 18px rgba(38, 116, 71, 0.16);
        }

        button:disabled {
            border-color: #aeb8b0;
            background: #aeb8b0;
            cursor: not-allowed;
        }

        .empty {
            padding: 40px 24px;
            text-align: center;
        }

        .empty h2 {
            margin: 0 0 8px;
            color: #244b34;
            font-size: 22px;
        }

        .empty p {
            margin: 0 0 20px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @media (max-width: 900px) {
            .header-inner {
                flex-direction: column;
                gap: 8px;
            }

            .nav-links {
                justify-content: center;
            }

            .checkout-layout {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 14px 16px;
            }

            .nav-links {
                gap: 2px 12px;
            }

            .nav-links a {
                min-height: 32px;
                font-size: 12px;
            }

            main {
                padding: 26px 16px 40px;
            }

            .checkout-layout {
                gap: 14px;
            }

            .order-summary,
            .checkout-form {
                padding: 18px;
            }

            .delivery-location {
                padding: 13px;
            }

            .location-map {
                height: 300px;
            }

            .location-coordinates {
                grid-template-columns: minmax(0, 1fr);
                gap: 7px;
            }

            .order-item {
                grid-template-columns: 58px minmax(0, 1fr);
                gap: 10px 12px;
            }

            .item-image {
                width: 58px;
                height: 58px;
            }

            .item-subtotal {
                grid-column: 2;
                justify-self: start;
            }

            .page-heading {
                padding: 21px 19px;
            }

            .grand-total {
                font-size: 16px;
            }

            .actions .button,
            .actions button {
                width: 100%;
            }

            .empty {
                padding: 34px 18px;
            }

            .empty .button {
                width: 100%;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
<header>
    <div class="header-inner">
        <div class="logo">{{ config('app.name') }}</div>
        <nav aria-label="Navigasi pelanggan">
            <div class="nav-links">
                <a href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                <a href="{{ route('katalog.index') }}">Katalog Produk</a>
                <a href="{{ route('rekomendasi.index') }}">Rekomendasi Beras</a>
                <a href="{{ route('keranjang.index') }}" aria-current="page">Keranjang</a>
                <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
            </div>
        </nav>
    </div>
</header>
<main>
    <div class="page-heading">
        <span class="eyebrow">Pemeriksaan pesanan</span>
        <h1>Checkout</h1>
        <p class="muted">Periksa kembali ringkasan pesanan Anda. Harga dan stok akan diperiksa ulang saat pesanan dibuat; pembayaran belum dikonfirmasi melalui halaman ini.</p>
    </div>

    @if ($errors->any())
        <div class="error" role="alert">
            <div class="error-list">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($items === [])
        <div class="empty">
            <h2>Belum ada produk untuk checkout.</h2>
            <p class="muted">Tambahkan produk ke keranjang sebelum melanjutkan.</p>
            <a class="button" href="{{ route('katalog.index') }}">Pilih Produk</a>
        </div>
    @else
        <div class="checkout-layout">
            <section class="panel order-summary" aria-label="Ringkasan pesanan">
                <h2 class="section-heading">Ringkasan Pesanan</h2>
                <p class="section-intro muted">Pastikan jumlah dan subtotal setiap produk sudah sesuai.</p>

                @foreach ($items as $item)
                    <div class="order-item">
                        <div class="item-image">
                            @if ($item['product']->gambar)
                                <img src="{{ asset('storage/'.$item['product']->gambar) }}" alt="Foto {{ $item['product']->nama_produk }}">
                            @else
                                <span>Foto belum tersedia</span>
                            @endif
                        </div>
                        <div class="item-copy">
                            <strong class="item-name">{{ $item['product']->nama_produk }}</strong>
                            <div class="item-meta muted">
                                {{ $item['quantity'] }} kemasan
                                x Rp {{ number_format((float) $item['product']->harga, 0, ',', '.') }} per kemasan
                            </div>
                        </div>
                        <strong class="item-subtotal">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach

                <div class="grand-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </section>

            <div>
                @if ($hasInvalidItems)
                    <div class="warning" role="alert">
                        Ada produk yang sudah tidak tersedia, stoknya berubah, atau total belanja melewati batas transaksi. Perbarui atau hapus item di keranjang sebelum membuat pesanan.
                    </div>
                @endif

                <form class="panel checkout-form" action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <h2>Informasi Pesanan</h2>
                    <p class="muted">Tambahkan catatan khusus untuk pesanan atau pengiriman jika diperlukan.</p>
                    <section class="delivery-location" aria-labelledby="delivery-location-heading">
                        <h3 id="delivery-location-heading">Lokasi Pengiriman</h3>
                        <p class="location-description muted">Klik peta untuk memilih titik pengiriman, atau geser marker untuk menyesuaikannya.</p>

                        <div
                            id="delivery-map"
                            class="location-map"
                            role="application"
                            aria-label="Peta untuk memilih lokasi pengiriman"
                        ></div>
                        <p id="map-load-error" class="map-load-error" role="alert" hidden>
                            Peta tidak dapat dimuat. Periksa koneksi internet, lalu muat ulang halaman untuk memilih lokasi.
                        </p>
                        <p id="location-status" class="location-status" role="status" aria-live="polite">
                            Lokasi pengiriman belum dipilih.
                        </p>

                        <div class="location-coordinates" aria-label="Koordinat lokasi yang dipilih">
                            <div>
                                <span class="status-label">Latitude</span>
                                <span id="latitude-display" class="coordinate-value">Belum dipilih</span>
                            </div>
                            <div>
                                <span class="status-label">Longitude</span>
                                <span id="longitude-display" class="coordinate-value">Belum dipilih</span>
                            </div>
                        </div>
                        <input
                            id="latitude_pengiriman"
                            type="hidden"
                            name="latitude_pengiriman"
                            value="{{ old('latitude_pengiriman') }}"
                        >
                        <input
                            id="longitude_pengiriman"
                            type="hidden"
                            name="longitude_pengiriman"
                            value="{{ old('longitude_pengiriman') }}"
                        >
                        @error('latitude_pengiriman')<div class="field-error">{{ $message }}</div>@enderror
                        @error('longitude_pengiriman')<div class="field-error">{{ $message }}</div>@enderror

                        <label for="alamat_pengiriman">Alamat atau petunjuk lokasi</label>
                        <textarea
                            id="alamat_pengiriman"
                            name="alamat_pengiriman"
                            maxlength="2000"
                            rows="3"
                            placeholder="Contoh: nama jalan, nomor rumah, patokan, atau petunjuk untuk kurir"
                        >{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman')<div class="field-error">{{ $message }}</div>@enderror
                    </section>
                    <label for="catatan">Catatan untuk pesanan <span class="muted">(opsional)</span></label>
                    <textarea id="catatan" name="catatan" maxlength="1000" aria-describedby="catatan-error">{{ old('catatan') }}</textarea>
                    @error('catatan')<div id="catatan-error" class="field-error">{{ $message }}</div>@enderror
                    <div class="actions">
                        <button type="submit" @disabled($hasInvalidItems)>Buat Pesanan</button>
                        <a class="button secondary" href="{{ route('keranjang.index') }}">Kembali ke Keranjang</a>
                    </div>
                </form>
            </div>
        </div>
    @endif
</main>
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""
></script>
<script>
    (() => {
        const mapElement = document.getElementById('delivery-map');

        if (!mapElement) {
            return;
        }

        const mapLoadError = document.getElementById('map-load-error');

        if (!window.L) {
            mapElement.hidden = true;
            mapLoadError.hidden = false;

            return;
        }

        const storeLocation = [-7.7613138, 110.4328749];
        const map = L.map(mapElement).setView(storeLocation, 14);
        const selectedLatitude = document.getElementById('latitude_pengiriman');
        const selectedLongitude = document.getElementById('longitude_pengiriman');
        const latitudeDisplay = document.getElementById('latitude-display');
        const longitudeDisplay = document.getElementById('longitude-display');
        const locationStatus = document.getElementById('location-status');
        let customerMarker = null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        L.marker(storeLocation, {
            title: 'Grosir Beras Bu Nina',
            alt: 'Lokasi toko Grosir Beras Bu Nina',
        })
            .addTo(map)
            .bindPopup('<strong>Grosir Beras Bu Nina</strong><br>Lokasi toko');

        const updateSelectedLocation = (coordinates) => {
            const latitude = Number(coordinates.lat).toFixed(7);
            const longitude = Number(coordinates.lng).toFixed(7);

            selectedLatitude.value = latitude;
            selectedLongitude.value = longitude;
            latitudeDisplay.textContent = latitude;
            longitudeDisplay.textContent = longitude;
            locationStatus.textContent = 'Titik lokasi pengiriman telah dipilih. Geser marker atau klik peta untuk mengubahnya.';
        };

        const selectLocation = (coordinates) => {
            if (customerMarker === null) {
                customerMarker = L.marker(coordinates, {
                    draggable: true,
                    title: 'Lokasi pengiriman Anda',
                    alt: 'Marker lokasi pengiriman yang dapat digeser',
                }).addTo(map);
                customerMarker.on('dragend', (event) => {
                    updateSelectedLocation(event.target.getLatLng());
                });
            } else {
                customerMarker.setLatLng(coordinates);
            }

            updateSelectedLocation(coordinates);
        };

        map.on('click', (event) => {
            selectLocation(event.latlng);
        });

        const previousLatitude = Number(selectedLatitude.value);
        const previousLongitude = Number(selectedLongitude.value);
        const hasPreviousLocation = selectedLatitude.value !== '' &&
            selectedLongitude.value !== '' &&
            Number.isFinite(previousLatitude) &&
            Number.isFinite(previousLongitude) &&
            previousLatitude >= -90 &&
            previousLatitude <= 90 &&
            previousLongitude >= -180 &&
            previousLongitude <= 180;

        if (hasPreviousLocation) {
            selectLocation({
                lat: previousLatitude,
                lng: previousLongitude,
            });
        }
    })();
</script>
</body>
</html>
