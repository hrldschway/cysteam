<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    ];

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
        if((!strpos(request()->route()->getName(), 'edit') !== false) && (request()->isMethod('GET'))) {
            return 'PHP ' . number_format($value, 2);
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
