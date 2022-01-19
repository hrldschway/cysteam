<?php

namespace App\Models;

use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ItemEndingInventory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'item_id',
        'ending_inventory_id',
        'beginning_inventory',
        'purchase',
        'sales_return',
        'inventory_adjustment',
        'item_sold',
        'ending_inventory'
    ];

    protected $attributes = [
        'cost_per_unit' => 0,
        'cost_of_sales' => 0,
        'cost_ending_inventory' => 0,
    ];

    public function getBeginningInventoryAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPurchaseAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getSalesReturnAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getItemSoldAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getEndingInventoryAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getInventoryAdjustmentAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function endingInventory()
    {
        return $this->belongsTo(EndingInventory::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
