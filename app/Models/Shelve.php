<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Shelve extends Model
{
    use HasFactory, HasMedia;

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
                    ->whereHas('medicine', function ($query) use ($searchQuery) {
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

    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }
}
