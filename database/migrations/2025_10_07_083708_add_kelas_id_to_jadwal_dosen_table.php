<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan tabel jadwal_dosen ada sebelum dimodifikasi
        if (Schema::hasTable('jadwal_dosen')) {
            Schema::table('jadwal_dosen', function (Blueprint $table) {
                // Menambahkan kolom kelas_id sebagai foreign key
                // Diasumsikan tabel 'kelas' memiliki kolom 'id'
                $table->foreignId('kelas_id')
                      ->after('data_kuliah_id') // Penempatan opsional setelah data_kuliah_id
                      ->nullable() // Atur ini menjadi nullable atau tidak, sesuai kebutuhan.
                      ->constrained('kelas')
                      ->onDelete('cascade'); // Jika kelas dihapus, jadwal yang terkait juga akan dihapus.
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('jadwal_dosen') && Schema::hasColumn('jadwal_dosen', 'kelas_id')) {
            Schema::table('jadwal_dosen', function (Blueprint $table) {
                // Hapus foreign key terlebih dahulu
                $table->dropForeign(['kelas_id']);
                // Hapus kolom
                $table->dropColumn('kelas_id');
            });
        }
    }
};
