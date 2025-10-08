<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Kelas;
use App\Models\Ruang;
use App\Models\Hari;
use App\Models\Jam;
use App\Models\DataKuliah;
use App\Models\JadwalDosen;

class PenjadwalanController extends Controller
{
    /**
     * Generate Jadwal Otomatis (Algoritma Genetika)
     */
    public function generate(Request $request)
    {
        $dosens = Dosen::all();
        $matkuls = MataKuliah::all();
        $ruangs = Ruang::all();
        $haris = Hari::all();
        $jams = Jam::all();
        $dataKuliah = DataKuliah::all();

        if ($dataKuliah->isEmpty()) {
            return response()->json(['message' => '⚠️ Tidak ada data kuliah untuk digenerate.'], 400);
        }

        if ($dosens->isEmpty() || $matkuls->isEmpty() || $ruangs->isEmpty() || $haris->isEmpty() || $jams->isEmpty()) {
            return response()->json(['message' => '⚠️ Beberapa data belum lengkap.'], 400);
        }

        $populasi = $this->generatePopulasiAwal($dosens, $matkuls, $ruangs, $haris, $jams, $dataKuliah);

        if (empty($populasi)) {
            return response()->json(['message' => '⚠️ Gagal menginisialisasi populasi. Pastikan DataKuliah memiliki relasi Dosen dan Kelas yang valid.'], 400);
        }

        $populasi = $this->hitungFitness($populasi);
        $terpilih = $this->seleksi($populasi);
        $generasiBaru = $this->crossoverMutasi($terpilih);
        $hasilAkhir = $this->ambilTerbaik($generasiBaru);

        if (empty($hasilAkhir)) {
            return response()->json(['message' => '⚠️ Algoritma Genetika gagal menemukan jadwal terbaik.'], 500);
        }

        JadwalDosen::create([
            'dosen_id' => $hasilAkhir['dosen_id'],
            'data_kuliah_id' => $hasilAkhir['data_kuliah_id'],
            'kelas_id' => $hasilAkhir['kelas_id'],
            'ruang_id' => $hasilAkhir['ruang_id'],
            'hari_id' => $hasilAkhir['hari_id'],
            'jam_id' => $hasilAkhir['jam_id'],
            'metode' => 'otomatis',
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => '✅ Jadwal otomatis berhasil digenerate (versi GA)',
            'data' => $hasilAkhir
        ]);
    }

