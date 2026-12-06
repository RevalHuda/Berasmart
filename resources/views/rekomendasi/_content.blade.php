<section class="page-heading" aria-labelledby="recommendation-title">
    <div>
        <span class="eyebrow">{{ config('app.name') }} · rekomendasi</span>
        <h1 id="recommendation-title">Rekomendasi Beras</h1>
        <p>
            Sesuaikan pilihan beras dengan jenis, kualitas, anggaran, dan jumlah
            kebutuhan Anda. Hasil hanya menampilkan produk yang memenuhi anggaran
            dan ketersediaan stok.
        </p>
    </div>

    @if (auth()->user()->isOwner())
        <a href="{{ route('owner.dashboard') }}" class="back-link">Kembali ke Dashboard</a>
    @else
        <a href="{{ route('katalog.index') }}" class="back-link">Lihat Katalog Produk</a>
    @endif
</section>

<section class="panel" aria-labelledby="criteria-title">
    <div class="panel-heading">
        <h2 id="criteria-title">Tentukan kebutuhan Anda</h2>
        <p>Isi semua kriteria agar kami dapat menyusun rekomendasi yang sesuai.</p>
    </div>

    <form action="{{ route('rekomendasi.proses') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label for="jenis_beras">Jenis Beras</label>
                <select
                    id="jenis_beras"
                    name="jenis_beras"
                    @if ($errors->has('jenis_beras')) aria-invalid="true" aria-describedby="jenis-beras-error" @endif
                    required
                >
                    <option value="">Pilih jenis beras</option>
                    @foreach ($jenisBeras as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis_beras', $jenisTerpilih ?? '') == $jenis)>
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_beras')
                    <p class="error" id="jenis-beras-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="kualitas">Kualitas Beras</label>
                <select
                    id="kualitas"
                    name="kualitas"
                    @if ($errors->has('kualitas')) aria-invalid="true" aria-describedby="kualitas-error" @endif
                    required
                >
                    <option value="">Pilih kualitas beras</option>
                    @foreach ($daftarKualitas as $kualitas)
                        <option value="{{ $kualitas }}" @selected(old('kualitas', $kualitasTerpilih ?? '') == $kualitas)>
                            {{ $kualitas }}
                        </option>
                    @endforeach
                </select>
                @error('kualitas')
                    <p class="error" id="kualitas-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="anggaran">Anggaran Maksimal (Rp)</label>
                <input
                    type="number"
                    id="anggaran"
                    name="anggaran"
                    min="1"
                    step="1"
                    value="{{ old('anggaran', $anggaran ?? '') }}"
                    placeholder="Contoh: 500000"
                    @if ($errors->has('anggaran')) aria-invalid="true" aria-describedby="anggaran-hint anggaran-error" @endif
                    required
                >
                <p class="field-hint" id="anggaran-hint">Masukkan batas total belanja yang Anda siapkan.</p>
                @error('anggaran')
                    <p class="error" id="anggaran-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="jumlah">Total Kebutuhan (kg)</label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    step="any"
                    value="{{ old('jumlah', $jumlah ?? '') }}"
                    placeholder="Contoh: 25"
                    @if ($errors->has('jumlah')) aria-invalid="true" aria-describedby="jumlah-hint jumlah-error" @endif
                    required
                >
                <p class="field-hint" id="jumlah-hint">Masukkan total berat beras yang dibutuhkan.</p>
                @error('jumlah')
                    <p class="error" id="jumlah-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="button-row">
            <button type="submit" class="button">Cari Rekomendasi</button>
        </div>
    </form>
</section>

@if (isset($sudahMencari) && $sudahMencari)
    <section class="panel" aria-labelledby="results-title">
        <div class="results-heading">
            <h2 id="results-title">Hasil Rekomendasi</h2>
            <p>Ringkasan kriteria dan produk yang memenuhi anggaran serta kebutuhan stok.</p>
        </div>

        <div class="criteria" aria-label="Kriteria pencarian">
            <div class="criteria-item">
                <span>Jenis beras</span>
                <strong>{{ $jenisTerpilih }}</strong>
            </div>
            <div class="criteria-item">
                <span>Kualitas</span>
                <strong>{{ $kualitasTerpilih }}</strong>
            </div>
            <div class="criteria-item">
                <span>Anggaran</span>
                <strong>Rp {{ number_format($anggaran, 0, ',', '.') }}</strong>
            </div>
            <div class="criteria-item">
                <span>Kebutuhan</span>
                <strong>{{ $jumlah }} kg</strong>
            </div>
        </div>

        @if ($produkRekomendasi->isEmpty())
            <div class="empty" role="status">
                <strong>Belum ditemukan produk yang sesuai.</strong>
                <p>
                    Periksa kembali anggaran, jumlah kebutuhan, stok, atau pilihan
                    jenis dan kualitas beras, lalu coba cari kembali.
                </p>
            </div>
        @else
            <p class="result-summary">
                Ditemukan {{ $produkRekomendasi->count() }} produk yang memenuhi
                anggaran dan kebutuhan stok. Produk diurutkan berdasarkan skor rekomendasi.
            </p>

            @if (auth()->user()->isPelanggan())
                <div class="recommendation-grid" aria-label="Daftar hasil rekomendasi">
                    @foreach ($produkRekomendasi as $produk)
                        <article class="recommendation-card">
                            <div class="recommendation-image">
                                @if ($produk->gambar)
                                    <img src="{{ asset('storage/'.$produk->gambar) }}" alt="Foto {{ $produk->nama_produk }}">
                                @else
                                    <span>Foto produk belum tersedia</span>
                                @endif
                            </div>

                            <div class="recommendation-card-content">
                                <div class="product-tags">
                                    <span>{{ $produk->jenis_beras }}</span>
                                    <span>{{ $produk->kualitas ?: 'Kualitas belum diisi' }}</span>
                                </div>

                                <h3>{{ $produk->nama_produk }}</h3>

                                <dl class="product-specs">
                                    <div>
                                        <dt>Berat per kemasan</dt>
                                        <dd>{{ $produk->berat_kg }} kg</dd>
                                    </div>
                                    <div>
                                        <dt>Jumlah kemasan</dt>
                                        <dd>{{ number_format($produk->jumlah_kemasan, 0, ',', '.') }}</dd>
                                    </div>
                                    <div>
                                        <dt>Stok tersedia</dt>
                                        <dd>{{ number_format($produk->stok, 0, ',', '.') }} kemasan</dd>
                                    </div>
                                    <div>
                                        <dt>Harga per kemasan</dt>
                                        <dd>Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</dd>
                                    </div>
                                </dl>

                                <div class="recommendation-card-footer">
                                    <div class="recommendation-total">
                                        <span>Perkiraan total</span>
                                        <strong>Rp {{ number_format($produk->total_rekomendasi, 0, ',', '.') }}</strong>
                                    </div>
                                    <span class="score-badge">
                                        Skor {{ number_format($produk->skor_rekomendasi, 2) }}/100
                                    </span>
                                </div>

                                <a class="detail-button" href="{{ route('katalog.show', $produk) }}">
                                    Lihat Detail Produk
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="table-wrapper" role="region" aria-label="Daftar hasil rekomendasi" tabindex="0">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">No.</th>
                                <th scope="col">Nama Produk</th>
                                <th scope="col">Jenis</th>
                                <th scope="col">Kualitas</th>
                                <th scope="col">Berat/Kemasan</th>
                                <th scope="col">Jumlah Kemasan</th>
                                <th scope="col">Total Harga</th>
                                <th scope="col">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produkRekomendasi as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="product-name">{{ $produk->nama_produk }}</td>
                                    <td>{{ $produk->jenis_beras }}</td>
                                    <td>{{ $produk->kualitas }}</td>
                                    <td>{{ $produk->berat_kg }} kg</td>
                                    <td>{{ $produk->jumlah_kemasan }}</td>
                                    <td>Rp {{ number_format($produk->total_rekomendasi, 0, ',', '.') }}</td>
                                    <td class="score">{{ number_format($produk->skor_rekomendasi, 2) }}/100</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </section>
@endif
