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
        'discount_rate_amount',
        'gross_amount',
        'price_with_tax',
        'price_with_discount',
        'total_discount',
        'total_price',
        'total_size_quantity',
        'quantity_by_piece',
        'served_quantity_sizes',
        'served_quantity_piece',
        'served_quantity_total_price',
    ];

    protected $attributes = [
        'served_quantity' => 0,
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
        return round(applyTax($this->price), 2);
    }

    public function getUnitDiscountAttribute()
    {
        return $this->price_with_tax * ($this->discount_rate / 100);
    }

    public function getPriceWithDiscountAttribute()
    {
        return $this->price_with_tax - $this->unit_discount;
    }

    public function getTotalPriceAttribute()
    {
        return ($this->price_with_tax
            * ((100 - $this->discount_rate) / 100))
            * $this->quantity;
    }

    public function getTotalDiscountAttribute()
    {
        return round((env('VATABLE') == 1 
            ? $this->price_with_tax : $this->price) 
            * ($this->discount_rate / 100)
            * $this->served_quantity, 2);
    }

    public function getGrossAmountAttribute()
    {
        return (env('VATABLE') == 1 
            ? $this->price_with_tax : $this->price) 
            * $this->served_quantity;
    }

    public function getServedQuantityTotalPriceAttribute()
    {
        return round((env('VATABLE') == 1 
            ? $this->price_with_tax : $this->price) 
            * ((100 - $this->discount_rate) / 100)
            * $this->served_quantity, 2);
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
            $pricingItem = $pricing->pricingItems()->where('item_id', $this->item_id)->first();

            $discountRate = $pricing->discount_rate;

            if($pricingItem) {
                if($pricingItem->is_percentage) {
                    $discountRate = $pricingItem->discount;
                } else {
                    $discountRate = round(($pricingItem->discount / (env('VATABLE') == 1 ? $this->price_with_tax : $this->price)) * 100, 2);
                }
            }
        }

        return $discountRate;
    }

    public function getPriceWithDiscountRateAttribute()
    {
        return ((env('VATABLE') ? $this->price_with_tax : $this->price) 
            * (100 - $this->discount_rate) / 100);
    }

    public function getDiscountRateAmountAttribute()
    {
        return (env('VATABLE') == 1 
            ? $this->price_with_tax : $this->price) 
            * ($this->discount_rate / 100);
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

    public function getServedQuantitySizesAttribute()
    {
        $newSizes = collect();
        $currentServedQuantity = $this->served_quantity;
        foreach($this->sizes as $size) {
            $currentTotalSize = 0;
            $newSize = new Size();
            for($i = 0; $i < $size->pivot->total; $i++) {
                if($currentServedQuantity >= $size->quantity) {
                    $currentTotalSize++;
                    $currentServedQuantity -= $size->quantity;
                    $newSize->id = $size->id;
                    $newSize->name = $size->name;
                    $newSize->quantity = $size->quantity;
                    $newSize->unit_of_measurement = $size->unit_of_measurement;
                    $newSize->pivot_total = $currentTotalSize;
                }
            }
            ($newSize->total_quantity > 0) && $newSizes->push($newSize);
        }
        return $newSizes;
    }

    public function getServedQuantityPieceAttribute()
    {
        return $this->served_quantity - AttributeAccessor::getTotalSizeQuantity($this->served_quantity_sizes);
    }

    public function cartItem()
    {
        return $this->hasOne(CartItem::class);
    }

    public function truckingItems()
    {
        return $this->belongsToMany(TruckingItem::class)
            ->withPivot('quantity')->withTimestamps();
    }
}
