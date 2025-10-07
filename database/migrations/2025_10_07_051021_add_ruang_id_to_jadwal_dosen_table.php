<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_dosen', function (Blueprint $table) {
            // Menambahkan kolom ruang_id dan foreign key
            $table->foreignId('ruang_id')->constrained('ruang')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_dosen', function (Blueprint $table) {
            $table->dropForeign(['ruang_id']);
            $table->dropColumn('ruang_id');
        });
    }
};
