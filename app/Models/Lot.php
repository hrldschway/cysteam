<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    use HasFactory;

    /**
    * Set the fillable columns.
    *
    * @var array
    */
    protected $fillable = [
        'lot_number',
        'expiration_date'
    ];

    /**
     * The inventories that belong to the lot.
     * 
     * @return void
     */
    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps();
    }

    /**
     * Local scope for searching lot.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchLots($query, $searchQuery = '')
    {
        if(!empty($searchQuery)) {
            return  $query->whereLotNumber($searchQuery)
                        ->orWhere('expiration_date', $searchQuery);
        }
        
    }
}
