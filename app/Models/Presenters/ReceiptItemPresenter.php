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
        return round(applyTax($this->price), 2);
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
