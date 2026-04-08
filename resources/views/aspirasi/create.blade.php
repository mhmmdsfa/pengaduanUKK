<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Aspirasi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #333; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #0056b3; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #004494; }
        .back-link { text-decoration: none; color: #dc3545; font-weight: bold; float: right; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('home') }}" class="back-link">X Batal</a>
        <h2>Form Input Aspirasi</h2>
        <hr><br>

        <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Pilih NIS Anda:</label>
                <select name="nis" required>
                    <option value="">-- Pilih NIS --</option>
                    @foreach($siswa as $s) <option value="{{ $s->nis }}">{{ $s->nis }} (Kelas: {{ $s->kelas }})</option> @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Kategori:</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k) <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option> @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Lokasi Kejadian:</label>
                <input type="text" name="lokasi" required>
            </div>

            <div class="form-group">
                <label>Keterangan / Detail Aspirasi:</label>
                <textarea name="ket" rows="5" required></textarea>
            </div>

            <div class="form-group">
                <label>Upload Bukti Foto (Opsional):</label>
                <input type="file" name="foto" accept="image/*">
            </div>

            <button type="submit">Simpan Aspirasi</button>
        </form>
    </div>
</body>
</html>