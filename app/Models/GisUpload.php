<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GisUpload extends Model
{
    protected $fillable = [
        'gis_layer_id',
        'original_filename',
        'source_format',
        'storage_path',
        'source_item_id',
        'service_item_id',
        'total_features',
        'status',
        'error_message',
        'uploaded_by',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function layer()
    {
        return $this->belongsTo(GisLayer::class, 'gis_layer_id');
    }

    public function logs()
    {
        return $this->hasMany(GisUploadLog::class, 'gis_upload_id');
    }
}
