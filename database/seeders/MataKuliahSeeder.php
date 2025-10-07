<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MataKuliah;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $matkul = [
            ['kode_mk' => 'IF101', 'nama_mk' => 'Algoritma dan Pemrograman', 'sks' => 3],
            ['kode_mk' => 'IF102', 'nama_mk' => 'Struktur Data', 'sks' => 3],
            ['kode_mk' => 'IF103', 'nama_mk' => 'Basis Data', 'sks' => 3],
            ['kode_mk' => 'IF104', 'nama_mk' => 'Pemrograman Web', 'sks' => 3],
            ['kode_mk' => 'IF105', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3],
            ['kode_mk' => 'IF106', 'nama_mk' => 'Kecerdasan Buatan', 'sks' => 3],
            ['kode_mk' => 'IF107', 'nama_mk' => 'Sistem Operasi', 'sks' => 2],
            ['kode_mk' => 'IF108', 'nama_mk' => 'Manajemen Proyek TI', 'sks' => 2],
            ['kode_mk' => 'IF109', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3],
            ['kode_mk' => 'IF110', 'nama_mk' => 'Pemrograman Berorientasi Objek', 'sks' => 3],
        ];

        foreach ($matkul as $mk) {
            MataKuliah::create($mk);
        }
    }
}
