<?php

namespace App\Traits\Receivable;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait Paymentable
{
    public function revertPayment(CollectionTransaction $paymentCollectionTransaction)
    {
        try {
            DB::beginTransaction();
            if ($paymentCollectionTransaction->source_type == Payment::class) {
                $cancelCollectionTransactionPayment = $paymentCollectionTransaction->replicate([
                    'type',
                    'extra_parameter',
                    'transaction_code',
                    'payment_type',
                    'deleted_at'
                ]);
                $cancelCollectionTransactionPayment->type = CollectionTransactionType::CANCEL;
                $cancelCollectionTransactionPayment->save();

                if ($collectionTransaction = CollectionTransaction::find($paymentCollectionTransaction->reference_id)) {
                    $collectionTransaction->balance += $paymentCollectionTransaction->amount;
                    $collectionTransaction->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
