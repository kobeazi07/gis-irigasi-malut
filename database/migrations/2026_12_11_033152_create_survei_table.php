<?php

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\KondisiBangunan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survei', function (Blueprint $table): void {
            $table->id();
            $table->enum('jenis_bangunan', array_column(JenisBangunan::cases(), 'value'));
            $table->string('tipe_bangunan', 255);
            $table->enum('fungsi_bangunan', array_column(FungsiBangunan::cases(), 'value'));
            $table->enum('kondisi_bangunan', array_column(KondisiBangunan::cases(), 'value'));
            $table->date('tanggal_survei');
            $table->decimal('lintang', 8, 6);
            $table->decimal('bujur', 9, 6);
            $table->string('jalur_berkas_tanda_tangan');
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survei');
    }
};
