<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Brand extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = ['name'];

    public function scopeSearchBrands($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function items()
    {
        return $this->hasMany(Item::class);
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
}
