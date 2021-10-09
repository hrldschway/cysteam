<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Announcement extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'user_id',
        'title',
        'details'
    ];

    public function scopeSearchAnnouncements($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     /**
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    /**
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    // public function profilePhoto()
    // {
    //     return $this->getMedia('profile-photo');
    // }
}
