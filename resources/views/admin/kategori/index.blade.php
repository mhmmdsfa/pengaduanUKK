<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Kategori</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef2f3; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .btn-add { background-color: #0056b3; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        .back-link { text-decoration: none; color: #333; font-weight: bold; display: block; margin-bottom: 20px;}
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('dashboard') }}" class="back-link"><< Kembali ke Dashboard</a>

        <div class="header-box">
            <h2>Data Kategori Laporan</h2>
            <a href="{{ route('admin.kategori.create') }}" class="btn-add">+ Tambah Kategori</a>
        </div>

        <table>
            <tr>
                <th width="100">ID Kategori</th>
                <th>Nama / Keterangan Kategori</th>
            </tr>
            @foreach($kategori as $item)
            <tr>
                <td>{{ $item->id_kategori }}</td>
                <td>{{ $item->ket_kategori }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>