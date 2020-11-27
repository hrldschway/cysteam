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

    protected $appends = [
        'quantity'
    ];

    public function getQuantityAttribute()
    {
        return $this->inventories->sum('quantity');
    }

    /**
     * Accessor for expiration date attribute.
     * 
     * @return void
     */
    public function getExpirationDateAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * The inventories that belong to the lot.
     * 
     * @return void
     */
    public function inventories($searchQuery = '')
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps()
            ->where(function ($query) use ($searchQuery) {
                $query->wherePurchasePrice('cost_price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('cost_price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('warehouse', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('medicine', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
        });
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
