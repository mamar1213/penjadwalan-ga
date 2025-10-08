<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalDosen extends Model
{
    use HasFactory;

    /**
     * Tentukan nama tabel secara eksplisit karena nama tabel 
     * di database adalah 'jadwal_dosen' (tunggal), bukan 'jadwal_dosens' (jamak).
     */
    protected $table = 'jadwal_dosen'; 

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     * Penting: data_kuliah_id dan kelas_id harus ada karena NOT NULL.
     */
    protected $fillable = [
        'dosen_id',
        'data_kuliah_id',
        'kelas_id',       
        'ruang_id',
        'hari_id',
        'jam_id',
        'metode',
        'status',
        'tanggal',
    ];

    // Jika Anda memiliki relasi, tambahkan di sini

    /**
     * Relasi ke Model DataKuliah
     */
    public function dataKuliah()
    {
        return $this->belongsTo(DataKuliah::class, 'data_kuliah_id');
    }

    /**
     * Relasi ke Model Dosen
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
    
    // ... relasi lain yang mungkin Anda butuhkan (kelas, ruang, hari, jam)
}
