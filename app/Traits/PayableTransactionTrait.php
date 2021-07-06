<?php

namespace App\Traits;

use App\Models\PayableTransaction;

trait PayableTransactionTrait
{
    public function createPayableTransaction($payable_id, $sourceModel, $amount, $dueDateAt = null) 
    {
        $payableTransaction = new PayableTransaction();
        $payableTransaction->payable_id = $payable_id;
        $payableTransaction->source_type = get_class($sourceModel);
        $payableTransaction->source_id = $sourceModel->id;
        $payableTransaction->due_date_at = $dueDateAt;
        $payableTransaction->amount = $amount;
        $payableTransaction->balance = $payableTransaction->amount;
        $payableTransaction->save();
    }
}