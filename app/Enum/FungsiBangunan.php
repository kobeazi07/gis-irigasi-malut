<?php

namespace App\Enum;

enum FungsiBangunan: string
{
    case Berfungsi = 'berfungsi';
    case TidakBerfungsi = 'tidak_berfungsi';

    public function label(): string
    {
        return match ($this) {
            self::Berfungsi => 'Berfungsi',
            self::TidakBerfungsi => 'Tidak Berfungsi',
        };
    }
}
