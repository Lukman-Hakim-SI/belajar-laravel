<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{
            font-family:Arial,sans‑serif;
            background:#f0f8ff;
            padding:30px 15px;
        }
        .wadah{
            max‑width:700px;
            margin:0 auto;
            background:#fff;
            padding:25px;
            border‑radius:16px;
            box‑shadow:0 4px 12px rgba(0,0,0,0.1);
        }
        h1,h2{
            text‑align:center;
            color:#1a237e;
            margin‑bottom:20px;
        }
        .form‑group{
            margin‑bottom:15px;
        }
        label{
            display:block;
            margin‑bottom:5px;
            color:#222;
        }
        input,textarea{
            width:100%;
            padding:10px;
            border:1px solid #ccc;
            border‑radius:8px;
        }
        button{
            width:100%;
            padding:12px;
            background‑color:#3949ab;
            color:white;
            border:none;
            border‑radius:8px;
            font‑size:16px;
        }
        table{
            width:100%;
            border‑collapse:collapse;
            margin‑top:30px;
        }
        th{
            background‑color:#3949ab;
            color:white;
            padding:12px;
        }
        td{
            padding:12px;
            border‑bottom:1px solid #ddd;
        }
        tr:hover{
            background‑color:#e8eaf6;
        }
    </style>
</head>
<body>
    <div class="wadah">
        <h1>📋 Data Siswa</h1>

        <h2>Isi Form</h2>
        <form action="{{ route('datasiswa') }}" method="POST">
            @csrf
            <div class="form‑group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form‑group">
                <label>Kelas</label>
                <input type="text" name="kelas" required>
            </div>
            <div class="form‑group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" required></textarea>
            </div>
            <button type="submit">Simpan Data</button>
        </form>

        <h2>Daftar Siswa</h2>
        <table>
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Alamat</th>
            </tr>
            @foreach($daftarSiswa as $s)
            <tr>
                <td>{{ $s['nama'] }}</td>
                <td>{{ $s['kelas'] }}</td>
                <td>{{ $s['alamat'] }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>