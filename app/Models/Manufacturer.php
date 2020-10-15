<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];

    /**
     * The medicines that belong to the manufacturer.
     *
     * @return void
     */
    public function medicines($searchQuery = '')
    {
        return $this->belongsToMany(Medicine::class)
                    ->withTimestamps()
                    ->where(function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('generic_name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('effects', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('item_price', 'LIKE', '%' . $searchQuery . '%');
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
