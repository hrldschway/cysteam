<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;

class Brand extends Model
{
    use HasFactory, HasMedia, SoftDeletes;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * Local scope for searching labels.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchBrands($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    /**
     * Get the items of the brand.
     *
     * @return void
     */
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
