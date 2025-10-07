<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalDosen extends Model
{
    use HasFactory;
    protected $table = 'jadwal_dosen';
    protected $fillable = [
        'dosen_id', 'mata_kuliah_id', 'kelas_id',
        'ruang_id', 'hari_id', 'jam_id', 'metode', 'status'
    ];
}
