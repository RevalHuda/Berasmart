@php
    $routeName = request()->route()?->getName() ?? '';
@endphp

<aside class="karyawan-sidebar">
    <div class="brand">
        <span aria-hidden="true">🌾</span>
        <span>{{ config('app.name') }}</span>
    </div>

    <small class="menu-label">Menu Operasional</small>

    <nav aria-label="Menu karyawan toko">
        <a href="{{ route('karyawan.dashboard') }}" @class(['active' => $routeName === 'karyawan.dashboard']) @if ($routeName === 'karyawan.dashboard') aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">🏠</span>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('karyawan.pesanan.index') }}" @class(['active' => str_starts_with($routeName, 'karyawan.pesanan.')]) @if (str_starts_with($routeName, 'karyawan.pesanan.')) aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">🛍️</span>
            <span class="menu-text">Pesanan Pelanggan</span>
        </a>

        <a href="{{ route('karyawan.transaksi.index') }}" @class(['active' => str_starts_with($routeName, 'karyawan.transaksi.')]) @if (str_starts_with($routeName, 'karyawan.transaksi.')) aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">🛒</span>
            <span class="menu-text">Transaksi Penjualan</span>
        </a>

        <a href="{{ route('karyawan.produk.index') }}" @class(['active' => str_starts_with($routeName, 'karyawan.produk.')]) @if (str_starts_with($routeName, 'karyawan.produk.')) aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">📦</span>
            <span class="menu-text">Data Produk</span>
        </a>

        <a href="{{ route('karyawan.stok.index') }}" @class(['active' => $routeName === 'karyawan.stok.index']) @if ($routeName === 'karyawan.stok.index') aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">📋</span>
            <span class="menu-text">Stok Produk</span>
        </a>

        <a href="{{ route('karyawan.stok-masuk.index') }}" @class(['active' => str_starts_with($routeName, 'karyawan.stok-masuk.')]) @if (str_starts_with($routeName, 'karyawan.stok-masuk.')) aria-current="page" @endif>
            <span class="menu-icon" aria-hidden="true">🚚</span>
            <span class="menu-text">Stok Masuk</span>
        </a>

        <form class="logout-form" action="{{ route('karyawan.logout') }}" method="POST">
            @csrf
            <button type="submit">
                <span class="menu-icon" aria-hidden="true">↪</span>
                <span class="menu-text">Keluar</span>
            </button>
        </form>
    </nav>
</aside>

<style>
    .karyawan-sidebar {
        width: 270px;
        min-width: 0;
        flex: 0 0 270px;
        padding: 24px 18px 18px;
        background: linear-gradient(180deg, #1c5d3a 0%, #144d30 100%);
        color: #ffffff;
        box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.08), 0 18px 40px rgba(18, 48, 31, 0.12);
    }

    .karyawan-sidebar .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 10px 20px;
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.03em;
    }

    .karyawan-sidebar .menu-label {
        display: block;
        margin: 0 10px 12px;
        color: rgba(219, 245, 227, 0.72);
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .karyawan-sidebar nav {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
        min-width: 0;
    }

    .karyawan-sidebar nav a,
    .karyawan-sidebar nav .logout-form button {
        display: flex;
        width: 100%;
        min-width: 0;
        min-height: 48px;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.04);
        color: #edf8f0;
        font: inherit;
        font-size: 14.3px;
        font-weight: 600;
        line-height: 1.4;
        text-align: left;
        text-decoration: none;
        overflow-wrap: anywhere;
        cursor: pointer;
        transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .karyawan-sidebar nav a:hover,
    .karyawan-sidebar nav .logout-form button:hover {
        border-color: rgba(185, 222, 196, 0.5);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
        transform: translateX(2px);
    }

    .karyawan-sidebar nav a.active {
        border-color: rgba(198, 233, 204, 0.8);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(169, 218, 181, 0.14));
        color: #ffffff;
        font-weight: 700;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), 0 8px 18px rgba(14, 53, 32, 0.15);
    }

    .karyawan-sidebar nav a:focus-visible,
    .karyawan-sidebar nav .logout-form button:focus-visible {
        outline: 3px solid rgba(210, 241, 216, 0.95);
        outline-offset: 2px;
        color: #ffffff;
    }

    .karyawan-sidebar .logout-form {
        margin: 0;
    }

    .karyawan-sidebar nav a .menu-icon,
    .karyawan-sidebar nav .logout-form .menu-icon {
        display: inline-flex;
        width: 28px;
        min-width: 28px;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        line-height: 1;
    }

    .karyawan-sidebar nav a .menu-text,
    .karyawan-sidebar nav .logout-form .menu-text {
        min-width: 0;
        flex: 1;
        overflow-wrap: anywhere;
    }

    @media (max-width: 900px) {
        .karyawan-sidebar {
            width: 100%;
            max-width: 100%;
            padding: 18px 16px 14px;
            box-shadow: none;
        }

        .karyawan-sidebar .brand {
            padding-bottom: 18px;
        }

        .karyawan-sidebar nav {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }
    }
</style>
