<?php

namespace App\Traits\Receivable;

use App\Enums\CollectionTransactionType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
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

                if ($collection = Collection::find($paymentCollectionTransaction->collection_id)) {
                    $lastPayment = CollectionTransaction::select(
                        'collection_transactions.amount',
                        'payments.date'
                    )
                        ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                            $leftJoin->on('cancelled.id', 'collection_transactions.source_id')
                                ->where('cancelled.type', CollectionTransactionType::CANCEL);
                        })
                        ->join('payments', 'payments.id', 'collection_transactions.source_id')
                        ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                        ->where('collection_transactions.collection_id', $collection->id)
                        ->orderByDesc('payments.date')
                        ->first();

                    $collection->balance += $paymentCollectionTransaction->amount;
                    $collection->last_payment = object_get($lastPayment, 'amount');
                    $collection->last_payment_at = object_get($lastPayment, 'date');
                    $collection->save();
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
