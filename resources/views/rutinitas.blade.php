<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial‑scale=1.0">
    <title>Daftar Rutinitas Harian</title>
    <style>
        body {
            font-family: Arial, sans‑serif;
            max‑width: 600px;
            margin: 30px auto;
            padding: 0 20px;
        }
        table {
            width: 100%;
            border‑collapse: collapse;
            margin‑top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text‑align: left;
        }
        th {
            background‑color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Rutinitas Harian Saya</h1>
    <table>
        <tr>
            <th>Waktu</th>
            <th>Kegiatan</th>
        </tr>
        @foreach($daftarRutinitas as $item)
        <tr>
            <td>{{ $item['waktu'] }}</td>
            <td>{{ $item['kegiatan'] }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>