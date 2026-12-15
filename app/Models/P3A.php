<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class P3A extends Model
{
    protected $table = 'p3as';

    protected $fillable = [
        'nama_p3a',
        'tanggal_pembentukan',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'luas_layanan_irigasi',
        'nama_ketua',
        'nik',
        'no_hp',
        'informasi_tambahan',
    ];

    protected $casts = [
        'tanggal_pembentukan' => 'date',
        'luas_layanan_irigasi' => 'decimal:2',
    ];
}
