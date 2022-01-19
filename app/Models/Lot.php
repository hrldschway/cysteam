<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Lot extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    /**
    * Set the fillable columns.
    *
    * @var array
    */
    protected $fillable = [
        'lot_number',
        'expiration_date'
    ];

    protected $dates = [
        'expiration_date',
        'created_at',
        'updated_at'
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
        if(!is_null(request()->route()) && !strpos(request()->route()->getName(), 'edit') !== false) {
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
                $query->where('purchase_price', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('quantity', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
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
        return $query->where('lot_number', 'LIKE', '%' . $searchQuery . '%');
    }
}
