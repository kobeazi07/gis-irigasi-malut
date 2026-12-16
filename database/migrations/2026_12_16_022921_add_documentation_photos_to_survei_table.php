<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'jalur_berkas_dokumentasi_bangunan_utama',
        'jalur_berkas_dokumentasi_bangunan_irigasi',
        'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain',
    ];

    public function up(): void
    {
        Schema::table('survei', function (Blueprint $table): void {
            foreach (self::COLUMNS as $column) {
                $table->string($column)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (DB::table('survei')->whereNotNull(self::COLUMNS, 'or')->exists()) {
            throw new RuntimeException('Rollback akan menghilangkan jalur dokumentasi survei yang sudah tersimpan.');
        }

        Schema::table('survei', function (Blueprint $table): void {
            $table->dropColumn(self::COLUMNS);
        });
    }
};
