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
        'medicine_id',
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
        $supplierPrice = str_replace(',', '', $this->supplier->supplierItems()->select('price')->where('medicine_id', $this->medicine_id)->first());

        return $supplierPrice ? trim(str_replace(',', '', strrchr($this->supplier->supplierItems()->select('price')->where('medicine_id', $this->medicine_id)->first()->price, ' '))) : '00.00';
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
     * Get the medicine that owns the purchase order item.
     *
     * @return void
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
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
}
