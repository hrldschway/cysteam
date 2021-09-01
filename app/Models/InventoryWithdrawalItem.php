<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryWithdrawalItem extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'inventory_withdrawal_id',
        'item_id',
        'quantity'
    ];

    public function inventoryWithdrawal()
    {
        return $this->belongsTo(InventoryWithdrawal::class);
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
