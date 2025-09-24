<?php

namespace App\Traits;

use App\Models\PurchaseDiscountSummary;
use App\Models\PurchaseOrder;
use Illuminate\Support\Str;

trait DiscountTrait
{
    public function calculatePurchaseDiscounts(PurchaseOrder $purchaseOrder, $from = null)
    {
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems;

        $totalItemDiscounted = 0;
        $totalItemAmount = 0;
        $totalAmountDiscount = 0;

        $purchaseOrder->purchaseDiscountSummaries()->delete(); // reset purchase order discount summarries

        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            if ($from) {
                // Get the correct supplier item for price update
                $correctSupplierItemForPrice = $purchaseOrderItem->getCorrectSupplierItem();
                
                if ($correctSupplierItemForPrice) {
                    $purchaseOrderItem->price = $correctSupplierItemForPrice->price;
                } else {
                    $purchaseOrderItem->price = $purchaseOrderItem->supplierItem->price;
                }
                $purchaseOrderItem->update();
            }

            $discountedPrice = $purchaseOrderItem->price;

            // Get the correct supplier item for this specific purchase order's supplier
            $correctSupplierItem = $purchaseOrderItem->getCorrectSupplierItem();

            if ($correctSupplierItem && $correctSupplierItem->supplierItemDiscounts->isNotEmpty()) {
                foreach ($correctSupplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                    if ($supplierItemDiscount->is_percentage) {
                        $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                    } else {
                        $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                    }
                    $discountedPrice = Str::replace(',', '', number_format($discountedPrice, 2));

                    // save discount
                    $purchaseDiscountSummary = new PurchaseDiscountSummary;
                    $purchaseDiscountSummary->purchase_order_id = $purchaseOrder->id;
                    $purchaseDiscountSummary->supplier_item_discount_id = $supplierItemDiscount->id;
                    $purchaseDiscountSummary->total_discount = $discountedPrice * $purchaseOrderItem->quantity;
                    $purchaseDiscountSummary->is_item_discount = 1;
                    $purchaseDiscountSummary->save();
                }

                $discountedPrice = Str::replace(',', '', number_format($discountedPrice, 2));
                $purchaseOrderItem->discounted_price = $discountedPrice;
                $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                $purchaseOrderItem->update();

                $itemDiscount = $discountedPrice * $purchaseOrderItem->quantity;
                $totalItemAmount += $itemDiscount;
                $totalItemDiscounted += ($purchaseOrderItem->price * $purchaseOrderItem->quantity) - $itemDiscount;
            }
        }

        $totalAmount = $totalItemAmount;

        $totalSupplierPercentageDiscount = 0;
        $totalSupplierAmountDiscount = 0;

        if (isset($purchaseOrder->supplier->supplierDiscounts)) {
            if (!$purchaseOrder->supplier->is_trailing_discount) {
                $supplierDiscounts = $purchaseOrder->supplier->supplierDiscounts();
                $totalSupplierPercentageDiscount = $supplierDiscounts->where('is_percentage', true)->sum('discount');
                $totalSupplierAmountDiscount = $supplierDiscounts->where('is_percentage', false)->sum('discount');

                foreach ($purchaseOrderItems as $purchaseOrderItem) {
                    $discount = $purchaseOrderItem->discounted_price * ($totalSupplierPercentageDiscount / 100);
                    $purchaseOrderItem->discounted_price = ($purchaseOrderItem->discounted_price - $discount) - $totalSupplierAmountDiscount;
                    $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                    $purchaseOrderItem->update();
                }

                $totalAmount = ($totalAmount - ($totalAmount * ($totalSupplierPercentageDiscount / 100))) - $totalSupplierAmountDiscount;
            }

            foreach ($purchaseOrder->supplier->supplierDiscounts as $supplierDiscount) {
                if ($supplierDiscount->is_percentage && $purchaseOrder->supplier->is_trailing_discount) {
                    $totalAmount = $totalAmount - ($totalAmount * ($supplierDiscount->discount / 100));

                    foreach ($purchaseOrderItems as $purchaseOrderItem) {
                        $discount = $purchaseOrderItem->discounted_price * ($supplierDiscount->discount / 100);
                        $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - $discount;

                        $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                        $purchaseOrderItem->update();
                    }
                } elseif (!$supplierDiscount->is_percentage && $purchaseOrder->supplier->is_trailing_discount) {
                    $totalAmount = $totalAmount - $supplierDiscount->discount;

                    foreach ($purchaseOrderItems as $purchaseOrderItem) {
                        $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - $supplierDiscount->discount;
                        $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                        $purchaseOrderItem->update();
                    }
                }

                // save discount
                $purchaseDiscountSummary = new PurchaseDiscountSummary;
                $purchaseDiscountSummary->purchase_order_id = $purchaseOrder->id;
                $purchaseDiscountSummary->supplier_discount_id = $supplierDiscount->id;
                $purchaseDiscountSummary->total_discount = $totalAmount;
                $purchaseDiscountSummary->is_item_discount = 0;
                $purchaseDiscountSummary->save();

                $totalAmountDiscount = $totalItemAmount - $totalAmount;
            }
        }

        $purchaseOrder->total_item_discount = $totalItemDiscounted;
        $purchaseOrder->total_item_amount = $totalItemAmount;
        $purchaseOrder->total_amount_discount = $totalAmountDiscount;
        $purchaseOrder->total_amount = $totalAmount;
        $purchaseOrder->payable_amount = $purchaseOrder->total_amount;

        $purchaseOrder->update();

        $this->updateReceiptEntryCostPerUnit($purchaseOrder);
    }

    protected function updateReceiptEntryCostPerUnit(PurchaseOrder $purchaseOrder): void
    {
        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            if ($receiptEntry = $purchaseOrderItem->receiptEntry) {
                $receiptEntry->cost_per_unit = $purchaseOrderItem->discounted_price;
                $receiptEntry->save();
            }
        }
    }
}
