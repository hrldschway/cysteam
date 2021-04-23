<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'item_id',
        'price',
        'quantity'
    ];

    protected $appends = [
        'discount_rate',
        'price_with_tax',
        'price_with_discount',
        'total_price',
        'total_size_quantity',
        'quantity_by_piece',
    ];

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getServedQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getPriceWithTaxAttribute()
    {
        return round($this->price * 1.12, 2);
    }

    public function getTotalPriceAttribute()
    {
        return (env('VATABLE') == 1 
            ? $this->price_with_tax : $this->price) 
            * ((100 - $this->discount_rate) / 100)
            * $this->quantity;
    }
    
    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function getDiscountRateAttribute()
    {
        $discountRate = 0;
        $pricing = object_get($this->booking->customer, 'pricing', false);
        if($pricing) {
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $this->item_id)->first();

            if($pricingItem) {
                $discountRate = $pricingItem->discount_rate;
            } else {
                $discountRate = $pricing->discount_rate;
            }
        }

        return $discountRate;
    }

    public function getPriceWithDiscountRateAttribute()
    {
        return ($this->price_with_tax 
            * (100 - $this->discount_rate) / 100);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }
}
