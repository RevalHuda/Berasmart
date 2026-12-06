<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan Toko | {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f7f8f4;
            color: #24352b;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main { min-width: 0; flex: 1; }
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
        .admin-topbar h1 { margin: 0; color: #24352b; font-size: 22px; }
        .admin-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            color: #526157;
            font-size: 13px;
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
            font-weight: 700;
            cursor: pointer;
        }
        main { max-width: 750px; margin: 35px auto; padding: 0 20px; }
        .form-card {
            padding: 30px;
            border: 1px solid #e5e9e2;
            border-radius: 12px;
            background: white;
        }
        .back-link {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            padding: 8px 12px;
            border: 1px solid #d7e3d9;
            border-radius: 7px;
            color: #267447;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        h1 { margin: 0 0 8px; }
        .subtitle { margin: 0 0 25px; color: #68746b; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 7px; font-weight: 700; }
        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cfd7ce;
            border-radius: 7px;
            font: inherit;
            background: white;
        }
        input:focus { outline: 2px solid #b9ddc3; border-color: #267447; }
        .error {
            margin-top: 5px;
            color: #b42318;
            font-size: 13px;
        }
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        .button,
        .button-secondary {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .button { background: #267447; color: white; }
        .button-secondary {
            background: #edf1eb;
            border-color: #dfe9e1;
            color: #35443a;
        }
        .muted { color: #68746b; font-size: 13px; }
        @media (max-width:700px){ .admin-layout{display:block;} .admin-topbar{flex-direction:column; align-items:flex-start; padding:16px;} main{padding:0 16px;} }
    </style>
    @include('_design-system')
</head>
<body>
<div class="admin-layout">
    @include('admin._sidebar')

    <div class="admin-main">
        <header class="admin-topbar">
            <h1>Edit Karyawan Toko</h1>
            <div class="admin-info">
                <span>Login sebagai</span>
                <strong>{{ auth()->user()->name }}</strong>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout">Keluar</button>
                </form>
            </div>
        </header>

        <main>
            <div class="form-card">
                <a href="{{ route('karyawan.index') }}" class="back-link">← Kembali</a>
                <h1>Perbarui Akun Karyawan</h1>
                <p class="subtitle">Ubah data dan password jika diperlukan.</p>

                <form action="{{ route('karyawan.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password">
                        <div class="muted">Kosongkan jika tidak ingin mengubah password.</div>
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
                    </div>

                    <div class="actions">
                        <button type="submit" class="button">Simpan Perubahan</button>
                        <a href="{{ route('karyawan.index') }}" class="button-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
