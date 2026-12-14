<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() || DB::connection()->pretending()) {
            return;
        }

        $disk = Storage::disk('local');
        $direktori = 'tanda-tangan-survei';

        if ($disk->directoryExists($direktori) && ! $disk->deleteDirectory($direktori)) {
            throw new RuntimeException('Direktori tanda tangan survei lama gagal dihapus.');
        }
    }

    public function down(): void
    {
        // Berkas tanda tangan lama yang dihapus tidak bisa dikembalikan.
    }
};
