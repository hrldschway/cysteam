<?php

namespace App\Models;

use App\Models\Presenters\InventoryCountDiscrepancyPresenter;
use AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class InventoryCountDiscrepancy extends Model
{
    use HasFactory, Loggable;
    use InventoryCountDiscrepancyPresenter;

    protected $fillable = [
        'item_id',
        'quantity',
        'actual_inventory',
        'discrepancy',
        'date',
    ];

    protected $appends = [
        'quantity_by_piece'
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getActualInventoryAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }
    
    public function getDiscrepancyAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function scopeSearchInventoryCountDiscrepancies($query, $search = '') 
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('item', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
        });
    }
    
    public function inventoryExpense()
    {
        return $this->hasOne(InventoryExpense::class);
    }

    public function inventory()
    {
        return $this->morphOne(Inventory::class, 'source');
    }
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
