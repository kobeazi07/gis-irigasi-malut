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
        Schema::create('gis_upload_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gis_upload_id')
                ->constrained('gis_uploads')
                ->cascadeOnDelete();

            $table->string('step', 100);

            $table->enum('status', [
                'processing',
                'success',
                'failed'
            ])->default('processing');

            $table->text('message')->nullable();

            $table->json('details')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gis_upload_logs');
    }
};
