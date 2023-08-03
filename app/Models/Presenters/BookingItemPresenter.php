<?php

namespace App\Models\Presenters;

use App\Enums\UnitOfMeasurement;
use App\Helpers\AttributeAccessorHelper;
use App\Models\PricingItem;
use App\Models\ReceiptItem;
use App\Models\Size;

trait BookingItemPresenter
{
    public function getQuantityAttribute($value)
    {
        return AttributeAccessorHelper::format_quantity($value);
    }

    public function getServedQuantityAttribute($value)
    {
        return AttributeAccessorHelper::format_quantity($value);
    }

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getUnitDiscountAttribute()
    {
        return $this->taxed_price_with_markup * ($this->discount_rate / 100);
    }

    public function getPriceWithDiscountAttribute()
    {
        return $this->taxed_price_with_markup - $this->unit_discount;
    }

    public function getTotalPriceAttribute()
    {
        return ($this->taxed_price_with_markup
            * ((100 - $this->discount_rate) / 100))
            * $this->quantity;
    }

    public function getTotalDiscountAttribute()
    {
        return round($this->taxed_price_with_markup
            * ($this->discount_rate / 100)
            * $this->served_quantity, 2);
    }

    public function getGrossAmountAttribute()
    {
        return $this->taxed_price_with_markup * $this->served_quantity;
    }

    public function getServedQuantityTotalPriceAttribute()
    {
        return round($this->taxed_price_with_markup
            * ((100 - $this->discount_rate) / 100)
            * $this->served_quantity, 2);
    }

    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessorHelper::getTotalSizeQuantity($this->sizes);
    }

    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessorHelper::getPieceQuantity($this->sizes, $this);
    }

    // public function getPricingItemAttribute()
    // {
    //     $pricing = $this->booking->customer->pricing;

    //     if ($pricing) {
    //         $pricingItem = $pricing->pricingItems()
    //             ->where('item_id', $this->item_id)->first();
    //         if (!$pricingItem) {
    //             $pricingItem = new PricingItem([
    //                 'discount' => $pricing->discount_rate ?? 0,
    //                 'is_percentage' => true,
    //             ]);
    //         }
    //     } else {
    //         $pricingItem = new PricingItem();
    //     }

    //     return $pricingItem;
    // }

    // public function getIsDiscountPercentageAttribute()
    // {
    //     return $this->pricingItem->is_percentage;
    // }

    // public function getDiscountAttribute()
    // {
    //     $discount = AttributeAccessorHelper::format_quantity($this->pricingItem->discount);

    //     if ($this->pricingItem->is_percentage) {
    //         $discount = AttributeAccessorHelper::format_quantity($this->pricingItem->discount) . '%';
    //     }

    //     return $discount;
    // }

    // public function getDiscountRateAttribute()
    // {
    //     $discountRate = 0;

    //     $pricing = object_get($this->booking->customer, 'pricing', false);

    //     if ($pricing) {
    //         $pricingItem = $pricing->pricingItems()->where('item_id', $this->item_id)->first();

    //         $discountRate = $pricing->discount_rate;

    //         if ($pricingItem) {
    //             if ($pricingItem->is_percentage) {
    //                 $discountRate = $pricingItem->discount;
    //             } else {
    //                 $discountRate = ($pricingItem->discount / $this->taxed_price_with_markup) * 100;
    //             }
    //         }
    //     }

    //     return $discountRate;
    // }

    public function getDiscountRateAmountAttribute()
    {
        return $this->taxed_price_with_markup
            * ($this->discount_rate / 100);
    }

    public function getServedQuantitySizesAttribute()
    {
        $newSizes = collect();
        $currentServedQuantity = $this->served_quantity;
        foreach ($this->sizes as $size) {
            $currentTotalSize = 0;
            $newSize = new Size();
            for ($i = 0; $i < $size->pivot->total; $i++) {
                if ($currentServedQuantity >= $size->quantity) {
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
        return $this->served_quantity - AttributeAccessorHelper::getTotalSizeQuantity($this->served_quantity_sizes);
    }

    public function getReceiptItemSizesAttribute()
    {
        $receiptItemSizes = collect();

        foreach ($this->sizes as $size) {
            $receiptItemSize = $this->receiptItems()->where('unit_of_measurement', $size->unit_of_measurement)
                ->where('size_quantity', $size->quantity)->first();

            if (!$receiptItemSize) {
                $receiptItemSize = new ReceiptItem();
                $receiptItemSize->unit_of_measurement = $size->unit_of_measurement;
                $receiptItemSize->quantity = 0;
            }

            $receiptItemSizes->push($receiptItemSize);
        }

        $receiptItemSize = $this->receiptItems()->where('unit_of_measurement', UnitOfMeasurement::PIECE)
            ->where('size_quantity', 1)->first();

        if ($receiptItemSize) {
            if (!$receiptItemSize) {
                $receiptItemSize = new ReceiptItem();
                $receiptItemSize->unit_of_measurement = UnitOfMeasurement::PIECE;
                $receiptItemSize->quantity = 0;
            }
            $receiptItemSizes->push($receiptItemSize);
        }

        return $receiptItemSizes;
    }

    public function getTaxedPriceWithMarkupAttribute(): float
    {
        return bcadd($this->price_with_tax, $this->price_markup_amount, 2);
    }
}
