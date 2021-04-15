<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class ReceiptEntry extends Model
{
    use HasFactory;

    protected $appends = [
        'piece_quantity',
    ];

    public function getPieceQuantityAttribute()
    {
        $totalSizeQuantity = 0;

        foreach($this->sizes as $size) {
            $totalSizeQuantity += $size->quantity * $size->pivot->total;
        }

        if($this->received_quantity > $totalSizeQuantity) {
            return $this->received_quantity - $totalSizeQuantity;
        }

        return 0;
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
