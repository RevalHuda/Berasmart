<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Owner') | {{ config('app.name') }}</title>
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

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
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

        .admin-topbar h1 {
            margin: 0;
            color: #1d3b2d;
            font-size: clamp(22px, 1.7vw, 28px);
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .admin-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            color: #5d6d63;
            font-size: 13px;
        }

        .admin-info strong {
            color: #203d2d;
            overflow-wrap: anywhere;
            font-weight: 700;
        }

        .admin-info form {
            margin: 0;
        }

        .logout {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border: 1px solid rgba(179, 62, 58, 0.18);
            border-radius: 10px;
            background: linear-gradient(135deg, #fff3f2, #ffe4e1);
            color: #b42318;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .owner-content {
            min-width: 0;
        }

        @media (max-width: 900px) {
            .admin-layout {
                display: block;
            }

            .admin-topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 16px 18px;
            }

            .admin-info {
                justify-content: flex-start;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <div class="admin-layout">
        @include('admin._sidebar')

        <div class="admin-main">
            <header class="admin-topbar">
                <h1>@yield('page-title', 'Dashboard Owner')</h1>
                <div class="admin-info">
                    <span>Login sebagai</span>
                    <strong>{{ auth()->user()->name }}</strong>
                    @include('notifications._menu')
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="owner-content">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
