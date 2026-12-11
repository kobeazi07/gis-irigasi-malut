<?php

namespace Database\Seeders;

use App\Models\Survei;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class SurveiSeeder extends Seeder
{
    public function run(): void
    {
        $survei = Survei::factory()->make(['tipe_bangunan' => 'Pintu air contoh']);
        $gambar = imagecreatetruecolor(600, 176);
        imagealphablending($gambar, false);
        imagesavealpha($gambar, true);
        $transparan = imagecolorallocatealpha($gambar, 0, 0, 0, 127);
        imagefill($gambar, 0, 0, $transparan);
        $tinta = imagecolorallocate($gambar, 0, 0, 0);
        imagestring($gambar, 5, 148, 78, 'CONTOH TANDA TANGAN', $tinta);
        ob_start();
        imagepng($gambar);
        $png = ob_get_clean();

        $disk = Storage::disk('local');
        $jalur = $survei->jalur_berkas_tanda_tangan;

        if ($png === false || ! $disk->put($jalur, $png)) {
            throw new RuntimeException('Berkas tanda tangan contoh gagal disimpan.');
        }

        try {
            $survei->save();
        } catch (Throwable $error) {
            $disk->delete($jalur);

            throw $error;
        }
    }
}
