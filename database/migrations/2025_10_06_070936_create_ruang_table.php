<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ruang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruang')->unique();
            $table->integer('kapasitas')->default(30);
            $table->string('tipe_ruang')->nullable(); // 🟢 tambahkan ini
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ruang');
    }
};
