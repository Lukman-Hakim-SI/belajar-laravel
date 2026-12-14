<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadwal Harian</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        body {
            font-family: 'Arial', sans‑serif;
            background-color: #fff0f5;
            padding: 40px 20px;
        }
        .kotak {
            max-width: 620px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius:16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            text-align:center;
            color:#c2185b;
            margin-bottom:25px;
        }
        table {
            width:100%;
            border-collapse: collapse;
        }
        th {
            background‑color:#e91e63;
            color:white;
            padding:12px;
        }
        td {
            padding:12px;
            border‑bottom:1px solid #f8c8dc;
            color:#424242;
        }
        tr:hover {
            background‑color:#ffe4ec;
        }
    </style>
</head>
<body>
    <div class="kotak">
        <h1>📅 Jadwal Harian Saya</h1>
        <table>
            <tr>
                <th>Waktu</th>
                <th>Kegiatan</th>
            </tr>
            @foreach($daftarJadwal as $item)
            <tr>
                <td>{{ $item['waktu'] }}</td>
                <td>{{ $item['kegiatan'] }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>