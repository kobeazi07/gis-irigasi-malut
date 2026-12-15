<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GisLayer extends Model
{
    protected $fillable = [
        'name',
        'category',
        'irrigation_area',
        'geometry_type',
        'arcgis_item_id',
        'jenis_data',
        'feature_service_url',
        'status',
        'active_upload_id',
        'total_features',
        'created_by',
    ];
    // protected $table = 'gis_layers';
    // protected $guarded = [];


    public function uploads()
    {
        return $this->hasMany(GisUpload::class, 'gis_layer_id');
    }

    public function activeUpload()
    {
        return $this->belongsTo(GisUpload::class, 'active_upload_id');
    }
    // public function di()
    // {
    //     return $this->belongsTo(Irigation_Area::class, 'di_id');
    // }
    public function tables()
    {
        return $this->hasMany(GisLayerTable::class, 'gis_layer_id');
    }
    protected function casts(): array
    {
        return [
            'color' => 'array',
        ];
    }
    protected static function booted(): void
    {
        static::creating(function ($layer) {
            if (empty($layer->color)) {
                $layer->color = [255, 152, 0, 0.5];
            }
        });
    }
}
