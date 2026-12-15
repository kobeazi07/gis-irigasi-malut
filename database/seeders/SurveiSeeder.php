<?php

namespace Database\Seeders;

use App\Models\Survei;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class SurveiSeeder extends Seeder
{
    public function run(): void
    {
        $survei = Survei::factory()->make([
            'tipe_bangunan' => 'Pintu air contoh',
            'jalur_berkas_foto' => 'foto-survei/'.Str::uuid().'.png',
        ]);
        $gambar = imagecreatetruecolor(640, 480);
        imagefill($gambar, 0, 0, imagecolorallocate($gambar, 235, 241, 243));
        $tinta = imagecolorallocate($gambar, 34, 49, 60);
        imagestring($gambar, 5, 244, 232, 'FOTO SURVEI CONTOH', $tinta);
        ob_start();
        imagepng($gambar);
        $png = ob_get_clean();

        $disk = Storage::disk('local');
        $jalur = $survei->jalur_berkas_foto;

        if ($png === false || ! $disk->put($jalur, $png)) {
            throw new RuntimeException('Foto survei contoh gagal disimpan.');
        }

        try {
            $survei->save();
        } catch (Throwable $error) {
            $disk->delete($jalur);

            throw $error;
        }
    }
}
