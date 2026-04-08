<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Aspirasi Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 50px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #333; margin-bottom: 5px; }
        p { color: #666; margin-bottom: 25px; }
        .btn { display: block; width: 100%; padding: 12px; margin-bottom: 15px; text-decoration: none; border-radius: 5px; font-weight: bold; box-sizing: border-box; }
        .btn-primary { background-color: #0056b3; color: white; }
        .btn-primary:hover { background-color: #004494; }
        .btn-secondary { background-color: #e2e8f0; color: #333; }
        .btn-secondary:hover { background-color: #cbd5e1; }
        .admin-link { display: block; margin-top: 20px; font-size: 14px; color: #0056b3; text-decoration: none; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Layanan Aspirasi Sekolah</h1>
        <p>Sampaikan laporan dan aspirasi Anda di sini.</p>

        <a href="{{ route('aspirasi.create') }}" class="btn btn-primary">+ Input Aspirasi Baru</a>
        <a href="{{ route('aspirasi.histori') }}" class="btn btn-secondary">Cek Histori & Status Laporan</a>

        <a href="{{ route('login') }}" class="admin-link">Login sebagai Admin / Petugas</a>
    </div>
</body>
</html>