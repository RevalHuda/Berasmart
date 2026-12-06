<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Beras - {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f8f4;
            color: #26352d;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 245px;
            flex: 0 0 245px;
            padding: 25px 16px;
            background: #185b3b;
            color: #ffffff;
        }

        .admin-sidebar .brand {
            padding: 0 12px 28px;
            font-size: 25px;
            font-weight: 700;
        }

        .admin-sidebar small {
            display: block;
            margin: 0 12px 12px;
            color: #c5e3d1;
            font-size: 11px;
            text-transform: uppercase;
        }

        .admin-sidebar nav {
            display: grid;
            gap: 5px;
        }

        .admin-sidebar nav a {
            padding: 12px;
            border-radius: 8px;
            color: #edf8f0;
            font-size: 14px;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .admin-sidebar nav a:hover,
        .admin-sidebar nav a.active {
            background: #28774e;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
        }

        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 28px;
            border-bottom: 1px solid #e5ebe6;
            background: #ffffff;
        }

        .admin-topbar h1 {
            margin: 0;
            color: #244b34;
            font-size: 18px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            color: #526157;
            font-size: 13px;
        }

        .admin-info form,
        .customer-nav form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border: 1px solid #e7b8b5;
            border-radius: 999px;
            background: #fff1f0;
            color: #a52219;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #fde7e5;
        }

        .customer-header {
            border-bottom: 1px solid #e7e9e2;
            background: #ffffff;
        }

        .customer-header-inner {
            display: flex;
            width: min(100%, 1320px);
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            margin: 0 auto;
            padding: 14px 24px;
        }

        .customer-brand {
            color: #267447;
            font-size: 25px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .customer-nav {
            display: flex;
            min-width: 0;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 5px 16px;
        }

        .customer-nav a {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            color: #35443a;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .customer-nav a:hover,
        .customer-nav a[aria-current="page"] {
            color: #267447;
        }

        .customer-nav .nav-user {
            color: #34483a;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        main {
            width: min(100%, 1180px);
            margin: 0 auto;
            padding: 34px 24px 56px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 23px;
        }

        .eyebrow {
            display: block;
            margin-bottom: 5px;
            color: #267447;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .page-heading h1 {
            margin: 0 0 5px;
            color: #244b34;
            font-size: clamp(28px, 3vw, 36px);
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .page-heading p {
            max-width: 700px;
            margin: 0;
            color: #68746b;
        }

        .panel {
            margin-bottom: 22px;
            padding: 26px;
            border: 1px solid #e5e9e2;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 5px 18px #24352b0a;
        }

        .panel-heading {
            margin-bottom: 22px;
        }

        .panel-heading h2,
        .results-heading h2 {
            margin: 0 0 6px;
            color: #244b34;
            font-size: 21px;
            line-height: 1.3;
        }

        .panel-heading p,
        .results-heading p {
            margin: 0;
            color: #68746b;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            display: grid;
            min-width: 0;
            align-content: start;
            gap: 7px;
        }

        label {
            color: #34483a;
            font-size: 13px;
            font-weight: 700;
        }

        input,
        select {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cbd5ce;
            border-radius: 8px;
            background: #ffffff;
            color: #24352b;
            font: inherit;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input::placeholder {
            color: #929d95;
        }

        input:focus,
        select:focus {
            border-color: #267447;
            outline: 0;
            box-shadow: 0 0 0 3px #26744724;
        }

        input[aria-invalid="true"],
        select[aria-invalid="true"] {
            border-color: #b42318;
        }

        .field-hint {
            margin: 0;
            color: #758078;
            font-size: 12px;
        }

        .error {
            margin: 0;
            color: #a52219;
            font-size: 12px;
        }

        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .button,
        .back-link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .button {
            background: #267447;
            color: #ffffff;
            cursor: pointer;
        }

        .button:hover {
            background: #1c5d38;
        }

        .back-link {
            flex: 0 0 auto;
            border-color: #c4d9c7;
            background: #edf4e9;
            color: #267447;
        }

        .back-link:hover {
            border-color: #a9c9ae;
            background: #e1eee0;
        }

        .button:focus-visible,
        .back-link:focus-visible,
        .customer-brand:focus-visible,
        .customer-nav a:focus-visible,
        .admin-sidebar nav a:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        .results-heading {
            margin-bottom: 18px;
        }

        .criteria {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .criteria-item {
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #dce9d9;
            border-radius: 9px;
            background: #f4f8f1;
        }

        .criteria-item span {
            display: block;
            margin-bottom: 3px;
            color: #68746b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .criteria-item strong {
            display: block;
            color: #244b34;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .empty {
            padding: 18px;
            border: 1px solid #ead9b8;
            border-radius: 10px;
            background: #fff8eb;
            color: #594a30;
        }

        .empty strong {
            display: block;
            margin-bottom: 4px;
            color: #634b22;
        }

        .empty p {
            margin: 0;
            font-size: 14px;
        }

        .result-summary {
            margin: 0 0 14px;
            color: #68746b;
            font-size: 14px;
        }

        .table-wrapper {
            max-width: 100%;
            overflow-x: auto;
            border: 1px solid #e5e9e2;
            border-radius: 10px;
            overscroll-behavior-x: contain;
        }

        table {
            width: 100%;
            min-width: 820px;
            border-collapse: collapse;
            background: #ffffff;
        }

        th,
        td {
            padding: 13px 14px;
            border-bottom: 1px solid #e8ece6;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }

        th {
            background: #f0f6ed;
            color: #34483a;
            font-size: 12px;
            font-weight: 700;
        }

        td {
            color: #4c5b50;
            font-size: 13px;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fbfcfa;
        }

        td.product-name {
            color: #244b34;
            font-weight: 700;
        }

        .score {
            color: #267447;
            font-weight: 700;
        }

        .recommendation-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: 18px;
        }

        .recommendation-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e1e9df;
            border-radius: 16px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfcf9 100%);
            box-shadow: 0 10px 24px rgba(36, 54, 44, 0.045);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .recommendation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(36, 74, 49, 0.09);
        }

        .recommendation-image {
            display: grid;
            height: 190px;
            place-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, #f3f7ef, #eaf2e8);
            color: #68746b;
            font-size: 13px;
            text-align: center;
        }

        .recommendation-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .recommendation-card-content {
            display: flex;
            min-width: 0;
            flex: 1;
            flex-direction: column;
            padding: 18px;
        }

        .product-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .product-tags span {
            padding: 4px 9px;
            border: 1px solid #d6e5d7;
            border-radius: 999px;
            background: #f0f6ed;
            color: #286341;
            font-size: 11px;
            font-weight: 700;
        }

        .recommendation-card h3 {
            margin: 12px 0 14px;
            color: #244b34;
            font-size: 18px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .product-specs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 10px;
            margin: 0;
        }

        .product-specs div {
            min-width: 0;
        }

        .product-specs dt,
        .recommendation-total span {
            color: #718076;
            font-size: 11px;
        }

        .product-specs dd {
            margin: 2px 0 0;
            color: #34483a;
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .recommendation-card-footer {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #e9eee7;
        }

        .recommendation-total strong {
            display: block;
            color: #1d6540;
            font-size: 18px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .score-badge {
            flex: 0 0 auto;
            padding: 6px 9px;
            border: 1px solid #cde2d0;
            border-radius: 999px;
            background: #eaf5eb;
            color: #1e6841;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .detail-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            margin-top: 16px;
            padding: 9px 14px;
            border: 1px solid #267447;
            border-radius: 9px;
            background: #267447;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .detail-button:hover {
            border-color: #1c5d38;
            background: #1c5d38;
        }

        .detail-button:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        @media (max-width: 900px) {
            .customer-header-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .customer-nav {
                justify-content: flex-start;
            }

            .criteria {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .recommendation-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .admin-layout {
                display: block;
            }

            .admin-sidebar {
                width: 100%;
                padding: 18px 16px;
            }

            .admin-sidebar .brand {
                padding-bottom: 16px;
            }

            .admin-sidebar nav {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-topbar {
                align-items: flex-start;
                flex-wrap: wrap;
                padding: 16px 20px;
            }

            .admin-info {
                justify-content: flex-start;
            }
        }

        @media (max-width: 650px) {
            main {
                padding: 26px 16px 40px;
            }

            .customer-header-inner {
                padding: 13px 16px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }

            .panel {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .button-row .button {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .criteria {
                grid-template-columns: minmax(0, 1fr);
            }

            .recommendation-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .customer-nav {
                gap: 2px 12px;
            }

            .admin-sidebar nav {
                grid-template-columns: minmax(0, 1fr);
            }

            .panel {
                padding: 17px;
            }

            .back-link {
                width: 100%;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    @if (auth()->user()->role === 'admin')
        <div class="admin-layout">
            @include('admin._sidebar')

            <div class="admin-main">
                <header class="admin-topbar">
                    <h1>Sistem Rekomendasi Beras</h1>

                    <div class="admin-info">
                        <span>Login sebagai</span>
                        <strong>{{ auth()->user()->name }}</strong>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-button">Keluar</button>
                        </form>
                    </div>
                </header>

                <main>
                    @include('rekomendasi._content')
                </main>
            </div>
        </div>
    @else
        <header class="customer-header">
            <div class="customer-header-inner">
                <a class="customer-brand" href="{{ route('beranda') }}">{{ config('app.name') }}</a>

                <nav class="customer-nav" aria-label="Navigasi pelanggan">
                    <span class="nav-user">{{ auth()->user()->name }}</span>
                    <a href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                    <a href="{{ route('katalog.index') }}">Katalog Produk</a>
                    <a href="{{ route('rekomendasi.index') }}" aria-current="page">Rekomendasi Beras</a>
                    <a href="{{ route('pesanan.index') }}">Riwayat Pesanan</a>
                    <a href="{{ route('keranjang.index') }}">Keranjang</a>
                    <form action="{{ route('pelanggan.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button">Keluar</button>
                    </form>
                </nav>
            </div>
        </header>

        <main>
            @include('rekomendasi._content')
        </main>
    @endif
</body>
</html>
