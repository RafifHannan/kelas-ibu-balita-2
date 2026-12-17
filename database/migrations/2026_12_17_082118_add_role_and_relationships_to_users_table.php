<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('posyandu_id')->nullable()->after('id')->constrained('posyandu')->nullOnDelete();
            $table->foreignId('ibu_wali_id')->nullable()->unique()->after('posyandu_id')->constrained('ibu_wali')->nullOnDelete();
            $table->string('username', 50)->unique()->after('name');
            $table->enum('role', ['admin', 'kader', 'ibu_wali'])->default('ibu_wali')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->boolean('must_change_password')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ibu_wali_id');
            $table->dropConstrainedForeignId('posyandu_id');
            $table->dropColumn(['username', 'role', 'is_active', 'must_change_password']);
        });
    }
};