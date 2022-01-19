<?php

namespace App\Models;

use App\Enums\UnitOfMeasurement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class BookingItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'booking_id',
        'item_id',
        'price',
        'quantity'
    ];

    protected $appends = [
        'discount',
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
        'receipt_item_sizes',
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
        return round($this->price_with_tax 
            * ($this->discount_rate / 100)
            * $this->served_quantity, 2);
    }

    public function getGrossAmountAttribute()
    {
        return $this->price_with_tax * $this->served_quantity;
    }

    public function getServedQuantityTotalPriceAttribute()
    {
        return round($this->price_with_tax 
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

    public function getPricingItemAttribute()
    {
        $pricing = $this->booking->customer->pricing;
            
        if($pricing) {
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $this->item_id)->first();
            if(!$pricingItem) {
                $pricingItem = new PricingItem([
                    'discount' => $pricing->discount_rate ?? 0,
                    'is_percentage' => true,
                ]);
            }
        } else {
            $pricingItem = new PricingItem();
        }

        return $pricingItem;
    }

    public function getIsDiscountPercentageAttribute()
    {
        return $this->pricingItem->is_percentage;
    }

    public function getDiscountAttribute()
    {
        $discount = AttributeAccessor::format_quantity($this->pricingItem->discount);

        if($this->pricingItem->is_percentage) {
            $discount = AttributeAccessor::format_quantity($this->pricingItem->discount) . '%';
        }

        return $discount;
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
                    $discountRate = ($pricingItem->discount / $this->price_with_tax) * 100;
                }
            }
        }

        return $discountRate;
    }
    
    public function getDiscountRateAmountAttribute()
    {
        return $this->price_with_tax 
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

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class)
            ->whereHas('receipt', function($query) {
                $query->where('is_first_receipt', true);
            });
    }

    public function getReceiptItemSizesAttribute()
    {
        $receiptItemSizes = collect();

        foreach($this->sizes as $size) {
            $receiptItemSize = $this->receiptItems()->where('unit_of_measurement', $size->unit_of_measurement)
                ->where('size_quantity', $size->quantity)->first();

            if(!$receiptItemSize) {
                $receiptItemSize = new ReceiptItem();
                $receiptItemSize->unit_of_measurement = $size->unit_of_measurement;
                $receiptItemSize->quantity = 0;
            }

            $receiptItemSizes->push($receiptItemSize);
        }

        $receiptItemSize = $this->receiptItems()->where('unit_of_measurement', UnitOfMeasurement::PIECE)
            ->where('size_quantity', 1)->first();

        if($receiptItemSize) {
            if(!$receiptItemSize) {
                $receiptItemSize = new ReceiptItem();
                $receiptItemSize->unit_of_measurement = UnitOfMeasurement::PIECE;
                $receiptItemSize->quantity = 0;
            }
            $receiptItemSizes->push($receiptItemSize);
        }

        return $receiptItemSizes;
    }
}
