<?php

namespace App\Traits;

use App\Models\PayableTransaction;

trait PayableTransactionTrait
{
    public function createPayableTransaction($sourceModel, $payableId, $amount, $dueDateAt = null, $remarks = null) 
    {
        $payableTransaction = new PayableTransaction();
        $payableTransaction->payable_id = $payableId;
        $payableTransaction->source_type = get_class($sourceModel);
        $payableTransaction->source_id = $sourceModel->id;
        $payableTransaction->due_date_at = $dueDateAt;
        $payableTransaction->amount = $amount;
        $payableTransaction->balance = $payableTransaction->amount;
        $payableTransaction->remarks = $remarks;
        $payableTransaction->save();

        $payableTransaction->payable()->update([
            'balance' => $payableTransaction->payable->balance += $payableTransaction->amount
        ]);
    }
}