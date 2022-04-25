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

    public function getTotalCostAttribute()
    {
        $receiptEntries = $this->receiptEntries()->select('cost_per_unit', 'received_quantity')->get();
        $totalCost = 0;
        foreach($receiptEntries as $receiptEntry) {
            $totalCost += $receiptEntry->cost_per_unit * $receiptEntry->received_quantity;
        }
        return $totalCost;
    }
}
