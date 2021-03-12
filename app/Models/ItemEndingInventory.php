<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemEndingInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'ending_inventory_id',
        'beginning_inventory',
        'purchase',
        'sales_return',
        'inventory_adjustment',
        'items_sold',
        'ending_inventory'
    ];

    protected $attributes = [
        'cost_per_unit' => 0,
        'cost_of_sales' => 0,
        'cost_ending_inventory' => 0,
    ];

    public function endingInventory()
    {
        return $this->belongsTo(EndingInventory::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
