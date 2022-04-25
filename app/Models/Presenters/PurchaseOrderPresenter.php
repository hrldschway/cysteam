<?php

namespace App\Models\Presenters;

trait PurchaseOrderPresenter
{
    public function getHasDisbursementAttribute()
    {
        if (
            $this->payableTransaction()->exists()
            && $this->payableTransaction->disbursements()->exists()
        ) {
            return true;
        }
        return false;
    }

    public function getTotalOrderedAmountAttribute()
    {
        $totalOrderedAmount = 0;

        foreach ($this->purchaseOrderItems as $purchaseOrderItem) {
            foreach ($purchaseOrderItem->sizes as $size) {
                $totalOrderedAmount += ($purchaseOrderItem->discounted_unit_price * $size->total_quantity);
            }

            if ($purchaseOrderItem->piece_quantity) {
                $totalOrderedAmount += $purchaseOrderItem->discounted_unit_price * $purchaseOrderItem->piece_quantity;
            }
        }

        return $totalOrderedAmount;
    }

    public function getTotalCostAttribute()
    {
        $totalCostAmount = 0;

        foreach ($this->purchaseOrderItems as $purchaseOrderItem) {
            foreach ($purchaseOrderItem->receiptEntry->sizes as $size) {
                $totalCostAmount += ($purchaseOrderItem->discounted_unit_price * $size->total_quantity);
            }

            if ($purchaseOrderItem->receiptEntry->piece_quantity) {
                $totalCostAmount += $purchaseOrderItem->discounted_unit_price * $purchaseOrderItem->piece_quantity;
            }
        }

        return $totalCostAmount;
    }
}
