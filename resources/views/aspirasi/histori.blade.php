<!DOCTYPE html>
<html lang="id">
<head>
    <title>Histori Aspirasi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .search-box { margin-bottom: 20px; padding: 15px; background: #e9ecef; border-radius: 5px; }
        input[type="number"] { padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 15px; background-color: #333; color: white; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #0056b3; color: white; }
        .status-badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; color: white; }
        .status-menunggu { background-color: #ffc107; color: black; }
        .status-proses { background-color: #17a2b8; }
        .status-selesai { background-color: #28a745; }
        .back-link { text-decoration: none; color: #0056b3; font-weight: bold; margin-bottom: 15px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('home') }}" class="back-link"><< Kembali ke Menu Utama</a>
        <h2>Cek Histori & Status Laporan</h2>

        <div class="search-box">
            <form action="{{ route('aspirasi.histori') }}" method="GET">
                <label><b>Masukkan NIS Anda:</b></label>
                <input type="number" name="nis" value="{{ $nis }}" required>
                <button type="submit">Cari Laporan</button>
            </form>
        </div>

        @if($nis && count($histori) > 0)
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Laporan</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Umpan Balik (Admin)</th>
                </tr>
                @foreach($histori as $item)
                <tr>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->kategori->ket_kategori ?? '-' }}</td>
                    <td>{{ $item->ket }}</td>
                    <td>
                        @if($item->foto) <img src="{{ asset('storage/' . $item->foto) }}" width="60" style="border-radius:4px;"> @else - @endif
                    </td>
                    <td>
                        @php $stat = $item->aspirasi->status ?? 'Menunggu'; @endphp
                        <span class="status-badge status-{{ strtolower($stat) }}">{{ $stat }}</span>
                    </td>
                    <td>{{ $item->aspirasi->feedback ?? '-' }}</td>
                </tr>
                @endforeach
            </table>
        @elseif($nis)
            <p style="color: red;"><i>Tidak ada laporan ditemukan untuk NIS: {{ $nis }}</i></p>
        @endif
    </div>
</body>
</html>