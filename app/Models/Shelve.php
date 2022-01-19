<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Shelve extends Model
{
    use HasFactory, HasMedia, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The inventories that belong to the shelve.
     *
     * @return void
     */
    public function inventories($searchQuery = '')
    {
        return $this->belongsToMany(Inventory::class)
                    ->withTimestamps()
                    ->whereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    /**
     * Local scope for searching shelves.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchShelves($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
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
}
