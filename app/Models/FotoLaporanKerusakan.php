<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['jalur_berkas', 'lintang', 'bujur'])]
class FotoLaporanKerusakan extends Model
{
    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'foto_laporan_kerusakan';

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['lintang' => 'decimal:6', 'bujur' => 'decimal:6'];
    }

    /** @return BelongsTo<LaporanKerusakan, $this> */
    public function laporanKerusakan(): BelongsTo
    {
        return $this->belongsTo(LaporanKerusakan::class, 'laporan_kerusakan_id');
    }
}
