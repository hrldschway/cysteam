<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class InventoryAdjustment extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'item_id',
        'date',
        'adjustment_type',
        'transaction_type',
        'quantity',
        'reason',
        'is_subtracted',
        'user_id'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
     public function generalInventory()
     {
         return $this->morphOne(GeneralInventory::class, 'source');
     }

    public function scopeSearchInventoryAdjustments($query, $searchQuery = '')
    {
        return $query->whereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
    }
    public function getQuantityAttribute($value)
    {
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }
}
