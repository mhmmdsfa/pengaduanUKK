<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    protected $table = 'input_aspirasi';
    protected $primaryKey = 'id_pelaporan';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_pelaporan',
        'nis',
        'id_kategori',
        'tanggal',
        'lokasi',
        'ket',
        'foto',
    ];

    // Mengambil data siswa pelapor. Relasi "BelongsTo" (Satu pelaporan dimiliki oleh satu siswa berdasarkan NIS).
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    // Mengambil nama/keterangan kategori. Relasi "BelongsTo" (Satu pelaporan merujuk pada satu master kategori).
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Mengambil status dan tanggapan admin. Relasi "HasOne" (Satu pelaporan memiliki tepat satu data tindak lanjut di tabel aspirasi).
    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}