<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Irigation_Area extends Model
{
    use HasFactory;
    protected $table = 'irigation_area_tables';
    protected $guarded = [];

    public function rdi()
    {
        return $this->hasMany(GisLayer::class, 'di_id');
    }
}
