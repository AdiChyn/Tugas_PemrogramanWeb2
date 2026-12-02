<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * {
            font-family: DejaVu Sans, sans-serif;
        }

        body {
            font-size: 10px;
            color: #222;
            margin: 20px;
        }

        h2 {
            text-align: center;
            margin: 0 0 4px;
            font-size: 16px;
        }

        .sub {
            text-align: center;
            color: #666;
            margin-bottom: 14px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 5px 6px;
            text-align: left;
        }

        th {
            background: #e8e8e8;
            font-weight: bold;
        }

        td.center {
            text-align: center;
        }

        td.right {
            text-align: right;
        }

        .empty {
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>
    <h2>{{ $title }}</h2>
    <div class="sub">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                @foreach($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" class="empty">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
