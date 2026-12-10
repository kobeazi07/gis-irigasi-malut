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
        Schema::create('foto_laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_kerusakan_id')->index()->constrained('laporan_kerusakan')->cascadeOnDelete();
            $table->string('jalur_berkas');
            $table->decimal('lintang', 8, 6);
            $table->decimal('bujur', 9, 6);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_laporan_kerusakan');
    }
};
