<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use App\Models\Siswa;
use App\Models\Kategori;

class AdminController extends Controller
{
    // FITUR UTAMA: DASHBOARD & TANGGAPAN

    // Fungsi ini bertugas menarik semua data laporan beserta relasinya,
    // lalu menyaring (filter) data tersebut jika Admin mengisi form pencarian.
    public function dashboard(Request $request)
    {
        $query = InputAspirasi::with(['siswa', 'kategori', 'aspirasi']);

        // Filter Data
        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        if ($request->bulan) {
            $query->whereMonth('tanggal', $request->bulan);
        }
        if ($request->nis) {
            $query->where('nis', $request->nis);
        }
        if ($request->id_kategori) {
            $query->where('id_kategori', $request->id_kategori);
        }

        $laporan = $query->get();
        $siswa = Siswa::all();
        $kategori = Kategori::all();

        return view('dashboard', compact('laporan', 'siswa', 'kategori'));
    }

    // Fungsi ini bertugas mengambil satu data pelaporan spesifik berdasarkan ID,
    // kemudian mengirimkannya ke halaman form agar Admin bisa melihat detail keluhan.
    public function tanggapi($id_pelaporan)
    {
        $data = InputAspirasi::with('aspirasi')->where('id_pelaporan', $id_pelaporan)->first();
        return view('admin.tanggapi', compact('data'));
    }

    // Fungsi ini bertugas menangkap inputan (status & catatan) dari form Admin,
    // lalu melakukan update/pembaruan ke dalam tabel 'aspirasi' di database.
    public function simpanTanggapan(Request $request, $id_pelaporan)
    {
        Aspirasi::where('id_pelaporan', $id_pelaporan)->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('dashboard');
    }

    // FITUR KELOLA DATA MASTER: KATEGORI

    // Fungsi ini bertugas mengambil seluruh daftar kategori dari database
    // untuk ditampilkan pada tabel halaman kelola kategori.
    public function kategoriIndex()
    {
        $kategori = Kategori::all();
        return view('admin.kategori.index', compact('kategori'));
    }

    // Fungsi ini hanya bertugas untuk mengarahkan atau membuka halaman
    // antarmuka (HTML) form penambahan kategori baru.
    public function kategoriCreate()
    {
        return view('admin.kategori.create');
    }

    // Fungsi ini bertugas memvalidasi input teks, membuat ID Kategori
    // secara manual (karena tabel tidak auto-increment), lalu menyimpan data barunya.
    public function kategoriStore(Request $request)
    {
        $request->validate([
            'ket_kategori' => 'required|string|max:30',
        ]);

        // Mencari ID Kategori terakhir lalu ditambah 1 (karena id_kategori tidak auto increment di ERD)
        $last_id = Kategori::max('id_kategori');
        $new_id = $last_id ? $last_id + 1 : 1;

        Kategori::create([
            'id_kategori' => $new_id,
            'ket_kategori' => $request->ket_kategori,
        ]);

        return redirect()->route('admin.kategori.index');
    }
}