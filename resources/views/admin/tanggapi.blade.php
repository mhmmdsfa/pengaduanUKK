<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tanggapi Laporan</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef2f3; padding: 30px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .detail-box { background: #f8f9fa; padding: 15px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 20px; }
        .detail-box p { margin: 5px 0; }
        label { display: block; font-weight: bold; margin-bottom: 5px; margin-top: 15px;}
        select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 15px;}
        button:hover { background-color: #218838; }
        .back-link { text-decoration: none; color: #0056b3; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('dashboard') }}" class="back-link"><< Kembali ke Dashboard</a>
        <h2>Beri Tanggapan Laporan</h2>

        <div class="detail-box">
            <p><strong>Isi Laporan:</strong> {{ $data->ket }}</p>
            <p><strong>Lokasi:</strong> {{ $data->lokasi }}</p>
            <p><strong>Bukti Foto:</strong></p>
            @if($data->foto) <img src="{{ asset('storage/' . $data->foto) }}" width="200" style="border:1px solid #ccc;"> @else <i>Tidak ada foto.</i> @endif
        </div>

        <form action="{{ route('admin.simpan_tanggapan', $data->id_pelaporan) }}" method="POST">
            @csrf
            <label>Pilih Status Penyelesaian:</label>
            <select name="status" required>
                <option value="Menunggu" {{ ($data->aspirasi->status ?? '') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Proses" {{ ($data->aspirasi->status ?? '') == 'Proses' ? 'selected' : '' }}>Proses</option>
                <option value="Selesai" {{ ($data->aspirasi->status ?? '') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <label>Umpan Balik (Feedback):</label>
            <textarea name="feedback" rows="4" required>{{ $data->aspirasi->feedback ?? '' }}</textarea>

            <button type="submit">Simpan Tanggapan</button>
        </form>
    </div>
</body>
</html>