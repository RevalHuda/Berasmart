<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - {{ config('app.name') }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            min-height: 100svh;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 32px 20px;
            background: #f7f8f4;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.5;
        }

        .auth-shell {
            display: grid;
            width: min(100%, 1040px);
            min-width: 0;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
            overflow: hidden;
            border: 1px solid #e3e9e1;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 20px 55px #1d392414;
        }

        .brand-panel {
            position: relative;
            display: flex;
            min-width: 0;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 42px;
            background: #1f613b;
            color: #ffffff;
        }

        .brand-panel::after {
            position: absolute;
            right: -100px;
            bottom: -130px;
            width: 300px;
            height: 300px;
            border: 1px solid #ffffff24;
            border-radius: 50%;
            box-shadow: 0 0 0 36px #ffffff0d, 0 0 0 72px #ffffff08;
            content: "";
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 1;
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.04em;
            text-decoration: none;
        }

        .brand-mark {
            display: inline-grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid #ffffff66;
            border-radius: 11px;
            background: #ffffff1a;
            font-size: 13px;
            letter-spacing: 0;
        }

        .brand-copy {
            position: relative;
            z-index: 1;
            max-width: 340px;
            margin-top: 88px;
        }

        .brand-copy .eyebrow {
            margin: 0 0 12px;
            color: #d1e8d5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .brand-copy h2 {
            margin: 0 0 12px;
            font-size: clamp(26px, 3vw, 34px);
            line-height: 1.2;
        }

        .brand-copy p:last-child {
            max-width: 310px;
            margin: 0;
            color: #e1eee3;
            font-size: 14px;
        }

        .brand-footnote {
            position: relative;
            z-index: 1;
            margin: 36px 0 0;
            color: #d1e8d5;
            font-size: 12px;
        }

        .form-panel {
            min-width: 0;
            padding: 42px clamp(28px, 5vw, 56px);
        }

        .form-heading {
            margin-bottom: 25px;
        }

        .form-heading h1 {
            margin: 0 0 8px;
            color: #244b34;
            font-size: clamp(26px, 3vw, 32px);
            line-height: 1.2;
        }

        .form-heading p {
            margin: 0;
            color: #68746b;
            font-size: 14px;
        }

        .field-grid {
            display: grid;
            min-width: 0;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 16px;
        }

        .field {
            min-width: 0;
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
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input::placeholder {
            color: #929d95;
        }

        input:focus {
            border-color: #267447;
            outline: 0;
            box-shadow: 0 0 0 3px #26744724;
        }

        input[aria-invalid="true"] {
            border-color: #b42318;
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
            margin-top: 25px;
            padding: 11px 16px;
            border: 1px solid #267447;
            border-radius: 8px;
            background: #267447;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .submit-button:hover {
            border-color: #1c5d38;
            background: #1c5d38;
        }

        .submit-button:focus-visible,
        .text-link:focus-visible,
        .brand:focus-visible {
            outline: 3px solid #8dbb98;
            outline-offset: 3px;
        }

        .form-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 18px;
            margin-top: 21px;
            padding-top: 18px;
            border-top: 1px solid #e8ece6;
            font-size: 13px;
        }

        .text-link {
            color: #267447;
            font-weight: 700;
            text-decoration: none;
        }

        .text-link:hover {
            color: #1c5d38;
            text-decoration: underline;
        }

        @media (max-width: 700px) {
            body {
                padding: 18px 14px;
            }

            .auth-shell {
                width: min(100%, 520px);
                grid-template-columns: minmax(0, 1fr);
                border-radius: 16px;
            }

            .brand-panel {
                min-height: 190px;
                padding: 24px 26px;
            }

            .brand-copy {
                max-width: 420px;
                margin-top: 24px;
            }

            .brand-copy h2 {
                margin-bottom: 7px;
                font-size: 24px;
            }

            .brand-copy p:last-child {
                font-size: 13px;
            }

            .brand-footnote {
                display: none;
            }

            .form-panel {
                padding: 30px 26px 28px;
            }

            .form-heading {
                margin-bottom: 22px;
            }

            .field-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 17px;
            }
        }

        @media (max-width: 380px) {
            .brand-panel {
                padding: 22px 20px;
            }

            .form-panel {
                padding: 26px 20px 24px;
            }

            .form-links {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    @include('_design-system')
</head>
<body>
    <main class="auth-shell">
        <aside class="brand-panel" aria-label="Tentang {{ config('app.name') }}">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true">BM</span>
                <span>{{ config('app.name') }}</span>
            </a>

            <div class="brand-copy">
                <p class="eyebrow">Belanja beras lebih mudah</p>
                <h2>Pilihan beras untuk rumah dan usaha.</h2>
                <p>Daftarkan akun untuk menjelajahi produk dan mengelola pesanan Anda.</p>
            </div>

            <p class="brand-footnote">Beras berkualitas untuk kebutuhan Anda.</p>
        </aside>

        <section class="form-panel" aria-labelledby="register-heading">
            <div class="form-heading">
                <h1 id="register-heading">Daftar sebagai pelanggan</h1>
                <p>Lengkapi informasi berikut untuk membuat akun {{ config('app.name') }}.</p>
            </div>

            <form action="{{ route('pelanggan.register.process') }}" method="POST">
                @csrf

                <div class="field-grid">
                    <div class="field">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap"
                            autocomplete="name"
                            @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
                            required
                            autofocus
                        >
                        @error('name')
                            <p class="error" id="name-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                            required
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
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                            required
                        >
                        @error('password')
                            <p class="error" id="password-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            @if ($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif
                            required
                        >
                        @error('password_confirmation')
                            <p class="error" id="password-confirmation-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button class="submit-button" type="submit">Buat Akun</button>
            </form>

            <div class="form-links">
                <a class="text-link" href="{{ route('pelanggan.login') }}">Sudah punya akun? Masuk</a>
                <a class="text-link" href="{{ url('/') }}">Kembali ke beranda</a>
            </div>
        </section>
    </main>
</body>
</html>
