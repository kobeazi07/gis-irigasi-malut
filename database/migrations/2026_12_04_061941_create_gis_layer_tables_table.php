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
        Schema::create('gis_layer_tables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gis_layer_id')
                ->constrained('gis_layers')
                ->cascadeOnDelete();

            $table->unsignedInteger('arcgis_layer_id');
            $table->string('layer_name');
            $table->string('geometry_type')->nullable();

            $table->timestamps();

            $table->unique(
                ['gis_layer_id', 'arcgis_layer_id'],
                'gis_layer_tables_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gis_layer_tables');
    }
};
