<?php

namespace App\Enum;

enum JenisBangunan: string
{
    case BangunanUtama = 'bangunan_utama';
    case BangunanIrigasi = 'bangunan_irigasi';

    public function label(): string
    {
        return match ($this) {
            self::BangunanUtama => 'Bangunan Utama',
            self::BangunanIrigasi => 'Bangunan Irigasi',
        };
    }
}
