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
            $table->foreign('active_upload_id')
                ->references('id')
                ->on('gis_uploads')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gis_layers', function (Blueprint $table) {
            $table->dropForeign(['active_upload_id']);
        });
    }
};
