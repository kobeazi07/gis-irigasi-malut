<?php

namespace App\Models;

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\KondisiBangunan;
use Database\Factories\SurveiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'client_uuid',
    'jenis_bangunan',
    'tipe_bangunan',
    'fungsi_bangunan',
    'kondisi_bangunan',
    'status',
    'tanggal_survei',
    'lintang',
    'bujur',
    'jalur_berkas_foto',
    'jalur_berkas_dokumentasi_bangunan_utama',
    'jalur_berkas_dokumentasi_bangunan_irigasi',
    'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain',
    'arcgis_object_id',
])]
class Survei extends Model
{
    /** @use HasFactory<SurveiFactory> */
    use HasFactory;

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    public const KATEGORI_FOTO = [
        'foto' => 'Foto Kondisi Bangunan',
        'dokumentasi_bangunan_utama' => 'Dokumentasi Bangunan Utama (Foto dari sisi berbeda)',
        'dokumentasi_bangunan_irigasi' => 'Dokumentasi Bangunan Irigasi',
        'dokumentasi_bangunan_irigasi_sisi_lain' => 'Dokumentasi Bangunan Irigasi (Foto dari sisi berbeda)',
    ];

    protected $table = 'survei';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'jenis_bangunan' => JenisBangunan::class,
            'fungsi_bangunan' => FungsiBangunan::class,
            'kondisi_bangunan' => KondisiBangunan::class,
            'tanggal_survei' => 'date',
            'lintang' => 'decimal:6',
            'bujur' => 'decimal:6',
        ];
    }
}
