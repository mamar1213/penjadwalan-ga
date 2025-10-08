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
                // Kolom 'metode': Menyimpan string (otomatis atau manual)
                $table->string('metode', 20)->default('otomatis')->after('kelas_id');

                // Kolom 'status' dihapus karena sudah ada di database,
                // sehingga tidak menimbulkan error Duplicate column.
                // $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('metode');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('jadwal_dosen')) {
            Schema::table('jadwal_dosen', function (Blueprint $table) {
                // Hanya drop 'metode' karena 'status' tidak dibuat oleh migration ini.
                // Jika 'status' dibuat di migration lain, droppingnya di sini akan menyebabkan error.
                $table->dropColumn(['metode']); 
            });
        }
    }
};
