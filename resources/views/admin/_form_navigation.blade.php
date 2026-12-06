@php
    $routeName = request()->route()?->getName() ?? '';
@endphp

<nav class="admin-form-navigation" aria-label="Navigasi admin">
    <a href="{{ route('admin.dashboard') }}" @class(['active' => $routeName === 'admin.dashboard']) @if ($routeName === 'admin.dashboard') aria-current="page" @endif>
        <span aria-hidden="true">🏠</span>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('produk.index') }}" @class(['active' => str_starts_with($routeName, 'produk.')]) @if (str_starts_with($routeName, 'produk.')) aria-current="page" @endif>
        <span aria-hidden="true">📦</span>
        <span>Kelola Produk</span>
    </a>
    <a href="{{ route('stok-masuk.index') }}" @class(['active' => str_starts_with($routeName, 'stok-masuk.')]) @if (str_starts_with($routeName, 'stok-masuk.')) aria-current="page" @endif>
        <span aria-hidden="true">🚚</span>
        <span>Stok Masuk</span>
    </a>
    <a href="{{ route('pergerakan-stok.index') }}" @class(['active' => str_starts_with($routeName, 'pergerakan-stok.')]) @if (str_starts_with($routeName, 'pergerakan-stok.')) aria-current="page" @endif>
        <span aria-hidden="true">📋</span>
        <span>Riwayat Stok</span>
    </a>
    <a href="{{ route('transaksi.index') }}" @class(['active' => str_starts_with($routeName, 'transaksi.')]) @if (str_starts_with($routeName, 'transaksi.')) aria-current="page" @endif>
        <span aria-hidden="true">🛒</span>
        <span>Transaksi Penjualan</span>
    </a>
    <a href="{{ route('laporan-penjualan.index') }}" @class(['active' => str_starts_with($routeName, 'laporan-penjualan.')]) @if (str_starts_with($routeName, 'laporan-penjualan.')) aria-current="page" @endif>
        <span aria-hidden="true">📊</span>
        <span>Laporan Penjualan</span>
    </a>
    <a href="{{ route('rekomendasi.index') }}" @class(['active' => str_starts_with($routeName, 'rekomendasi.')]) @if (str_starts_with($routeName, 'rekomendasi.')) aria-current="page" @endif>
        <span aria-hidden="true">✨</span>
        <span>Sistem Rekomendasi</span>
    </a>
    <a href="{{ url('/') }}" @class(['active' => $routeName === 'beranda']) @if ($routeName === 'beranda') aria-current="page" @endif>
        <span aria-hidden="true">🌐</span>
        <span>Lihat Beranda</span>
    </a>
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit">
            <span aria-hidden="true">↪</span>
            <span>Keluar</span>
        </button>
    </form>
</nav>

<style>
    .admin-form-navigation {
        display: grid;
        min-width: 0;
        flex: 1 1 600px;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: stretch;
        gap: 7px;
    }

    .admin-form-navigation a,
    .admin-form-navigation a:link,
    .admin-form-navigation a:visited,
    .admin-form-navigation button {
        display: flex;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        padding: 8px 10px;
        border: 1px solid #d4ded7;
        border-radius: 7px;
        background: #ffffff;
        color: #185b3b;
        font: inherit;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        text-align: left;
        text-decoration: none;
        overflow-wrap: anywhere;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
    }

    .admin-form-navigation a:hover {
        border-color: #9ebda4;
        background: #edf5ed;
        color: #12482f;
        text-decoration: none;
    }

    .admin-form-navigation a.active {
        border-color: #28774e;
        background: #185b3b;
        color: #ffffff;
        text-decoration: none;
    }

    .admin-form-navigation a:focus-visible,
    .admin-form-navigation button:focus-visible {
        outline: 3px solid #8dbb98;
        outline-offset: 2px;
    }

    .admin-form-navigation a span:first-child,
    .admin-form-navigation button span:first-child {
        display: inline-flex;
        width: 20px;
        min-width: 20px;
        align-items: center;
        justify-content: center;
    }

    .admin-form-navigation a span:last-child,
    .admin-form-navigation button span:last-child {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .admin-form-navigation form {
        min-width: 0;
        margin: 0;
    }

    .admin-form-navigation button {
        height: 100%;
        border-color: #e7b8b5;
        background: #fff1f0;
        color: #912018;
    }

    .admin-form-navigation button:hover {
        border-color: #d9908b;
        background: #fde7e5;
        color: #7b1d16;
    }

    @media (max-width: 700px) {
        .admin-form-navigation {
            width: 100%;
            flex-basis: 100%;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>
