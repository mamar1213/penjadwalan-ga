<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruang'; // 👈 penting, supaya tidak pakai 'ruangs'
    protected $fillable = ['kode_ruang', 'kapasitas'];
}
