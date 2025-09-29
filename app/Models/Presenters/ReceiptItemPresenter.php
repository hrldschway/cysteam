<?php

namespace App\Models\Presenters;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;

trait ReceiptItemPresenter
{
    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getItemWithBrandAttribute()
    {
        return object_get($this->item, 'name_with_brand', null);
    }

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
        $cartId = $this->bookingItem->cartItem->cart_id ?? null;

        if ($cartId) {
            // Get VAT type directly from database to avoid loading full relationship
            $vatType = \App\Models\Cart::where('id', $cartId)->value('vat_type') ?? 'vat_sale';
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

    public function getTotalQuantityAttribute()
    {
        return $this->size_quantity * $this->quantity;
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        if ($this->is_item_discount_percentage) {
            return $this->taxed_price_with_markup * ((100 - $this->item_discount) / 100);
        } else {
            return $this->taxed_price_with_markup - $this->item_discount;
        }
    }

    public function getDiscountDisplayAttribute()
    {
        $discount = AttributeAccessor::format_quantity($this->item_discount);

        if ($this->is_item_discount_percentage) {
            $discount = AttributeAccessor::format_quantity($this->item_discount) . '%';
        }

        return $discount;
    }

    public function getGrossAmountAttribute()
    {
        return $this->price_with_tax * $this->total_quantity;
    }

    public function getDiscountAmountAttribute()
    {
        return $this->gross_amount - ($this->unit_price_with_discount * $this->total_quantity);
    }

    public function getNetSalesAttribute()
    {
        return $this->unit_price_with_discount * $this->total_quantity;
    }

    public function getVatAmountAttribute()
    {
        return getVatAmount($this->gross_amount - $this->discount_amount);
    }

    public function getVatableSalesAttribute()
    {
        return ($this->gross_amount - $this->discount_amount)
            - $this->vat_amount;
    }

    public function getTotalSalesAttribute()
    {
        return $this->unit_price_with_discount * $this->total_quantity;
    }

    public function getTaxedPriceWithMarkupAttribute()
    {
        if ($bookingItem = $this->bookingItem) {
            return $this->price_with_tax + $bookingItem->price_markup_amount;
        }
        return $this->price_with_tax;
    }
}
