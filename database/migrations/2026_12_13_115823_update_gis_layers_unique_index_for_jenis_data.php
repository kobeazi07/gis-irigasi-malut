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
        Schema::table('gis_layers', function (Blueprint $table) {
            // Hapus unique index lama
            $table->dropUnique('gis_layer_category_area_unique');

            // Tambahkan unique index baru
            $table->unique(
                ['category', 'irrigation_area', 'jenis_data'],
                'gis_layer_category_area_jenis_data_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('gis_layers', function (Blueprint $table) {
            $table->dropUnique(
                'gis_layer_category_area_jenis_data_unique'
            );

            // Kembalikan unique index lama
            $table->unique(
                ['category', 'irrigation_area'],
                'gis_layer_category_area_unique'
            );
        });
    }
};
