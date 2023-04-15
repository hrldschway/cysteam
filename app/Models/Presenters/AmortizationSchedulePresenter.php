<?php

namespace App\Models\Presenters;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\LoanPenalty;
use App\Models\Payment;

trait AmortizationSchedulePresenter
{
    public function getTotalPaidAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS total_paid'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->whereIn('cancelled.source_type', [Payment::class, LoanPenalty::class])
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->whereIn(
                'collection_transactions.payment_type',
                [
                    PaymentAmountType::LENDING_LOAN_PRINCIPAL, PaymentAmountType::LENDING_LOAN_INTEREST,
                    PaymentAmountType::LENDING_LOAN_VAT, PaymentAmountType::PENALTY
                ]
            )
            ->where(
                'collection_transactions.amortization_schedule_id',
                CollectionTransaction::select('amortization_schedule_id')
                    ->where('source_id', $this->id)
                    ->where('source_type', AmortizationSchedule::class)
                    ->pluck('amortization_schedule_id')
                    ->first()
            )
            ->whereNull('cancelled.id')
            ->pluck('total_paid')
            ->first();
    }

    public function getPaidPrincipalAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) AS paid_principal')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
            ->where(
                'collection_transactions.reference_id',
                CollectionTransaction::select('id')
                    ->where('source_id', $this->id)
                    ->where('source_type', AmortizationSchedule::class)
                    ->pluck('id')
                    ->first()
            )
            ->pluck('paid_principal')
            ->first();
    }

    public function getPaidInterestAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) AS paid_interest')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
            ->where(
                'collection_transactions.reference_id',
                CollectionTransaction::select('id')
                    ->where('source_id', $this->id)
                    ->where('source_type', AmortizationSchedule::class)
                    ->pluck('id')
                    ->first()
            )
            ->pluck('paid_interest')
            ->first();
    }

    public function getPaidVatAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) AS paid_vat')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_VAT)
            ->where(
                'collection_transactions.reference_id',
                CollectionTransaction::select('id')
                    ->where('source_id', $this->id)
                    ->where('source_type', AmortizationSchedule::class)
                    ->pluck('id')
                    ->first()
            )
            ->pluck('paid_vat')
            ->first();
    }

    public function getPaidPenaltyAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) AS paid_penalty')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', LoanPenalty::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.payment_type', PaymentAmountType::PENALTY)
            ->where(
                'collection_transactions.amortization_schedule_id',
                CollectionTransaction::select('amortization_schedule_id')
                    ->where('source_id', $this->id)
                    ->where('source_type', AmortizationSchedule::class)
                    ->pluck('amortization_schedule_id')
                    ->first()
            )
            ->pluck('paid_penalty')
            ->first();
    }
}
