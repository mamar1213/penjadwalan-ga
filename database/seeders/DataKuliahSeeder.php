<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataKuliah;

class DataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        // Asumsi ID dosen dan mata kuliah sudah valid
        $dataKuliah = [
            ['dosen_id' => 1, 'mata_kuliah_id' => 1, 'kelas_id' => 1, 'ruang_id' => 1, 'hari_id' => 1, 'jam_id' => 1],
            ['dosen_id' => 2, 'mata_kuliah_id' => 2, 'kelas_id' => 2, 'ruang_id' => 2, 'hari_id' => 2, 'jam_id' => 2],
            ['dosen_id' => 3, 'mata_kuliah_id' => 3, 'kelas_id' => 3, 'ruang_id' => 3, 'hari_id' => 3, 'jam_id' => 3],
            ['dosen_id' => 4, 'mata_kuliah_id' => 4, 'kelas_id' => 4, 'ruang_id' => 4, 'hari_id' => 4, 'jam_id' => 4],
            ['dosen_id' => 5, 'mata_kuliah_id' => 5, 'kelas_id' => 5, 'ruang_id' => 5, 'hari_id' => 5, 'jam_id' => 5],
        ];

        foreach ($dataKuliah as $kuliah) {
            DataKuliah::create($kuliah);
        }
    }
}
