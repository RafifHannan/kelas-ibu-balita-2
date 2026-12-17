<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nilai_tes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_kelas_id')->constrained('sesi_kelas')->cascadeOnDelete();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->decimal('nilai_pre_test', 5, 2)->nullable();
            $table->decimal('nilai_post_test', 5, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['sesi_kelas_id', 'balita_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_tes');
    }
};