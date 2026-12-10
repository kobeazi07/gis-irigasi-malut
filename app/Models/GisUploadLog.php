<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GisUploadLog extends Model
{
    protected $fillable = [
        'gis_upload_id',
        'step',
        'status',
        'message',
        'details',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'details' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function upload()
    {
        return $this->belongsTo(
            GisUpload::class,
            'gis_upload_id'
        );
    }
}
