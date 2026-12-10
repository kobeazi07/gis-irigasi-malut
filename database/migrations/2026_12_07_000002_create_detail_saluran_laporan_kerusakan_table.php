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
        Schema::create('detail_saluran_laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_kerusakan_id')->unique()->constrained('laporan_kerusakan')->cascadeOnDelete();
            $table->string('tipe_pasangan_saluran')->nullable();
            $table->decimal('panjang_kerusakan_meter', 10, 2);

            foreach (['a1_cm', 'b1_cm', 'c1_cm', 'd1_cm', 'e1_cm', 'a2_cm', 'b2_cm', 'c2_cm', 'd2_cm', 'e2_cm', 'ld_cm', 'td_cm'] as $kolom) {
                $table->decimal($kolom, 10, 2)->nullable();
            }

            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_saluran_laporan_kerusakan');
    }
};
