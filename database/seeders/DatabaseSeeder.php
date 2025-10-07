<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HariSeeder::class,
            JamSeeder::class,
            RuangSeeder::class,
            DosenSeeder::class,
            MataKuliahSeeder::class,
            KelasSeeder::class,
            DataKuliahSeeder::class,
        ]);
    }
}
