<?php

namespace App\Traits;

use App\Models\PayableTransaction;

trait PayableTransactionTrait
{
    public function createPayableTransaction($sourceModel) 
    {
        $payableTransaction = new PayableTransaction();
        $payableTransaction->payable_id = $sourceModel->supplier->payable->partner_id;
        $payableTransaction->source_type = get_class($sourceModel);
        $payableTransaction->source_id = $sourceModel->id;
        if ($sourceModel->due_date_at) {
            $payableTransaction->due_date_at = $sourceModel->due_date_at;
        }
        $payableTransaction->amount = $sourceModel->total_amount;
        $payableTransaction->balance = $sourceModel->total_amount;
        $payableTransaction->save();
    }
}