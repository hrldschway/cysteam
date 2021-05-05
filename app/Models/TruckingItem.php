<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class TruckingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'trucking_id',
        'item_id',
        'quantity',
        'price'
    ];

    protected $appends = [
        'piece_quantity',
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPriceAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getActualQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getEndingInventoryAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPieceQuantityAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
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
    
    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class)
            ->withPivot('total')->withTimestamps();
    }

    public function bookingItems()
    {
        return $this->belongsToMany(BookingItem::class)
            ->withPivot('quantity')->withTimestamps();
    }
}
