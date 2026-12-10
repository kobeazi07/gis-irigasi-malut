<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tipe_pasangan_saluran',
    'panjang_kerusakan_meter',
    'a1_cm', 'b1_cm', 'c1_cm', 'd1_cm', 'e1_cm',
    'a2_cm', 'b2_cm', 'c2_cm', 'd2_cm', 'e2_cm',
    'ld_cm', 'td_cm',
])]
class DetailSaluranLaporanKerusakan extends Model
{
    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'detail_saluran_laporan_kerusakan';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'panjang_kerusakan_meter' => 'decimal:2',
            'a1_cm' => 'decimal:2',
            'b1_cm' => 'decimal:2',
            'c1_cm' => 'decimal:2',
            'd1_cm' => 'decimal:2',
            'e1_cm' => 'decimal:2',
            'a2_cm' => 'decimal:2',
            'b2_cm' => 'decimal:2',
            'c2_cm' => 'decimal:2',
            'd2_cm' => 'decimal:2',
            'e2_cm' => 'decimal:2',
            'ld_cm' => 'decimal:2',
            'td_cm' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<LaporanKerusakan, $this> */
    public function laporanKerusakan(): BelongsTo
    {
        return $this->belongsTo(LaporanKerusakan::class, 'laporan_kerusakan_id');
    }
}
