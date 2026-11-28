<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalUjianKertas extends Model
{
    use HasFactory;

    protected $table = 'jadwal_ujian_kertas';

    protected $fillable = [
        'jenis_ujian_id',
        'kelas_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kode_mapel',
        'nama_mapel',
        'ruang',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function jenisUjian()
    {
        return $this->belongsTo(JenisUjian::class, 'jenis_ujian_id');
    }
}