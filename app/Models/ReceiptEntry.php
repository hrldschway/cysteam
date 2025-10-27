<?php

namespace App\Models;

use App\Models\Presenters\ReceiptEntryPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class ReceiptEntry extends Model
{
    use HasFactory;
    use ReceiptEntryPresenter;

    protected $fillable = [
        'item_id',
        'purchase_order_item_id',
        'received_quantity',
        'balance',
        'cost_per_unit',
        'total_cost',
        'is_saved'
    ];

    protected $appends = [
        'final_unit_price',
        'piece_quantity',
        'total_size_quantity',
    ];

    public function getFinalUnitPriceAttribute(): float
    {
        return $this->purchaseOrderItem->final_unit_price;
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
        return $this->belongsTo(Item::class)->withTrashed();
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
