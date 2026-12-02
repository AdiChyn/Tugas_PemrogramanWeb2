<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $lab['nama_lab'] }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9; padding: 40px; color: #1e293b; }
        .card { max-width: 650px; margin: auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #2563eb; margin-top: 0; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
        .row { margin-bottom: 14px; line-height: 1.6; font-size: 15px; }
        .label { font-weight: bold; width: 175px; display: inline-block; color: #475569; }
        .badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; color: #ffffff; }
        .badge-tersedia { background-color: #16a34a; }
        .badge-maintenance { background-color: #dc2626; }
        .fasilitas-box { background: #f8fafc; padding: 16px; border-radius: 6px; border: 1px solid #cbd5e1; margin-top: 18px; line-height: 1.6; }
        .btn-kembali { display: inline-block; margin-top: 22px; background: #1e293b; color: #ffffff; padding: 9px 18px; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 500; }
        .btn-kembali:hover { background: #0f172a; }
    </style>
</head>
<body>
<div class="card">
    <h2>Rincian Inventaris Laboratorium</h2>

    <div class="row"><span class="label">Kode Laboratorium</span>: <b>{{ $lab['kode_lab'] }}</b></div>
    <div class="row"><span class="label">Nama Laboratorium</span>: {{ $lab['nama_lab'] }}</div>
    <div class="row"><span class="label">Penanggung Jawab</span>: {{ $lab['penanggung_jawab'] }}</div>
    <div class="row"><span class="label">Kapasitas Perangkat</span>: {{ $lab['kapasitas_pc'] }} Unit PC</div>
    <div class="row">
        <span class="label">Status Kesiapan</span>:
        @if ($lab['status'] === 'Tersedia')
            <span class="badge badge-tersedia">Tersedia</span>
        @else
            <span class="badge badge-maintenance">Sedang Maintenance</span>
        @endif
    </div>

    <div class="fasilitas-box">
        <b>Spesifikasi & Fasilitas Praktikum:</b><br>
        {{ $lab['fasilitas'] }}
    </div>

    <a href="{{ url('/laboratorium') }}" class="btn-kembali">&laquo; Kembali ke Direktori Laboratorium</a>
</div>
</body>
</html>