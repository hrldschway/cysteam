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
}
