<?php

namespace Database\Seeders;

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\JenisKerusakan;
use App\Enum\KondisiBangunan;
use App\Enum\StatusLaporanKerusakan;
use App\Models\LaporanKerusakan;
use App\Models\Survei;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class BukuPanduanSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Data dummy buku panduan hanya boleh dimuat di lingkungan local atau testing.');
        }

        $contoh = [
            [
                'status' => StatusLaporanKerusakan::Diterima,
                'jenis_kerusakan' => JenisKerusakan::Saluran,
                'tipe_bangunan' => 'Pintu air',
                'kondisi' => KondisiBangunan::RusakSedang,
                'keterangan' => 'Dinding saluran primer retak.',
                'tindak_lanjut' => null,
            ],
            [
                'status' => StatusLaporanKerusakan::Diproses,
                'jenis_kerusakan' => JenisKerusakan::BangunanIrigasi,
                'tipe_bangunan' => 'Bangunan bagi',
                'kondisi' => KondisiBangunan::RusakBerat,
                'keterangan' => 'Pintu bangunan bagi macet dan aliran ke petak sawah terganggu.',
                'tindak_lanjut' => 'Petugas sedang memeriksa mekanisme pintu dan menyiapkan jadwal perbaikan.',
            ],
            [
                'status' => StatusLaporanKerusakan::Selesai,
                'jenis_kerusakan' => JenisKerusakan::Saluran,
                'tipe_bangunan' => 'Bangunan sadap',
                'kondisi' => KondisiBangunan::Baik,
                'keterangan' => 'Sedimen menyumbat saluran sekunder.',
                'tindak_lanjut' => 'Sedimen telah dibersihkan dan aliran kembali normal.',
            ],
        ];

        $nomorLaporan = Cache::lock('seeder:buku-panduan', 60)->block(10, function () use ($contoh): array {
            $faker = FakerFactory::create('id_ID');
            $faker->seed(2026);
            $foto = $this->gambarContoh();
            $berkasBaru = ['public' => [], 'local' => []];

            try {
                return DB::transaction(function () use ($contoh, $faker, $foto, &$berkasBaru): array {
                    $nomorLaporan = [];

                    foreach ($contoh as $data) {
                        $status = $data['status'];
                        $lintang = $faker->latitude(0.60, 0.85);
                        $bujur = $faker->longitude(127.38, 127.53);
                        $jalurLaporan = "foto-laporan-kerusakan/buku-panduan/{$status->value}.jpg";
                        $jalurSurvei = "foto-survei/buku-panduan/{$status->value}.jpg";
                        $this->simpanFoto('public', $jalurLaporan, $foto, $berkasBaru['public']);
                        $this->simpanFoto('local', $jalurSurvei, $foto, $berkasBaru['local']);

                        $laporan = LaporanKerusakan::query()
                            ->whereHas('foto', fn (Builder $query): Builder => $query->where('jalur_berkas', $jalurLaporan))
                            ->first();
                        $detail = $data['jenis_kerusakan'] === JenisKerusakan::Saluran ? [
                            'tipe_pasangan_saluran' => $faker->randomElement(['Pasangan batu', 'Beton']),
                            'panjang_kerusakan_meter' => number_format($faker->randomFloat(2, 5, 20), 2, '.', ''),
                            'a1_cm' => (string) $faker->numberBetween(30, 60),
                            'ld_cm' => (string) $faker->numberBetween(60, 100),
                        ] : null;
                        $keterangan = $data['keterangan'];
                        if ($detail !== null) {
                            $panjang = number_format((float) $detail['panjang_kerusakan_meter'], 2, ',', '.');
                            $keterangan .= " Panjang area terdampak {$panjang} meter.";
                        }

                        $atributLaporan = [
                            'jenis_kerusakan' => $data['jenis_kerusakan']->value,
                            'nama_pelapor' => $faker->name().' (Demo)',
                            'nomor_telepon' => '081234567891',
                            'lokasi' => $faker->streetName().' (Demo)',
                            'lintang' => $lintang,
                            'bujur' => $bujur,
                            'nama_daerah_irigasi' => 'DI Demo '.$faker->lastName(),
                            'keterangan' => $keterangan,
                        ];
                        if ($laporan === null) {
                            $laporan = LaporanKerusakan::simpanLaporan($atributLaporan, $detail, [['jalur_berkas' => $jalurLaporan]]);
                        } elseif ($detail !== null) {
                            $laporan->detailSaluran()->updateOrCreate([], $detail);
                        }

                        $laporan->update([
                            ...$atributLaporan,
                            'status' => $status,
                            'tindak_lanjut' => $data['tindak_lanjut'],
                        ]);
                        $nomorLaporan[$status->value] = $laporan->nomor_pelaporan;

                        Survei::query()->updateOrCreate(['jalur_berkas_foto' => $jalurSurvei], [
                            'jenis_bangunan' => JenisBangunan::BangunanIrigasi,
                            'tipe_bangunan' => $data['tipe_bangunan'].' Demo '.strtoupper($faker->bothify('?##')),
                            'fungsi_bangunan' => $data['kondisi'] === KondisiBangunan::RusakBerat
                                ? FungsiBangunan::TidakBerfungsi
                                : FungsiBangunan::Berfungsi,
                            'kondisi_bangunan' => $data['kondisi'],
                            'tanggal_survei' => $laporan->dibuat_pada->copy()
                                ->timezone('Asia/Jayapura')->subDays($faker->numberBetween(0, 7))->toDateString(),
                            'lintang' => $lintang,
                            'bujur' => $bujur,
                        ]);
                    }

                    return $nomorLaporan;
                });
            } catch (Throwable $error) {
                foreach ($berkasBaru as $disk => $jalur) {
                    Storage::disk($disk)->delete($jalur);
                }

                throw $error;
            }
        });

        foreach ($nomorLaporan as $status => $nomor) {
            $this->command?->info($nomor.' — '.ucfirst($status));
        }
    }

    private function gambarContoh(): string
    {
        $gambar = imagecreatetruecolor(800, 450);
        imagefill($gambar, 0, 0, imagecolorallocate($gambar, 237, 248, 243));
        imagefilledrectangle($gambar, 0, 0, 799, 84, imagecolorallocate($gambar, 7, 93, 76));
        $putih = imagecolorallocate($gambar, 255, 255, 255);
        $hijau = imagecolorallocate($gambar, 7, 93, 76);
        imagestring($gambar, 5, 34, 35, 'WEBGIS IRIGASI MALUKU UTARA', $putih);
        imagestring($gambar, 5, 34, 212, 'FOTO DUMMY UNTUK BUKU PANDUAN', $hijau);

        ob_start();
        try {
            $berhasil = imagejpeg($gambar, null, 85);
            $isi = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (! $berhasil || ! $isi) {
            throw new RuntimeException('Foto dummy gagal dibuat.');
        }

        return $isi;
    }

    /** @param list<string> $berkasBaru */
    private function simpanFoto(string $namaDisk, string $jalur, string $isi, array &$berkasBaru): void
    {
        $disk = Storage::disk($namaDisk);
        if ($disk->exists($jalur)) {
            return;
        }

        $berkasBaru[] = $jalur;

        if (! $disk->put($jalur, $isi)) {
            throw new RuntimeException('Foto dummy gagal disimpan.');
        }
    }
}
