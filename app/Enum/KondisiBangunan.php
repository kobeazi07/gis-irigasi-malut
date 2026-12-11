<?php

namespace App\Enum;

enum KondisiBangunan: string
{
    case Baik = 'baik';
    case Rusak = 'rusak';
    case RusakRingan = 'rusak_ringan';
    case RusakSedang = 'rusak_sedang';
    case RusakBerat = 'rusak_berat';
    case TidakDinilai = 'tidak_dinilai';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::Rusak => 'Rusak',
            self::RusakRingan => 'Rusak Ringan',
            self::RusakSedang => 'Rusak Sedang',
            self::RusakBerat => 'Rusak Berat',
            self::TidakDinilai => 'Tidak Dinilai',
        };
    }
}
