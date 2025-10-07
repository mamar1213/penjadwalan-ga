<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JamSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jam')->insert([
            ['jam_mulai' => '07:00', 'jam_selesai' => '09:00'],
            ['jam_mulai' => '09:00', 'jam_selesai' => '11:00'],
            ['jam_mulai' => '11:00', 'jam_selesai' => '13:00'],
            ['jam_mulai' => '13:00', 'jam_selesai' => '15:00'],
            ['jam_mulai' => '15:00', 'jam_selesai' => '17:00'],
        ]);
    }
}
