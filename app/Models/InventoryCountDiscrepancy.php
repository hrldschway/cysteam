<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryCountDiscrepancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'quantity',
        'actual_inventory',
        'discrepancy',
        'date',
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

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }
}
