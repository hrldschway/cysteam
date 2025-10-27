<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Akaunting\Money\Money;
use App\Models\Presenters\PurchaseOrderItemPresenter;
use AttributeAccessor;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchaseOrderItem extends Model
{
    use HasFactory, Loggable;
    use PurchaseOrderItemPresenter;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'purchase_order_id',
        'item_id',
        'quantity',
        'price',
        'selling_price',
        'discount_rate',
        'discounted_price',
        'discount',
        'state',
        'supplier_item_id'
    ];

    /**
     * Attributes to be appended.
     *
     * @var array
     */
    protected $appends = [
        'amount',
        'remarks_count',
        'total_size_quantity',
        'piece_quantity',
        'discounted_unit_price',
    ];

    public function getOriginalQuantityAttribute($value)
    {
        if (empty($value) && empty(object_get($this->receiptEntry, 'received_quantity', null))) {
            $value = $this->quantity;
            $this->save();
        }

        return $value;
    }

    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    public function getAmountAttribute()
    {
        return Money::PHP($this->original_quantity * str_replace('₱', '', $this->price));
    }

    /**
     * Accessor the remarks count atribute.
     *
     * @return void
     */
    public function getRemarksCountAttribute()
    {
        return $this->comments()->count();
    }

    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getPieceQuantityAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this, 'original_quantity');
    }

    /**
     * Get the purchase order that owns the purchase order item.
     *
     * @return void
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    /**
     * Get the item that owns the purchase order item.
     *
     * @return void
     */
    public function item()
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    /**
     * Get all of the purchase order item's comments.
     *
     * @return void
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function expiredInventory()
    {
        return $this->hasOne(ExpiredInventory::class);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function receiptEntry()
    {
        return $this->hasOne(ReceiptEntry::class);
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }

    public function supplierItem()
    {
        return $this->belongsTo(SupplierItem::class);
    }

    /**
     * Get the correct supplier item for the specific purchase order's supplier and item
     * This method performs a direct query to ensure we get the right supplier item
     */
    public function getCorrectSupplierItem()
    {
        return SupplierItem::where('supplier_id', $this->purchaseOrder->supplier_id)
            ->where('item_id', $this->item_id)
            ->with('supplierItemDiscounts')
            ->first();
    }
}
