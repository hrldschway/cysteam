<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Category extends Model
{
    use HasFactory, HasMedia, SoftDeletes, Loggable;

    protected $fillable = [
        'name',
        'image',
    ];

    public function items($searchQuery = '')
    {
        return $this->hasMany(Item::class)->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    public function images()
    {
        return $this->getMedia('images');
    }

    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }
    public function scopeSearchCategories($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
}
