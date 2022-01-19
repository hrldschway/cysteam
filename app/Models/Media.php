<?php

namespace App\Models;

use Optix\Media\Models\Media as BaseMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Media extends BaseMedia
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name', 'file_name', 'disk', 'mime_type', 'size',
    ];

    protected $appends = [
        'imageUrl', 'thumbnailUrl'
    ];

    public function getImageUrlAttribute()
    {
        return '/storage//' . $this->id . '/' . $this->file_name;
    }

    public function getThumbnailUrlAttribute()
    {
        return '/storage//' . $this->id . '/conversions/thumbnail/' . $this->file_name;
    }
}
