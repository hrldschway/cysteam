<?php

namespace App\Models\Presenters;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Enums\ItemType;
use Illuminate\Support\Carbon;

trait ItemPresenter
{

    public function getNameWithBrandAttribute()
    {
        // Todo: make this per account setting
        $brand = '';
        if ($this->brand && isset($this->brand) && isset($this->brand->name)) {
            $brand = ' (' . $this->brand->name . ')';
        }

        return $this->name . $brand;
    }

    public function getVatablePriceAttribute()
    {
        $price = round(applyTax($this->price), 2);

        if ($this->item_type == ItemType::SERVICES && $this->itemVariants->isNotEmpty()) {
            $itemVariants = $this->itemVariants;
            $itemVariantPrice = 0;

            foreach ($itemVariants as $itemVariant) {
                $itemVariantPrice += $itemVariant->price;
            }

            $price = AttributeAccessor::divnum($itemVariantPrice, $itemVariants->count());
        }

        return $price;
    }

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getPurchasePriceAttribute()
    {
        return AttributeAccessor::divnum($this->inventory_value, $this->in_stock);
    }

    public function getInStockAttribute()
    {
        return $this->inventories()->select('SUM(quantity) as quantity')->sum('quantity');
    }

    public function getInventoryValueAttribute()
    {
        return $this->inventories()->selectRaw('SUM(quantity * purchase_price) as total')
            ->pluck('total')->first();
    }

    public function getRetailValueAttribute()
    {
        return $this->in_stock * $this->price_with_tax;
    }

    public function getPotentialProfitAttribute()
    {
        return $this->retail_value - $this->inventory_value;
    }

    public function getMarginAttribute()
    {
        return AttributeAccessor::divnum($this->potential_profit, $this->retail_value) * 100;
    }

    public function getItemPriceAttribute($value)
    {
        return $value;
    }

    public function getIsPrescribedAttribute($value)
    {
        return $value;
    }

    public function getQuantityAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('quantity');
                break;
            case "range":
                $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('quantity');
                break;
            default:
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('quantity');
                break;
        }

        $whole = (int) $total;
        $fraction = $total - $whole;
        if ($fraction == '.0') {
            return $whole;
        }

        return $total;
    }

    public function getCostOfSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
            case "range":
                $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
        }


        return $total;
    }

    public function getGrossProfitAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
            case "range":
                $total = $this->cartItems()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                $total = $this->cartItems()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }
}
