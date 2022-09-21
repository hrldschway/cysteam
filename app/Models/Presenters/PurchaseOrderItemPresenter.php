<?php

namespace App\Models\Presenters;

use App\Models\SupplierItemDiscount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait PurchaseOrderItemPresenter
{
    public function getReceiptEntryInventoryTotalQuantityAttribute(): float
    {
        return $this->receiptEntryInventories()->selectRaw('sum(quantity) as total_quantity')
            ->where('is_free', false)->pluck('total_quantity')->first() ?? 0;
    }

    public function getReceiptEntryInventoryQuantityWithoutBatchAttribute(): float
    {
        return $this->receiptEntryInventories()->selectRaw('sum(quantity) as total_quantity')
            ->where('is_free', false)->whereNull('batch')->pluck('total_quantity')->first() ?? 0;
    }

    public function getReceiptEntryInventoryQuantityWithoutBatchAndInventoryAttribute(): float
    {
        return $this->receiptEntryInventories()->selectRaw('sum(quantity) as total_quantity')
            ->where('is_free', false)->whereNull('batch')->where('has_inventory', false)
            ->pluck('total_quantity')->first() ?? 0;
    }

    public function getInventoryTotalAmountAttribute()
    {
        return $this->receiptEntryInventories()->selectRaw('sum(purchase_price * original_quantity) 
            as total_purchase_amount')->pluck('total_purchase_amount')->first();
    }

    public function getHasReceiptEntryInventoryWithoutBatchAttribute()
    {
        return $this->receiptEntryInventories()->whereNull('batch')
            ->where('is_free', false)->where('has_inventory', false)->exists();
    }

    public function getDiscountedUnitPriceAttribute(): float
    {
        $discountedPrice = $this->price;
        foreach ($supplierItemDiscounts = SupplierItemDiscount::select('discount', 'is_percentage')
            ->where('supplier_item_id', $this->supplier_item_id)->get() as $supplierItemDiscount) {
            if ($supplierItemDiscount->is_percentage) {
                $discountedPrice -= $discountedPrice * ($supplierItemDiscount->discount / 100);
            } else {
                $discountedPrice -= $supplierItemDiscount->discount;
            }
        }
        return $discountedPrice;
    }

    public function getFinalUnitPriceAttribute(): float
    {
        $discountedPrice = $this->discounted_unit_price;
        return Str::replace(',', '', number_format($discountedPrice, 2));
    }

    public function getReceivedQuantityWithReceiveDateAttribute()
    {
        return DB::table('receipt_entry_inventories')->selectRaw("CONCAT(TRIM(SUM(`quantity`))+0, IF(`received_at`, 
            CONCAT(' PC (', DATE_FORMAT(`received_at`, '%M %d, %Y'), ')'), ' PC')) AS quantity_with_received_date")
            ->where('purchase_order_item_id', $this->id)->where('has_inventory', true)
            ->groupBy('received_at')->pluck('quantity_with_received_date');
    }
}
