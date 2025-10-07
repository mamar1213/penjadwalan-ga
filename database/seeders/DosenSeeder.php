<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = [
            ['nama_dosen' => 'Dr. Ahmad Suryana', 'nidn' => '1234567890', 'email' => 'ahmad@kampus.ac.id', 'max_sks' => 12],
            ['nama_dosen' => 'Ir. Rina Kusuma', 'nidn' => '1234567891', 'email' => 'rina@kampus.ac.id', 'max_sks' => 10],
            ['nama_dosen' => 'Bambang Hartono', 'nidn' => '1234567892', 'email' => 'bambang@kampus.ac.id', 'max_sks' => 8],
            ['nama_dosen' => 'Dwi Lestari, M.Kom', 'nidn' => '1234567893', 'email' => 'dwi@kampus.ac.id', 'max_sks' => 6],
            ['nama_dosen' => 'Andi Pratama, S.Kom', 'nidn' => '1234567894', 'email' => 'andi@kampus.ac.id', 'max_sks' => 12],
        ];

        foreach ($dosens as $dosen) {
            Dosen::create($dosen);
        }
    }
}