    /**
     * Penjadwalan Manual oleh Kaprodi
     */
    public function manual(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
            'data_kuliah_id' => 'required|exists:data_kuliah,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruang_id' => 'required|exists:ruang,id',
            'hari_id' => 'required|exists:hari,id',
            'jam_id' => 'required|exists:jam,id',
        ]);

        $exists = JadwalDosen::where('hari_id', $validated['hari_id'])
            ->where('jam_id', $validated['jam_id'])
            ->where(function ($q) use ($validated) {
                $q->where('dosen_id', $validated['dosen_id'])
                    ->orWhere('ruang_id', $validated['ruang_id'])
                    ->orWhere('kelas_id', $validated['kelas_id']);
            })
            ->exists();

        if ($exists) {
            return response()->json(['message' => '⚠️ Jadwal bentrok!'], 400);
        }

        $jadwal = JadwalDosen::create(array_merge($validated, [
            'metode' => 'manual',
            'status' => 'pending'
        ]));

        return response()->json([
            'message' => '✅ Jadwal manual berhasil disimpan',
            'data' => $jadwal
        ]);
    }

    /**
     * Konfirmasi Jadwal oleh Kaprodi
     */
    public function konfirmasi(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:jadwal_dosen,id'
        ]);

        $jadwal = JadwalDosen::find($validated['id']);

        if (!$jadwal) {
            return response()->json(['message' => '❌ Jadwal tidak ditemukan'], 404);
        }

        $jadwal->update(['status' => 'disetujui']);

        return response()->json([
            'message' => '✅ Jadwal telah dikonfirmasi oleh Kaprodi',
            'data' => $jadwal
        ]);
    }

    /**
     * Inisialisasi populasi awal jadwal
     */
    private function generatePopulasiAwal($dosens, $matkuls, $ruangs, $haris, $jams, $dataKuliah)
    {
        $populasi = [];

        foreach ($dataKuliah as $kuliah) {
            if (!$kuliah->dosen || !$kuliah->matakuliah || !$kuliah->kelas) {
                continue;
            }

            $populasi[] = [
                'dosen_id' => $kuliah->dosen->id,
                'data_kuliah_id' => $kuliah->id,
                'kelas_id' => $kuliah->kelas->id,
                'ruang_id' => $ruangs->random()->id,
                'hari_id' => $haris->random()->id,
                'jam_id' => $jams->random()->id,
                'fitness' => 0
            ];
        }
        return $populasi;
    }

    /**
     * Hitung fitness setiap individu
     */
    private function hitungFitness($populasi)
    {
        if (!is_array($populasi)) {
            return [];
        }

        $populasiTerkalkulasi = [];

        foreach ($populasi as $jadwal) {
            $fitness = 0;

            $existingSchedule = JadwalDosen::where('hari_id', $jadwal['hari_id'])
                ->where('jam_id', $jadwal['jam_id'])
                ->where(function ($q) use ($jadwal) {
                    $q->where('dosen_id', $jadwal['dosen_id'])
                        ->orWhere('ruang_id', $jadwal['ruang_id'])
                        ->orWhere('kelas_id', $jadwal['kelas_id']);
                })
                ->exists();

            if ($existingSchedule) {
                $fitness = 0;
            } else {
                $fitness = 100;
            }

            $jadwal['fitness'] = $fitness;
            $populasiTerkalkulasi[] = $jadwal;
        }

        return $populasiTerkalkulasi;
    }

    /**
     * Seleksi individu terbaik
     */
    private function seleksi($populasi)
    {
        usort($populasi, function ($a, $b) {
            $fitnessA = $a['fitness'] ?? 0;
            $fitnessB = $b['fitness'] ?? 0;
            return $fitnessB - $fitnessA;
        });

        return array_slice($populasi, 0, floor(count($populasi) / 2));
    }

    /**
     * Crossover dua individu
     */
    private function crossover($parent1, $parent2)
    {
        if (!is_array($parent1) || !is_array($parent2)) {
            return [];
        }

        return [
            'dosen_id' => $parent1['dosen_id'] ?? null,
            'data_kuliah_id' => $parent1['data_kuliah_id'] ?? null,
            'kelas_id' => $parent1['kelas_id'] ?? null,
            'ruang_id' => $parent2['ruang_id'] ?? $parent1['ruang_id'],
            'hari_id' => $parent1['hari_id'] ?? null,
            'jam_id' => $parent2['jam_id'] ?? $parent1['jam_id'],
            'fitness' => 0
        ];
    }

    /**
     * Mutasi individu
     */
    private function mutasi($individu)
    {
        $ruangs = Ruang::all();
        $haris = Hari::all();
        $jams = Jam::all();

        if ($ruangs->isNotEmpty()) {
            $individu['ruang_id'] = $ruangs->random()->id;
        }
        if ($haris->isNotEmpty()) {
            $individu['hari_id'] = $haris->random()->id;
        }
        if ($jams->isNotEmpty()) {
            $individu['jam_id'] = $jams->random()->id;
        }

        return $individu;
    }

    /**
     * Ambil individu terbaik
     */
    private function ambilTerbaik($populasi)
    {
        if (empty($populasi) || !is_array($populasi)) {
            return [];
        }

        usort($populasi, function ($a, $b) {
            $fitnessA = $a['fitness'] ?? 0;
            $fitnessB = $b['fitness'] ?? 0;
            return $fitnessB - $fitnessA;
        });

        return $populasi[0];
    }

    /**
     * Crossover dan mutasi generasi baru
     */
    private function crossoverMutasi($terpilih)
    {
        $generasiBaru = [];

        if (!is_array($terpilih) || count($terpilih) < 2) {
            return $this->hitungFitness($terpilih);
        }

        for ($i = 0; $i < count($terpilih) - 1; $i += 2) {
            $parent1 = $terpilih[$i];
            $parent2 = $terpilih[$i + 1];

            $anak = $this->crossover($parent1, $parent2);

            if (rand(0, 100) < 10) {
                $anak = $this->mutasi($anak);
            }

            if (!empty($anak)) {
                $generasiBaru[] = $anak;
            }
        }

        return $this->hitungFitness($generasiBaru);
    }
}
