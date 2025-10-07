<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKuliah extends Model
{
    use HasFactory;
    protected $table = 'data_kuliah';
    protected $fillable = ['dosen_id', 'mata_kuliah_id', 'kelas_id'];

    public function dosen() {
        return $this->belongsTo(Dosen::class);
    }

    public function mataKuliah() {
        return $this->belongsTo(MataKuliah::class);
    }

    public function kelas() {
        return $this->belongsTo(Kelas::class);
    }
}
