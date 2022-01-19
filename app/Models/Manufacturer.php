<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Manufacturer extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The items that belong to the manufacturer.
     *
     * @return void
     */
    public function items($searchQuery = '')
    {
        return $this->belongsToMany(Item::class)
                    ->withTimestamps()
                    ->where(function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('generic_name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('effects', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('price', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    /**
     * Local scope for searching manufacturers.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchManufacturers($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
}
