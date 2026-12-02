<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Portal E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; width: 400px; padding: 28px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; color: #334155; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 11px; background: #1e3a8a; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .error-box { background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; font-size: 13px; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Daftar Akun E-Perpustakaan</h2>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/perpus/register') }}">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>

        <label>Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required>

        <label>Password (Min. 6 Karakter)</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <label>Pilih Role Pengguna</label>
        <select name="role" required>
            <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota (Mahasiswa Peminjam Buku)</option>
            <option value="pustakawan" {{ old('role') == 'pustakawan' ? 'selected' : '' }}>Pustakawan (Pengelola Perpustakaan)</option>
        </select>

        <button type="submit">Daftar Akun</button>
    </form>

    <div class="link">
        Sudah memiliki akun? <a href="{{ url('/perpus/login') }}">Login di sini</a>
    </div>
</div>
</body>
</html>