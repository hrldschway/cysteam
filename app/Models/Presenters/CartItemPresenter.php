<?php

namespace App\Models\Presenters;

use App\Helpers\AttributeAccessorHelper;

trait CartItemPresenter
{


    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getGrossAmountAttribute()
    {
        return $this->taxed_price_with_markup_amount * $this->quantity;
    }

    public function getDiscountRateAttribute()
    {
        if ($this->is_item_discount_percentage) {
            $discountRate = $this->item_discount;
        } else {
            $discountRate = (AttributeAccessorHelper::divnum($this->item_discount, $this->taxed_price_with_markup_amount)) * 100;
        }

        return $discountRate;
    }

    public function getUnitDiscountAttribute()
    {
        $unitDiscount = 0;

        if ($this->discount && $this->quantity) {
            $unitDiscount = AttributeAccessorHelper::divnum($this->discount, $this->quantity);
        }

        return round($unitDiscount, 3);
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        return $this->taxed_price_with_markup_amount - $this->unit_discount;
    }

    public function getUnitGrossProfitAttribute()
    {
        return AttributeAccessorHelper::divnum($this->gross_profit, $this->quantity);
    }

    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessorHelper::getTotalSizeQuantity($this->sizes);
    }

    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessorHelper::getPieceQuantity($this->sizes, $this);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessorHelper::format_quantity($value);
    }

    public function getDiscountDisplayAttribute()
    {
        $discount = AttributeAccessorHelper::format_quantity($this->item_discount);

        if ($this->is_item_discount_percentage) {
            $discount = AttributeAccessorHelper::format_quantity($this->item_discount) . '%';
        }

        return $discount;
    }

    public function getPriceMarkupPercentageAttribute(): float
    {
        return $this->bookingItem()->select('id', 'booking_id', 'price_markup_percentage')
            ->pluck('price_markup_percentage')->first();
    }

    public function getPriceMarkupAmountAttribute(): float
    {
        return $this->bookingItem()->select('id', 'booking_id', 'price_markup_amount')
            ->pluck('price_markup_amount')->first();
    }

    public function getTaxedPriceWithMarkupAmountAttribute(): float
    {
        return $this->price_with_tax + $this->price_markup_amount;
    }
}
