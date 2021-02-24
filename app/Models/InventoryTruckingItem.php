<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTruckingItem extends Model
{
    use HasFactory;

    public function truckingItem()
    {
        return $this->belongsTo(TruckingItem::class);
    }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps();
    }
}
