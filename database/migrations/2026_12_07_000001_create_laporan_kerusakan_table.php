<?php

use App\Enum\JenisKerusakan;
use App\Enum\StatusLaporanKerusakan;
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
        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pelaporan', 40)->unique();
            $table->enum('jenis_kerusakan', array_column(JenisKerusakan::cases(), 'value'));
            $table->string('nama_pelapor');
            $table->string('nomor_telepon', 32);
            $table->string('lokasi')->nullable();
            $table->string('nama_daerah_irigasi');
            $table->text('keterangan');
            $table->enum('status', array_column(StatusLaporanKerusakan::cases(), 'value'))->default(StatusLaporanKerusakan::Diterima);
            $table->text('tindak_lanjut')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakan');
    }
};
