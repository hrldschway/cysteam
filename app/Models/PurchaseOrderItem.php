<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Akaunting\Money\Money;

class PurchaseOrderItem extends Model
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
        'state',
        'medicine_id',
    ];

    /**
     * Attributes to be appended.
     *
     * @var array
     */
    protected $appends = [
        'amount',
        'remarks_count'
    ];

    /**
     * Accessor for amount attribute.
     *
     * @return void
     */
    public function getAmountAttribute()
    {
        return Money::PHP($this->quantity * str_replace('₱', '', $this->price));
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
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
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
     * Get all of the purchase order item's comments.
     *
     * @return void
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

}
