<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('judul', 150);
            $table->string('kategori', 100);
            $table->string('kelompok_usia', 50)->nullable();
            $table->enum('tipe_materi', ['artikel', 'pdf', 'video', 'gambar', 'dokumen']);
            $table->longText('konten_teks')->nullable();
            $table->string('file_path')->nullable();
            $table->string('url_eksternal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};