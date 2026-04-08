<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #eef2f3; margin: 0; }
        .header { background-color: #0056b3; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header a, .header button { color: white; text-decoration: none; background: none; border: 1px solid white; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .header a:hover, .header button:hover { background: white; color: #0056b3; }
        .nav { background: #333; padding: 10px 30px; }
        .nav a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .nav a:hover { text-decoration: underline; }
        .container { padding: 30px; }
        .filter-box { background: white; padding: 15px; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .filter-box input, .filter-box select { padding: 8px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-filter { background: #28a745; color: white; border: none; padding: 9px 15px; border-radius: 4px; cursor: pointer; }
        .btn-reset { text-decoration: none; color: #dc3545; margin-left: 10px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        .btn-action { text-decoration: none; background: #ffc107; color: black; padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Administrator Panel</h2>
        <div>
            Halo, {{ Auth::user()->username }}!
            <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left:15px;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="nav">
        <a href="{{ route('dashboard') }}">Data Laporan</a>
        <a href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
    </div>

    <div class="container">
        <div class="filter-box">
            <form action="{{ route('dashboard') }}" method="GET">
                <label>Tanggal: </label><input type="date" name="tanggal">
                <label>Bulan: </label><input type="number" name="bulan" min="1" max="12" placeholder="1-12">
                <label>Siswa: </label>
                <select name="nis">
                    <option value="">-- Semua Siswa --</option>
                    @foreach($siswa as $s) <option value="{{ $s->nis }}">{{ $s->nis }}</option> @endforeach
                </select>
                <label>Kategori: </label>
                <select name="id_kategori">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategori as $k) <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option> @endforeach
                </select>
                <button type="submit" class="btn-filter">Terapkan Filter</button>
                <a href="{{ route('dashboard') }}" class="btn-reset">Reset</a>
            </form>
        </div>

        <table>
            <tr>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Kategori</th>
                <th>Isi Laporan</th>
                <th>Bukti Foto</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach($laporan as $item)
            <tr>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->nis }}</td>
                <td>{{ $item->kategori->ket_kategori ?? '-' }}</td>
                <td>{{ $item->ket }}</td>
                <td>@if($item->foto) <a href="{{ asset('storage/' . $item->foto) }}" target="_blank" style="color: blue;">Lihat Foto</a> @else - @endif</td>
                <td><b>{{ $item->aspirasi->status ?? 'Menunggu' }}</b></td>
                <td><a href="{{ route('admin.tanggapi', $item->id_pelaporan) }}" class="btn-action">Beri Tanggapan</a></td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>