<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            ['kode_kelas' => 'IF-1A', 'jumlah_mahasiswa' => 30],
            ['kode_kelas' => 'IF-1B', 'jumlah_mahasiswa' => 28],
            ['kode_kelas' => 'IF-2A', 'jumlah_mahasiswa' => 32],
            ['kode_kelas' => 'IF-3A', 'jumlah_mahasiswa' => 30],
            ['kode_kelas' => 'IF-3B', 'jumlah_mahasiswa' => 27],
        ]);
    }
}
