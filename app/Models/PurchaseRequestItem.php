<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PurchaseRequestItem extends Model
{
    use HasFactory, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'purchase_request_id',
        'quantity',
        'price',
        'discount',
        'discount_rate',
        'discounted_price',
        'item_id',
        'supplier_id',
        'supplier_item_id'
    ];

    /**
     * Appended attributes.
     *
     * @var array
     */
    protected $appends = [
        'amount',
        'supplier_price',
        'total_size_quantity',
        'piece_quantity',
        'discounted_unit_price',
    ];

    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    public function getSupplierPriceAttribute()
    {
        $correctSupplierItem = $this->getCorrectSupplierItem();
        if ($correctSupplierItem) {
            return (float) $correctSupplierItem->price;
        }
        
        // Fallback to direct query if no supplier item found
        return (float) SupplierItem::select('price')
            ->where('supplier_id', $this->supplier_id)
            ->where('item_id', $this->item_id)
            ->pluck('price')->first() ?? 0;
    }


    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    public function getAmountAttribute()
    {
        return 'PHP ' . number_format(($this->quantity * strrchr($this->price, ' ')), 2);
    }

    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getPieceQuantityAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function getDiscountedUnitPriceAttribute()
    {
        // Use the correct supplier item based on supplier_id and item_id
        $correctSupplierItem = $this->getCorrectSupplierItem();
        
        if ($correctSupplierItem) {
            $supplierItemDiscounts = $correctSupplierItem->supplierItemDiscounts;

            $discountedPrice = $this->price;

            foreach ($supplierItemDiscounts as $supplierItemDiscount) {
                if ($supplierItemDiscount->is_percentage) {
                    $discountedPrice -= ($discountedPrice * ($supplierItemDiscount->discount / 100));
                } else {
                    $discountedPrice -= $supplierItemDiscount->discount;
                }
            }

            return $discountedPrice;
        } else {
            return $this->price; // Return original price if no supplier item found
        }
    }

    /**
     * Get the purchase order that owns the purchase order item.
     *
     * @return void
     */
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    /**
     * Get the item that owns the purchase order item.
     *
     * @return void
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the supplier that owns the purchase order item.
     *
     * @return void
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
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
     * Get the correct supplier item for the specific supplier and item
     * This method performs a direct query to ensure we get the right supplier item
     */
    public function getCorrectSupplierItem()
    {
        return SupplierItem::where('supplier_id', $this->supplier_id)
            ->where('item_id', $this->item_id)
            ->with('supplierItemDiscounts')
            ->first();
    }
}
