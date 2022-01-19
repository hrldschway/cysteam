<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class InventoryExpense extends Model
{
    use HasFactory, Loggable;

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function inventoryCountDiscrepancy()
    {
        return $this->belongsTo(InventoryCountDiscrepancy::class);
    }
}
