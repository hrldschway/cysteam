<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ReceiptEntry extends Model
{
    use HasFactory, Loggable;

    protected $appends = [
        'discounted_unit_price',
        'piece_quantity',
        'total_size_quantity',
    ];

    // To do: remove this. di na ata kelangan ito.
    public function getDiscountedUnitPriceAttribute()
    {
        return $this->purchaseOrderItem->discounted_unit_price;
    }

    public function getPieceQuantityAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this, 'received_quantity');
    }
        
    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getReceivedQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getBalanceAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }
    
    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
