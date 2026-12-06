<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Karyawan Toko - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 32px 20px;
            background: #f7f8f4;
            color: #24352b;
            font-family: Arial, sans-serif;
        }

        .auth-shell {
            width: min(100%, 820px);
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            border: 1px solid #e3e9e1;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 20px 55px rgba(29, 57, 36, 0.08);
            overflow: hidden;
        }

        .brand-panel {
            padding: 42px;
            background: #1f613b;
            color: #ffffff;
        }

        .brand {
            color: #ffffff;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
        }

        .brand-copy {
            margin-top: 80px;
        }

        .brand-copy h2 {
            margin: 0 0 12px;
            font-size: clamp(24px, 2.5vw, 32px);
            line-height: 1.2;
        }

        .brand-copy p {
            margin: 0;
            color: #dfeee4;
        }

        .form-panel {
            padding: 48px clamp(28px, 5vw, 60px);
        }

        .form-heading h1 {
            margin: 0 0 8px;
            font-size: clamp(26px, 3vw, 32px);
            color: #244b34;
        }

        .field + .field {
            margin-top: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #34483a;
            font-size: 13px;
            font-weight: 700;
        }

        input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 11px 13px;
            border: 1px solid #cbd5ce;
            border-radius: 8px;
            background: #ffffff;
            color: #24352b;
            font: inherit;
            font-size: 14px;
        }

        input:focus {
            border-color: #267447;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(38, 116, 71, 0.15);
        }

        .error {
            margin: 6px 0 0;
            color: #a52219;
            font-size: 12px;
        }

        .submit-button {
            display: inline-flex;
            width: 100%;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            margin-top: 24px;
            padding: 11px 16px;
            border: 1px solid #267447;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .form-links {
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e8ece6;
            font-size: 13px;
            text-align: right;
        }

        .text-link {
            color: #267447;
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 700px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 28px 26px;
            }

            .brand-copy {
                margin-top: 24px;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <main class="auth-shell">
        <aside class="brand-panel" aria-label="Tentang {{ config('app.name') }}">
            <a class="brand" href="{{ url('/') }}">{{ config('app.name') }}</a>
            <div class="brand-copy">
                <h2>Kelola toko dengan lebih cepat.</h2>
                <p>Masuk ke dashboard Karyawan Toko untuk memantau operasional harian.</p>
            </div>
        </aside>

        <section class="form-panel" aria-labelledby="login-heading">
            <div class="form-heading">
                <h1 id="login-heading">Masuk ke dashboard karyawan</h1>
            </div>

            <form action="{{ route('karyawan.login.process') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email Karyawan</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        required
                        autofocus
                    >
                    @error('email')
                        <p class="error" id="email-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                        required
                    >
                    @error('password')
                        <p class="error" id="password-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button class="submit-button" type="submit">Masuk ke Dashboard</button>
            </form>

            <div class="form-links">
                <a class="text-link" href="{{ url('/') }}">Kembali ke Beranda</a>
            </div>
        </section>
    </main>
</body>
</html>
