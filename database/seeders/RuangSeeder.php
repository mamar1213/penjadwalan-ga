<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruang;

class RuangSeeder extends Seeder
{
    public function run()
    {
        Ruang::firstOrCreate(['kode_ruang' => 'R101'], ['kapasitas' => 40, 'tipe_ruang' => 'Kelas']);
        Ruang::firstOrCreate(['kode_ruang' => 'R102'], ['kapasitas' => 50, 'tipe_ruang' => 'Lab']);
        Ruang::firstOrCreate(['kode_ruang' => 'R103'], ['kapasitas' => 30, 'tipe_ruang' => 'Auditorium']);
        Ruang::firstOrCreate(['kode_ruang' => 'R104'], ['kapasitas' => 30, 'tipe_ruang' => 'Gedung Serbaguna']);
        Ruang::firstOrCreate(['kode_ruang' => 'R105'], ['kapasitas' => 30, 'tipe_ruang' => 'Graha Widya']);
        // Tambahkan data lainnya...
    }
}
