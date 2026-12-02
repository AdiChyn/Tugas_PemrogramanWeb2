<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Portal E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: white; width: 380px; padding: 28px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; color: #334155; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 11px; background: #0f766e; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        button:hover { background: #115e59; }
        .alert-sukses { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 12px; }
        .alert-error { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 12px; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login E-Perpustakaan</h2>

    @if (session('sukses'))
        <div class="alert-sukses">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/perpus/login') }}">
        @csrf
        <label>Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email terdaftar" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Masuk Portal</button>
    </form>

    <div class="link">
        Belum punya akun? <a href="{{ url('/perpus/register') }}">Registrasi Sekarang</a>
    </div>
</div>
</body>
</html>