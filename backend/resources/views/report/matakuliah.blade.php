<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Tugas {{ $matkul->nama }}</title>
    <style>
        body { font-family: sans-serif; margin: 30px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        td { font-size: 0.9rem; }
        .footer { margin-top: 25px; text-align: center; font-size: 0.9rem; color: gray; }
    </style>
</head>
<body>
    <h2>Laporan Tugas Selesai<br>{{ $matkul->nama }}</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugas as $t)
            <tr>
                <td>{{ $t->judul }}</td>
                <td>{{ $t->deskripsi ?: '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($t->deadline)->format('d M Y - H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align:center;">Tidak ada tugas selesai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}
    </div>
</body>
</html>
