<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Kursus</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; }
        h2 { font-size: 20px; margin: 0 0 4px; }
        p { margin: 0 0 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #000; }
        th { padding: 8px 6px; background: #eee; text-align: center; }
        td { padding: 6px; vertical-align: top; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Laporan Data Kursus - CourseHub</h2>
    <p>Dicetak pada {{ now()->format('d-m-Y H:i') }} &middot; Total {{ $courses->count() }} kursus</p>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Instruktur</th>
                <th>Durasi</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->category }}</td>
                    <td>{{ $course->instructor }}</td>
                    <td>{{ $course->duration }}</td>
                    <td class="text-right">{{ $course->formatted_price }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
