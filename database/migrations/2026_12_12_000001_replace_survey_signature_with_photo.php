<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('survei', 'jalur_berkas_foto')) {
            Schema::table('survei', function (Blueprint $table): void {
                $table->string('jalur_berkas_foto')->nullable();
            });
        }

        if (Schema::hasColumn('survei', 'jalur_berkas_tanda_tangan')) {
            Schema::table('survei', function (Blueprint $table): void {
                $table->dropColumn('jalur_berkas_tanda_tangan');
            });
        }
    }

    public function down(): void
    {
        if (DB::table('survei')->whereNotNull('jalur_berkas_foto')->exists()) {
            throw new RuntimeException('Rollback akan menghilangkan jalur foto survei yang sudah tersimpan.');
        }

        Schema::table('survei', function (Blueprint $table): void {
            $table->string('jalur_berkas_tanda_tangan')->nullable();
            $table->dropColumn('jalur_berkas_foto');
        });
    }
};
