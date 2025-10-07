<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;   // Penting!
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
     * 🔹 Generate Jadwal Otomatis (versi sederhana/random)
     * Menangani logika Algoritma Genetika
     */
    public function generate(Request $request)
    {
        // Ambil data dari database
        $dosens = Dosen::all();
        $matkuls = MataKuliah::all();
        $ruangs = Ruang::all();
        $haris = Hari::all();
        $jams = Jam::all();
        $dataKuliah = DataKuliah::all();

        // Validasi jika tidak ada data kuliah
        if ($dataKuliah->isEmpty()) {
            return response()->json(['message' => '⚠️ Tidak ada data kuliah untuk digenerate.'], 400);
        }

        // Validasi jika ada tabel yang kosong
        if ($dosens->isEmpty() || $matkuls->isEmpty() || $ruangs->isEmpty() || $haris->isEmpty() || $jams->isEmpty()) {
            return response()->json(['message' => '⚠️ Beberapa data belum lengkap.'], 400);
        }

        // 1️⃣ Inisialisasi populasi awal jadwal acak
        $populasi = $this->generatePopulasiAwal($dosens, $matkuls, $ruangs, $haris, $jams, $dataKuliah);

        // 2️⃣ Evaluasi fitness untuk setiap individu (jadwal)
        $populasi = $this->hitungFitness($populasi);

        // 3️⃣ Seleksi individu terbaik (jadwal terbaik)
        $terpilih = $this->seleksi($populasi);

        // 4️⃣ Crossover dan mutasi untuk menghasilkan generasi baru
        $generasiBaru = $this->crossovermutasi($terpilih);

        // 5️⃣ Pilih individu terbaik (fitness tertinggi)
        $hasilAkhir = $this->ambilTerbaik($generasiBaru);

        // 6️⃣ Simpan jadwal yang terpilih ke database
        foreach ($hasilAkhir as $jadwal) {
            JadwalDosen::create([
                'dosen_id' => $jadwal['dosen_id'],
                'data_kuliah_id' => $jadwal['data_kuliah_id'],
                'tanggal' => now(),
            ]);
        }

        return response()->json([
            'message' => '✅ Jadwal otomatis berhasil digenerate (versi GA)',
            'data' => $hasilAkhir
        ]);
    }

    /**
     * 🔹 Penjadwalan Manual oleh Kaprodi
     * Menyimpan jadwal manual yang dimasukkan oleh Kaprodi
     */
    public function manual(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'kelas_id' => 'required|exists:kelas,id',
            'ruang_id' => 'required|exists:ruang,id',
            'hari_id' => 'required|exists:hari,id',
            'jam_id' => 'required|exists:jam,id',
        ]);

        // Cek apakah jadwal bentrok dengan jadwal yang ada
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

        // Simpan jadwal baru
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
     * 🔹 Konfirmasi Jadwal oleh Kaprodi
     * Mengubah status jadwal menjadi 'disetujui' setelah konfirmasi Kaprodi
     */
    public function konfirmasi(Request $request)
    {
        // Validasi input untuk ID jadwal yang valid
        $validated = $request->validate([
            'id' => 'required|exists:jadwal_dosen,id'
        ]);

        $jadwal = JadwalDosen::find($validated['id']);

        if (!$jadwal) {
            return response()->json(['message' => '❌ Jadwal tidak ditemukan'], 404);
        }

        // Update status jadwal menjadi 'disetujui'
        $jadwal->update(['status' => 'disetujui']);

        return response()->json([
            'message' => '✅ Jadwal telah dikonfirmasi oleh Kaprodi',
            'data' => $jadwal
        ]);
    }

    /**
     * 🔹 Fungsi untuk menginisialisasi populasi awal jadwal
     * Membuat jadwal acak berdasarkan data yang ada di tabel
     */
    private function generatePopulasiAwal($dosens, $matkuls, $ruangs, $haris, $jams, $dataKuliah)
    {
        $populasi = [];

        // Membuat individu acak (jadwal)
        foreach ($dataKuliah as $kuliah) {
    // Skip jika salah satu relasi null
    if (!$kuliah->kelas || !$kuliah->mataKuliah || !$kuliah->dosen) {
        continue;
    }

    $populasi[] = [
        'dosen_id' => $dosens->random()->id,
        'mata_kuliah_id' => $kuliah->mataKuliah->id,
        'kelas_id' => $kuliah->kelas->id,
        'ruang_id' => $ruangs->random()->id,
        'hari_id' => $haris->random()->id,
        'jam_id' => $jams->random()->id,
        'fitness' => 0
    ];
}
    }

    /**
     * 🔹 Fungsi untuk menghitung fitness setiap individu (jadwal)
     * Menilai apakah jadwal bentrok atau tidak
     */
    private function hitungFitness($populasi)
    {
        foreach ($populasi as &$jadwal) {
            $fitness = 0;

            // Cek apakah ada bentrok dosen atau ruang pada jadwal
            $existingSchedule = JadwalDosen::where('hari_id', $jadwal['hari_id'])
                ->where('jam_id', $jadwal['jam_id'])
                ->where(function ($q) use ($jadwal) {
                    $q->where('dosen_id', $jadwal['dosen_id'])
                      ->orWhere('ruang_id', $jadwal['ruang_id']);
                })
                ->exists();

            if ($existingSchedule) {
                $fitness = 0; // Bentrok = fitness rendah
            } else {
                $fitness = 100; // Tidak ada bentrok = fitness tinggi
            }

            $jadwal['fitness'] = $fitness; // Update fitness individu
        }

        return $populasi;
    }

    /**
     * 🔹 Seleksi individu terbaik (jadwal terbaik)
     * Memilih individu dengan fitness terbaik
     */
    private function seleksi($populasi)
    {
        // Urutkan populasi berdasarkan fitness (terbaik di depan)
        usort($populasi, function ($a, $b) {
            return $b['fitness'] - $a['fitness']; // Urutkan dari yang terbaik
        });

        // Ambil 50% terbaik untuk crossover
        return array_slice($populasi, 0, count($populasi) / 2);
    }

    /**
     * 🔹 Fungsi crossover untuk mengkombinasikan dua individu
     * Melakukan percampuran gen antar dua jadwal untuk menghasilkan anak baru
     */
    private function crossover($parent1, $parent2)
    {
        // Crossover: pertukaran beberapa jadwal acak
        // Contoh implementasi crossover sederhana
        return [
            'dosen_id' => $parent1['dosen_id'],
            'mata_kuliah_id' => $parent2['mata_kuliah_id'],
            'kelas_id' => $parent1['kelas_id'],
            'ruang_id' => $parent2['ruang_id'],
            'hari_id' => $parent1['hari_id'],
            'jam_id' => $parent2['jam_id'],
            'fitness' => 0 // Akan dihitung lagi
        ];
    }

    /**
     * 🔹 Fungsi untuk melakukan mutasi pada individu (jadwal)
     * Merubah sebagian kecil gen pada jadwal untuk menemukan solusi yang lebih baik
     */
    private function mutasi($individu)
    {
        // Contoh implementasi mutasi sederhana
        $individu['hari_id'] = rand(1, 7); // Ganti hari secara acak
    }

    /**
     * 🔹 Pilih individu terbaik berdasarkan fitness
     */
    private function ambilTerbaik($populasi)
    {
        // Pilih individu dengan fitness tertinggi
        usort($populasi, function ($a, $b) {
            return $b['fitness'] - $a['fitness'];
        });

        return $populasi[0]; // Individu terbaik
    }


        private function crossoverMutasi($terpilih)
    {
        $generasiBaru = [];

        // Loop 2 individu sekaligus untuk crossover
        for ($i = 0; $i < count($terpilih) - 1; $i += 2) {
            $parent1 = $terpilih[$i];
            $parent2 = $terpilih[$i + 1];

            // Crossover untuk menghasilkan anak baru
            $anak = $this->crossover($parent1, $parent2);

            // Mutasi pada anak-anak dengan 10% probabilitas
            if (rand(0, 100) < 10) { 
                $anak = $this->mutasi($anak); // kembalikan anak yang sudah dimutasi
            }

            // Tambahkan anak ke generasi baru
            $generasiBaru[] = $anak;
        }

        return $generasiBaru;
    }
}
