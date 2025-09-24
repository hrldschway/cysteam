<?php

namespace App\Models\Presenters;

use App\Helpers\AttributeAccessorHelper;

trait CartItemPresenter
{
    public function getPriceWithTaxAttribute()
    {
        return $this->getVatAwarePriceWithTax();
    }

    /**
     * Get VAT-aware price with tax based on cart's VAT type
     */
    public function getVatAwarePriceWithTax()
    {
        // Avoid circular reference by getting VAT type directly from database if needed
        $vatType = 'vat_sale'; // default
        
        if ($this->cart_id) {
            // Get VAT type directly from database to avoid loading full relationship
            $vatType = \App\Models\Cart::where('id', $this->cart_id)->value('vat_type') ?? 'vat_sale';
        }
        
        // // Ensure we have the item loaded
        // $item = $this->item ?? \App\Models\Item::find($this->item_id);
        
        // // Get the base item price safely
        // $itemBasePrice = $item && isset($item->price) ? $item->price : ($this->price ?? 0);
        
        switch ($vatType) {
            case 'zero_rated':
            case 'vat_exempt':
                // For zero rated/exempt, return the base price without tax
                return round($this->price, 2);
            case 'vat_sale':
            default:
                // For VAT sale, return the price with tax applied
                return round(applyTax($this->price), 2);
        }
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

    public function getPriceMarkupPercentageAttribute(): ?float
    {
        return $this->bookingItem()->select('id', 'booking_id', 'price_markup_percentage')
            ->pluck('price_markup_percentage')->first();
    }

    public function getPriceMarkupAmountAttribute(): ?float
    {
        return $this->bookingItem()->select('id', 'booking_id', 'price_markup_amount')
            ->pluck('price_markup_amount')->first();
    }

    public function getTaxedPriceWithMarkupAmountAttribute(): float
    {
        return $this->getVatAwarePriceWithTax() + $this->price_markup_amount;
    }
}
