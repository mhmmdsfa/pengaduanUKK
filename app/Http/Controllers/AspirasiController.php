<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Siswa;
use App\Models\Kategori;

class AspirasiController extends Controller
{
    // Menampilkan halaman utama / beranda untuk antarmuka publik (Siswa).
    public function index()
    {
        return view('aspirasi.index');
    }

    // Mengambil data master (Siswa & Kategori) dari database lalu menampilkannya ke dalam form input aspirasi.
    public function create()
    {
        $siswa = Siswa::all();
        $kategori = Kategori::all();
        return view('aspirasi.create', compact('siswa', 'kategori'));
    }

    // Memproses data kiriman form: melakukan validasi gambar, mengunggah file foto, membuat ID acak,
    //menyimpan data pelaporan, membuat status awal laporan ("Menunggu"), lalu mengarahkan siswa ke halaman histori.
    public function store(Request $request)
    {
        // Validasi input tambahan untuk gambar (maksimal 2MB)
        $request->validate([
            'foto' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $id_pelaporan = rand(10000, 99999);
        $id_aspirasi = rand(10000, 99999);

        // Proses Upload Foto jika ada
        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            // Simpan ke folder storage/app/public/bukti_laporan
            $pathFoto = $file->store('bukti_laporan', 'public');
        }

        InputAspirasi::create([
            'id_pelaporan' => $id_pelaporan,
            'nis' => $request->nis,
            'id_kategori' => $request->id_kategori,
            'tanggal' => date('Y-m-d'),
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'foto' => $pathFoto, // ---> Simpan path foto ke database
        ]);

        Aspirasi::create([
            'id_aspirasi' => $id_aspirasi,
            'status' => 'Menunggu',
            'id_pelaporan' => $id_pelaporan,
            'feedback' => 'Belum ada tanggapan',
        ]);

        return redirect()->route('aspirasi.histori', ['nis' => $request->nis]);
    }

    // Mencari dan menampilkan riwayat laporan beserta detail relasinya (kategori & status) berdasarkan inputan NIS dari siswa.
    public function histori(Request $request)
    {
        $nis = $request->nis;
        $histori = [];

        if ($nis) {
            $histori = InputAspirasi::with(['kategori', 'aspirasi'])
                        ->where('nis', $nis)
                        ->get();
        }

        return view('aspirasi.histori', compact('histori', 'nis'));
    }
}