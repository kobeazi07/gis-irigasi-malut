<?php

namespace App\Models;

use App\Enum\JenisKerusakan;
use App\Enum\StatusLaporanKerusakan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'nomor_pelaporan',
    'jenis_kerusakan',
    'nama_pelapor',
    'nomor_telepon',
    'lokasi',
    'lintang',
    'bujur',
    'nama_daerah_irigasi',
    'keterangan',
    'status',
    'tindak_lanjut',
])]
class LaporanKerusakan extends Model
{
    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'laporan_kerusakan';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'jenis_kerusakan' => JenisKerusakan::class,
            'status' => StatusLaporanKerusakan::class,
            'lintang' => 'decimal:6',
            'bujur' => 'decimal:6',
        ];
    }

    /** @return HasOne<DetailSaluranLaporanKerusakan, $this> */
    public function detailSaluran(): HasOne
    {
        return $this->hasOne(DetailSaluranLaporanKerusakan::class, 'laporan_kerusakan_id');
    }

    /** @return HasMany<FotoLaporanKerusakan, $this> */
    public function foto(): HasMany
    {
        return $this->hasMany(FotoLaporanKerusakan::class, 'laporan_kerusakan_id');
    }

    /**
     * @param  array{jenis_kerusakan: string, nama_pelapor: string, nomor_telepon: string, lokasi?: string|null, lintang: float, bujur: float, nama_daerah_irigasi: string, keterangan: string}  $data
     * @param  array<string, string|null>|null  $detail
     * @param  list<array{jalur_berkas: string}>  $foto
     */
    public static function simpanLaporan(array $data, ?array $detail, array $foto): self
    {
        $tahun = now('Asia/Jayapura')->year;

        return DB::transaction(function () use ($data, $detail, $foto, $tahun): self {
            DB::table('urutan_pelaporan_tahunan')->insertOrIgnore(['tahun' => $tahun]);

            $urutan = DB::table('urutan_pelaporan_tahunan')->where('tahun', $tahun);
            $urutan->increment('nomor_terakhir');

            $data['nomor_pelaporan'] = sprintf('LP-%d-%04d', $tahun, $urutan->value('nomor_terakhir'));
            $laporan = self::query()->create($data);

            if ($detail !== null) {
                $laporan->detailSaluran()->create($detail);
            }

            $laporan->foto()->createMany($foto);

            return $laporan;
        }, attempts: 3);
    }
}
