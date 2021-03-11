<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruckingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'trucking_id',
        'item_id',
        'quantity',
        'price'
    ];

    public function getQuantityAttribute($value)
    {
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }

    public function getPriceAttribute($value)
    {
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }

    public function getActualQuantityAttribute($value)
    {
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }

    public function getEndingInventoryAttribute($value)
    {
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withPivot('inventory_id', 'quantity')->withTimestamps();
    }
}
