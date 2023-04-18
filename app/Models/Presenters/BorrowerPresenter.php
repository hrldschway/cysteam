<?php

namespace App\Models\Presenters;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\File;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;

trait BorrowerPresenter
{
    public function getNameAttribute(): string
    {
        $customer = Customer::select('name')
            ->where('id', $this->customer_id)->first();
        return object_get($customer, 'name', 'No Customer');
    }

    public function getCompanyAttribute(): string
    {
        $customer = Customer::select('company')
            ->where('id', $this->customer_id)->first();

        if ($customer) {
            return $customer->company ?? '';
        }
    }

    public function getAddressAttribute(): string
    {
        $customer = Customer::select('street', 'municipality_id', 'barangay_id')
            ->where('id', $this->customer_id)->first();

        if ($customer->street || $customer->barangay || $customer->municipality) {
            if ($customer->street && !$customer->barangay && !$customer->municipality) {
                $customerStreet = $customer->street ? $customer->street : '';
            } else {
                $customerStreet = $customer->street ? $customer->street . ', ' : '';
            }
            $customerBarangay = $customer->barangay ? $customer->barangay->name . ', ' : '';
            $customerMunicipality = $customer->municipality ? $customer->municipality->name : '';

            return $customerStreet . $customerBarangay . $customerMunicipality;
        }

        return '';
    }

    public function getLoanAmountAttribute()
    {
        return Loan::select('amount')->where('borrower_id', $this->id)->sum('amount');
    }

    public function getLoanFilesCountAttribute()
    {
        $loanIds = Loan::select('id')->where('borrower_id', $this->id)->pluck('id');
        return File::where('file_type', Loan::class)
            ->whereIn('file_id', $loanIds)->count();
    }

    public function getImageAttribute()
    {
        if ($file = File::where('file_id', $this->customer_id)
            ->where('file_type', Customer::class)->first()
        ) {
            return $file->url;
        }
        return null;
    }

    public function getTotalPaidAmountAttribute(): float
    {
        return CollectionTransaction::selectRaw(
            'COALESCE(SUM(collection_transactions.amount), 0) AS total_paid'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.borrower_id', $this->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereIn(
                'collection_transactions.payment_type',
                [PaymentAmountType::LENDING_LOAN_PRINCIPAL, PaymentAmountType::LENDING_LOAN_INTEREST, PaymentAmountType::LENDING_LOAN_VAT]
            )
            ->whereNull('cancelled.id')
            ->pluck('total_paid')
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
            ->where('collection_transactions.borrower_id', $this->id)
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
            ->where('collection_transactions.borrower_id', $this->id)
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
            ->where('collection_transactions.borrower_id', $this->id)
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
            'COALESCE(SUM(collection_transactions.amount), 0) AS penalty_amount'
        )
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('collection_transactions.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.borrower_id', $this->id)
            ->where('collection_transactions.source_type', LoanPenalty::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.payment_type', PaymentAmountType::PENALTY)
            ->whereNull('cancelled.id')
            ->pluck('penalty_amount')
            ->first();
    }
}
