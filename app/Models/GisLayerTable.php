<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GisLayerTable extends Model
{
    protected $fillable = [
        'gis_layer_id',
        'arcgis_layer_id',
        'layer_name',
        'geometry_type',
    ];

    public function layer(): BelongsTo
    {
        return $this->belongsTo(GisLayer::class, 'gis_layer_id');
    }
}
