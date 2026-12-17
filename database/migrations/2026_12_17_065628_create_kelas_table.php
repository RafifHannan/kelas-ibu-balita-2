<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandu')->restrictOnDelete();
            $table->string('nama_kelas', 100);
            $table->string('kelompok_usia', 50);
            $table->unsignedSmallInteger('usia_min_bulan')->default(0);
            $table->unsignedSmallInteger('usia_max_bulan')->default(60);
            $table->unsignedSmallInteger('kapasitas')->default(20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};