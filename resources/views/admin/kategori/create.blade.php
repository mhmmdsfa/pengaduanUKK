<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Kategori</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef2f3; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; margin-bottom: 15px;}
        button { background-color: #0056b3; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background-color: #004494; }
        .back-link { text-decoration: none; color: #dc3545; font-weight: bold; float: right; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('admin.kategori.index') }}" class="back-link">X Batal</a>
        <h2>Tambah Kategori Baru</h2>
        <hr><br>

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <label>Nama Kategori Laporan:</label>
            <input type="text" name="ket_kategori" required placeholder="Contoh: Bullying, Fasilitas Rusak">
            <button type="submit">Simpan Kategori</button>
        </form>
    </div>
</body>
</html>