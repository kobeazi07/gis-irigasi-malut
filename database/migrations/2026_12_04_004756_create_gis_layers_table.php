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
        Schema::create('gis_layers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('category');
            $table->string('irrigation_area');

            $table->string('geometry_type')->nullable();

            $table->string('arcgis_item_id')->nullable();
            $table->text('feature_service_url')->nullable();

            $table->string('status')->default('inactive');

            $table->foreignId('active_upload_id')
                ->nullable();

            $table->unsignedInteger('total_features')
                ->default(0);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['category', 'irrigation_area'],
                'gis_layer_category_area_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gis_layers');
    }
};
