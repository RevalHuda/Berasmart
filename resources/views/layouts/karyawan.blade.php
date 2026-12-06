<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Karyawan') | {{ config('app.name') }}</title>
    @stack('styles')
    @include('notifications._styles')
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f6f9f4 0%, #eef3ee 100%);
            color: #22352a;
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
        }

        .karyawan-layout {
            display: flex;
            min-height: 100vh;
        }

        .karyawan-main {
            min-width: 0;
            flex: 1;
        }

        .karyawan-topbar {
            position: relative;
            z-index: 100;
            display: flex;
            min-height: 82px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 28px;
            border-bottom: 1px solid #e3ebdf;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 20px rgba(27, 52, 35, 0.04);
            overflow: visible;
        }

        .karyawan-page-heading {
            min-width: 0;
        }

        .karyawan-page-heading h1 {
            margin: 0;
            color: #1d3b2d;
            font-size: clamp(22px, 1.7vw, 28px);
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .karyawan-page-heading p {
            margin: 5px 0 0;
            color: #68746b;
            font-size: 13px;
        }

        .karyawan-user {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            color: #5d6d63;
            font-size: 13px;
        }

        .karyawan-user strong {
            color: #203d2d;
            overflow-wrap: anywhere;
            font-weight: 700;
        }

        .karyawan-content {
            min-width: 0;
        }

        @media (max-width: 900px) {
            .karyawan-layout {
                display: block;
            }

            .karyawan-topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px 18px;
            }

            .karyawan-user {
                justify-content: flex-start;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <div class="karyawan-layout">
        @include('karyawan._sidebar')

        <div class="karyawan-main">
            <header class="karyawan-topbar">
                <div class="karyawan-page-heading">
                    <span class="dashboard-breadcrumb">Workspace <span aria-hidden="true">/</span> Operasional</span>
                    <h1>@yield('page-title', 'Dashboard Karyawan')</h1>
                    <p>@yield('page-description', 'Ruang kerja operasional toko.')</p>
                </div>

                <div class="karyawan-user">
                    <span class="dashboard-profile"><span class="dashboard-profile-mark" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span><small>Karyawan</small><strong>{{ auth()->user()->name }}</strong></span></span>
                    @include('notifications._menu')
                </div>
            </header>

            <div class="karyawan-content">
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
