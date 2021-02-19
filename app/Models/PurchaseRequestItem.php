<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Akaunting\Money\Money;

class PurchaseRequestItem extends Model
{
    use HasFactory;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'quantity',
        'price',
        'discount',
        'discount_rate',
        'discounted_price',
        'item_id',
        'supplier_id',
    ];

    /**
     * Appended attributes.
     *
     * @var array
     */
    protected $appends = [
        'amount',
        'supplier_price',
    ];

    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    public function getSupplierPriceAttribute()
    {
        $supplierPrice = str_replace(',', '', $this->supplier->supplierItems()->select('price')->where('item_id', $this->item_id)->first());

        return $supplierPrice ? trim(str_replace(',', '', strrchr($this->supplier->supplierItems()->select('price')->where('item_id', $this->item_id)->first()->price, ' '))) : '00.00';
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

    /**
     * Accessor for price attribute.
     *
     * @return void
     */
    public function getPriceAttribute($value)
    {
        if((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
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
        $whole = (int) $value;
        $fraction = $value - $whole;
        if($fraction == '.0') {
            return $whole;
        }
        
        return $value;
    }
}
