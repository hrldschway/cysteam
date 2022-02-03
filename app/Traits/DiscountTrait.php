<?php

namespace App\Traits;

use App\Models\PurchaseDiscountSummary;
use App\Models\PurchaseOrder;

trait DiscountTrait
{
    public function calculatePurchaseDiscounts(PurchaseOrder $purchaseOrder, $from = null) {
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems;

        $totalItemDiscounted = 0;
        $totalItemAmount = 0;
        $totalAmountDiscount = 0;

        $purchaseOrder->purchaseDiscountSummaries()->delete(); // reset purchase order discount summarries

        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            if ($from) {
                $purchaseOrderItem->price = $purchaseOrderItem->supplierItem->price;
                $purchaseOrderItem->update;
            }

            $discountedPrice = $purchaseOrderItem->price;

            if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                    if ($supplierItemDiscount->is_percentage) {
                        $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));

                        foreach ($purchaseOrderItems as $purchaseOrderItem) {
                            $discount = $purchaseOrderItem->discounted_price * ($supplierItemDiscount->discount / 100);
                            $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - $discount;
                            $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                            $purchaseOrderItem->update();
                        }
                    }else{
                        $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;

                        foreach ($purchaseOrderItems as $purchaseOrderItem) {
                            $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - $supplierItemDiscount->discount;
                            $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                            $purchaseOrderItem->update();
                        }
                    }

                    // save discount
                    $purchaseDiscountSummary = new PurchaseDiscountSummary;
                    $purchaseDiscountSummary->purchase_order_id = $purchaseOrder->id;
                    $purchaseDiscountSummary->supplier_item_discount_id = $supplierItemDiscount->id;
                    $purchaseDiscountSummary->total_discount = $discountedPrice * $purchaseOrderItem->quantity;
                    $purchaseDiscountSummary->is_item_discount = 1;
                    $purchaseDiscountSummary->save();
                }

                $purchaseOrderItem->discounted_price = $discountedPrice;
                $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                $purchaseOrderItem->update();

                $itemDiscount = $discountedPrice * $purchaseOrderItem->quantity;
                $totalItemAmount += $itemDiscount;
                $totalItemDiscounted += ($purchaseOrderItem->price * $purchaseOrderItem->quantity) - $itemDiscount;
            }
        }

        $totalAmount = $totalItemAmount;

        if (isset($purchaseOrder->supplier->supplierDiscounts)) {
            foreach ($purchaseOrder->supplier->supplierDiscounts as $supplierDiscount) {
                if ($supplierDiscount->is_percentage) {
                    $totalAmount = $totalAmount - ($totalAmount * ($supplierDiscount->discount / 100));

                    foreach ($purchaseOrderItems as $purchaseOrderItem) {
                        $discount = $purchaseOrderItem->discounted_price * ($supplierDiscount->discount / 100);
                        $purchaseOrderItem->discounted_price = $purchaseOrderItem->discounted_price - $discount;
                        $purchaseOrderItem->discount = $purchaseOrderItem->price - $purchaseOrderItem->discounted_price;
                        $purchaseOrderItem->update();
                    }
                }else{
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
    }
}
