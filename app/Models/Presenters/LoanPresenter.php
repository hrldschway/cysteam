<?php

namespace App\Models\Presenters;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\LoanDeduction;
use App\Models\LoanPenalty;
use App\Models\Payment;

trait LoanPresenter
{
    public function getTotalPaidAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS payment_amount'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.loan_id', $this->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereIn(
                'collection_transactions.payment_type',
                [PaymentAmountType::LENDING_LOAN_PRINCIPAL, PaymentAmountType::LENDING_LOAN_INTEREST, PaymentAmountType::LENDING_LOAN_VAT]
            )
            ->whereNull('cancelled.id')
            ->pluck('payment_amount')
            ->first();
    }

    public function getPaidPrincipalAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS principal_amount'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.loan_id', $this->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
            ->whereNull('cancelled.id')
            ->pluck('principal_amount')
            ->first();
    }

    public function getPaidInterestAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS interest_amount'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.loan_id', $this->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
            ->whereNull('cancelled.id')
            ->pluck('interest_amount')
            ->first();
    }

    public function getPaidVatAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS vat_amount'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.loan_id', $this->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_VAT)
            ->whereNull('cancelled.id')
            ->pluck('vat_amount')
            ->first();
    }

    public function getPaidPenaltyAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS paid_penalty'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.loan_id', $this->id)
            ->where('collection_transactions.source_type', LoanPenalty::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.payment_type', PaymentAmountType::PENALTY)
            ->whereNull('cancelled.id')
            ->pluck('paid_penalty')
            ->first();
    }

    public function getRunningBalanceAttribute(): float
    {
        return $this->principal_balance_amount
            ? max($this->total_amount - $this->total_paid_amount, 0) : 0;
    }

    public function getPrincipalBalanceAmountAttribute(): float
    {
        return max($this->amount - $this->paid_principal_amount, 0);
    }

    public function getInterestBalanceAmountAttribute(): float
    {
        return $this->principal_balance_amount
            ? max($this->total_interest - $this->paid_interest_amount, 0) : 0;
    }

    public function getVatBalanceAmountAttribute(): float
    {
        return $this->principal_balance_amount
            ? max($this->total_vat - $this->paid_vat_amount, 0) : 0;
    }

    public function getCustomerAttribute(): string
    {
        if ($customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->borrower->customer_id)->first()
        ) {
            return $customer->company . ' (' .
                (env('DISTRIBUTOR_POS') == 1 ? $customer->extension_name : $customer->personnel_name) . ')';
        }
        return 'No Customer';
    }

    public function getTotalDeductionAmountAttribute(): float
    {
        return LoanDeduction::select('amount')->where('loan_id', $this->id)->sum('amount');
    }
}
