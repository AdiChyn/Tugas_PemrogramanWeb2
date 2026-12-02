<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; margin: 0; padding: 30px; color: #1e293b; }
        .container { max-width: 980px; margin: auto; background: #ffffff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #0f172a; margin-top: 0; border-bottom: 3px solid #2563eb; padding-bottom: 12px; font-size: 24px; }
        .filter-nav { margin-bottom: 18px; display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: bold; background: #e2e8f0; color: #334155; }
        .filter-btn:hover { background: #cbd5e1; }
        .filter-btn.active { background: #2563eb; color: #ffffff; }
        .info-box { background: #eff6ff; border-left: 4px solid #2563eb; padding: 14px 16px; margin-bottom: 20px; border-radius: 4px; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #1e293b; color: #ffffff; font-size: 14px; }
        tr:hover { background-color: #f8fafc; }
        .badge { padding: 5px 11px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #ffffff; display: inline-block; }
        .badge-tersedia { background-color: #16a34a; }
        .badge-maintenance { background-color: #dc2626; }
        .btn-detail { background-color: #0284c7; color: #ffffff; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; font-weight: 500; }
        .btn-detail:hover { background-color: #0369a1; }
    </style>
</head>
<body>
<div class="container">
    <h1>{{ $judul_halaman }}</h1>

    <div class="filter-nav">
        <a href="{{ url('/laboratorium') }}" class="filter-btn {{ $filter_aktif === 'Semua' ? 'active' : '' }}">Semua Lab</a>
        <a href="{{ url('/laboratorium/status/Tersedia') }}" class="filter-btn {{ strtolower($filter_aktif) === 'tersedia' ? 'active' : '' }}">Tersedia</a>
        <a href="{{ url('/laboratorium/status/Maintenance') }}" class="filter-btn {{ strtolower($filter_aktif) === 'sedang maintenance' ? 'active' : '' }}">Maintenance</a>
    </div>

    <div class="info-box">
        Menampilkan <b>{{ count($daftar_lab) }} Ruang Laboratorium</b> dengan total akumulasi kapasitas <b>{{ $total_pc }} Unit PC</b>.
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Lab</th>
                <th>Nama Laboratorium</th>
                <th>Penanggung Jawab</th>
                <th>Kapasitas PC</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_lab as $lab)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $lab['kode_lab'] }}</b></td>
                    <td>{{ $lab['nama_lab'] }}</td>
                    <td>{{ $lab['penanggung_jawab'] }}</td>
                    <td>{{ $lab['kapasitas_pc'] }} Unit</td>
                    <td>
                        @if ($lab['status'] === 'Tersedia')
                            <span class="badge badge-tersedia">Tersedia</span>
                        @else
                            <span class="badge badge-maintenance">Sedang Maintenance</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #64748b;">
                        Tidak ada data laboratorium untuk status tersebut.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>