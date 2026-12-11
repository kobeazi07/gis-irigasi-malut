<?php

namespace Database\Factories;

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\KondisiBangunan;
use App\Models\Survei;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Survei> */
class SurveiFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'jenis_bangunan' => fake()->randomElement(JenisBangunan::cases()),
            'tipe_bangunan' => fake()->randomElement(['Pintu air', 'Bangunan bagi', 'Bangunan sadap']),
            'fungsi_bangunan' => fake()->randomElement(FungsiBangunan::cases()),
            'kondisi_bangunan' => fake()->randomElement(KondisiBangunan::cases()),
            'tanggal_survei' => today()->toDateString(),
            'lintang' => fake()->latitude(-3, 2),
            'bujur' => fake()->longitude(124, 130),
            'jalur_berkas_tanda_tangan' => 'tanda-tangan-survei/'.fake()->uuid().'.png',
        ];
    }
}
