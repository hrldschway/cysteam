<?php

namespace App\Models;

use Optix\Media\Models\Media as BaseMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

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
