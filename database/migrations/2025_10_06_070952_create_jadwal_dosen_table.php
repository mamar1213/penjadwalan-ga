<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_dosen', function (Blueprint $table) {
            $table->id();
            
            // Menambahkan relasi ke tabel dosen
            $table->foreignId('dosen_id')->constrained('dosen')->onDelete('cascade');
            
            // Menambahkan relasi ke tabel data_kuliah
            $table->foreignId('data_kuliah_id')->constrained('data_kuliah')->onDelete('cascade');
            
            // Menambahkan relasi ke tabel hari
            $table->foreignId('hari_id')->constrained('hari')->onDelete('cascade');
            
            // Menambahkan relasi ke tabel jam
            $table->foreignId('jam_id')->constrained('jam')->onDelete('cascade');
            
            // Kolom untuk tanggal jadwal
            $table->date('tanggal');
            
            // Kolom status untuk tracking apakah jadwal sudah disetujui atau tidak
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            
            // Timestamps untuk mencatat kapan jadwal dibuat atau diupdate
            $table->timestamps();
            
            // Index untuk mempercepat pencarian berdasarkan hari, dosen, dan jam
            $table->index(['dosen_id', 'hari_id', 'jam_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_dosen');
    }
};
