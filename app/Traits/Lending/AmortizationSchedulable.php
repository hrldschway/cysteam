<?php

namespace App\Traits\Lending;

use App\Enums\CollectionTransactionType;
use App\Enums\UserRole;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\CancelTransaction;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\User;
use App\Traits\CollectionTrait;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\Amortization;

trait AmortizationSchedulable
{
    use CollectionTrait;

    public function purgeAmortizationSchedule(AmortizationSchedule $amortizationSchedule)
    {
        $userId = auth()->user() ? auth()->user()->id : DB::table('model_has_roles')
            ->select('model_has_roles.model_id')
            ->join('roles', function ($join) {
                $join->on('roles.id', 'model_has_roles.role_id')
                    ->where('roles.name', UserRole::SUPER_ADMIN);
            })
            ->where('model_has_roles.model_type', User::class)
            ->pluck('model_id')
            ->first();

        if ($amortizationCollectionTransaction = CollectionTransaction::where('source_type', AmortizationSchedule::class)
            ->where('source_id', $amortizationSchedule->id)
            ->first()
        ) {
            $customer = Customer::where(
                'id',
                Borrower::select('customer_id')
                    ->where('id', $amortizationCollectionTransaction->borrower_id)
                    ->pluck('customer_id')
                    ->first()
            )->first();

            $cancelTransaction = new CancelTransaction();
            $cancelTransaction->user_id = $userId;
            $cancelTransaction->source_id = $amortizationCollectionTransaction->id;
            $cancelTransaction->source_type = CollectionTransaction::class;
            $cancelTransaction->save();

            if ($collection = $amortizationCollectionTransaction->collection) {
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

                $collection->last_payment = object_get($lastPayment, 'amount', 0);
                $collection->last_payment_at = object_get($lastPayment, 'date');
                $collection->save();

                $remarks = 'Cancelled Amortization Schedule: ' . $amortizationCollectionTransaction->remarks;

                $this->collectionTransaction($cancelTransaction, $customer, CollectionTransactionType::CANCEL(), $amortizationCollectionTransaction->amount, null, $remarks);
            }
        }
    }
}
