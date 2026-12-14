<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tambahLintang = ! Schema::hasColumn('laporan_kerusakan', 'lintang');
        $tambahBujur = ! Schema::hasColumn('laporan_kerusakan', 'bujur');

        Schema::table('laporan_kerusakan', function (Blueprint $table) use ($tambahLintang, $tambahBujur): void {
            if ($tambahLintang) {
                $table->decimal('lintang', 8, 6)->nullable();
            }

            if ($tambahBujur) {
                $table->decimal('bujur', 9, 6)->nullable();
            }
        });

        Schema::table('foto_laporan_kerusakan', function (Blueprint $table): void {
            $table->decimal('lintang', 8, 6)->nullable()->change();
            $table->decimal('bujur', 9, 6)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('laporan_kerusakan')->whereNotNull('lintang')->orWhereNotNull('bujur')->exists()
            || DB::table('foto_laporan_kerusakan')->whereNull('lintang')->orWhereNull('bujur')->exists()) {
            throw new RuntimeException('Rollback akan menghilangkan koordinat laporan atau membuat foto tanpa koordinat tidak valid.');
        }

        Schema::table('foto_laporan_kerusakan', function (Blueprint $table): void {
            $table->decimal('lintang', 8, 6)->change();
            $table->decimal('bujur', 9, 6)->change();
        });

        Schema::table('laporan_kerusakan', function (Blueprint $table): void {
            $table->dropColumn(['lintang', 'bujur']);
        });
    }
};
