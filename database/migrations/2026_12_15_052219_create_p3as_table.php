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
        Schema::create('p3as', function (Blueprint $table) {
            $table->id();

            $table->string('nama_p3a');
            $table->date('tanggal_pembentukan')->nullable();

            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();

            $table->decimal('luas_layanan_irigasi', 12, 2)
                ->nullable();

            $table->string('nama_ketua')->nullable();
            $table->string('nik', 16)->nullable();
            $table->string('no_hp', 20)->nullable();

            $table->text('informasi_tambahan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('p3as');
    }
};
