<?php

namespace App\Enum;

enum StatusLaporanKerusakan: string
{
    case Diterima = 'diterima';
    case Diproses = 'diproses';
    case Selesai = 'selesai';
}
