<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard E-Perpustakaan Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; padding: 40px; }
        .box { max-width: 680px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #1e3a8a; margin-top: 0; }
        .badge { padding: 5px 12px; border-radius: 12px; color: white; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .bg-pustakawan { background: #7c3aed; }
        .bg-anggota { background: #0284c7; }
        .menu-box { margin-top: 22px; padding: 18px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; }
        .btn { display: inline-block; padding: 10px 16px; background: #1e293b; color: white; text-decoration: none; border-radius: 6px; margin-right: 10px; font-size: 14px; font-weight: bold; }
        .btn-pustakawan { background: #7c3aed; }
        .btn-anggota { background: #0284c7; }
        .btn-logout { background: #dc2626; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-top: 22px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Selamat Datang di E-Perpustakaan, {{ Auth::user()->name }}!</h2>
    <p>
        Email Terdaftar: <b>{{ Auth::user()->email }}</b> <br><br>
        Status Hak Akses (Role):
        @if (Auth::user()->role === 'pustakawan')
            <span class="badge bg-pustakawan">Pustakawan</span>
        @else
            <span class="badge bg-anggota">Anggota</span>
        @endif
    </p>

    <div class="menu-box">
        <h4>Menu Layanan E-Perpustakaan:</h4>
        <a href="{{ url('/perpus/kelola-buku') }}" class="btn btn-pustakawan">Kelola Data Buku (Khusus Pustakawan)</a>
        <a href="{{ url('/perpus/pinjam-buku') }}" class="btn btn-anggota">Peminjaman Buku (Khusus Anggota)</a>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Keluar (Logout)</button>
    </form>
</div>
</body>
</html>