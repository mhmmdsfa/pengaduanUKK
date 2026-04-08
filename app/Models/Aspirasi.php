<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    // Menentukan nama tabel, primary key kustom, serta mematikan fitur auto-increment dan timestamps bawaan Laravel
    protected $table = 'aspirasi';
    protected $primaryKey = 'id_aspirasi';
    public $incrementing = false;
    public $timestamps = false;

    // Menentukan kolom apa saja yang diizinkan untuk diisi data secara langsung (Mass Assignment)
    protected $fillable = [
        'id_aspirasi',
        'status',
        'id_pelaporan',
        'feedback',
    ];

    /**
     * Relasi ke model InputAspirasi.
     * Mengambil data laporan utama dari tabel 'input_aspirasi' yang terhubung dengan data aspirasi ini berdasarkan 'id_pelaporan'.
     */
    public function inputAspirasi()
    {
        return $this->belongsTo(InputAspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}