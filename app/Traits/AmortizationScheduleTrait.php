<?php

namespace App\Traits;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait AmortizationScheduleTrait
{
    public function getAmortizationPayments($loanId)
    {
        $payments = DB::table('amortization_schedules')
            ->select('amortization_schedules.year as amortization_year', 'amortization_schedules.month as amortization_month')
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Principal" 
					AND collection_transactions.type = "payment" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_principal', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Interest" 
					AND collection_transactions.type = "payment" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_interest', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Vat" 
                    AND collection_transactions.type = "payment" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_vat', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE (collection_transactions.payment_type = "Penalty" OR collection_transactions.payment_type = "Penalty Vat")
                    AND collection_transactions.type = "payment" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_penalty', [$loanId])
            ->where('loan_id', $loanId)
			->where('deleted_at', null)
			->orderBy('amortization_schedules.due_date', 'asc')
            ->get();

        $totals = [
            'total_principal' => 0,
            'total_interest' => 0,
            'total_vat' => 0,
            'total_penalty' => 0,
            'total_payment' => 0
        ];

        foreach ($payments as $payment) {
            $totals['total_principal'] += $payment->total_principal;
            $totals['total_interest'] += $payment->total_interest;
            $totals['total_vat'] += $payment->total_vat;
            $totals['total_penalty'] += $payment->total_penalty;
            $totals['total_payment'] += ($payment->total_principal + $payment->total_interest + $payment->total_vat + $payment->total_penalty);
        }

        return [
            'payments' => $payments,
            'totals' => $totals
        ];
    }

    public function getOverduePayments(Loan $loan)
    {
        $latestAmortizationDate = AmortizationSchedule::select('due_date')
            ->where('loan_id', $loan->id)
            ->orderByDesc('due_date')
            ->pluck('due_date')
            ->first();

        if ($latestAmortizationDate) {
            $overDueStartingDate = Carbon::parse($latestAmortizationDate)
                ->addMonth()
                ->startOfMonth()
                ->format('Y-m-d');

            $overDueCollectionTransactionPayments = CollectionTransaction::selectRaw(
                'year(collection_transactions.due_date_at) AS amortization_year'
            )
                ->selectRaw(
                    "DATE_FORMAT(collection_transactions.due_date_at, '%M') AS amortization_month"
                )
                ->selectRaw(
                    'month(collection_transactions.due_date_at) AS amortization_month_value'
                )
                ->selectSub(function ($query) use ($loan) {
                    $query->from('collection_transactions as payments')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_principal')
                        ->where('payments.loan_id', $loan->id)
                        ->where('payments.source_type', Payment::class)
                        ->where('payments.type', CollectionTransactionType::PAYMENT)
                        ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                        ->whereRaw('YEAR(payments.due_date_at) = amortization_year')
                        ->whereRaw('MONTH(payments.due_date_at) = amortization_month_value');
                }, 'total_principal')
                ->selectSub(function ($query) use ($loan) {
                    $query->from('collection_transactions as payments')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_interest')
                        ->where('payments.loan_id', $loan->id)
                        ->where('payments.source_type', Payment::class)
                        ->where('payments.type', CollectionTransactionType::PAYMENT)
                        ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
                        ->whereRaw('YEAR(payments.due_date_at) = amortization_year')
                        ->whereRaw('MONTH(payments.due_date_at) = amortization_month_value');
                }, 'total_interest')
                ->selectSub(function ($query) use ($loan) {
                    $query->from('collection_transactions as payments')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_vat')
                        ->where('payments.loan_id', $loan->id)
                        ->where('payments.source_type', Payment::class)
                        ->where('payments.type', CollectionTransactionType::PAYMENT)
                        ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_VAT)
                        ->whereRaw('YEAR(payments.due_date_at) = amortization_year')
                        ->whereRaw('MONTH(payments.due_date_at) = amortization_month_value');
                }, 'total_vat')
                ->selectSub(function ($query) use ($loan) {
                    $query->from('collection_transactions as payments')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_penalty')
                        ->where('payments.loan_id', $loan->id)
                        ->where('payments.source_type', Payment::class)
                        ->where('payments.type', CollectionTransactionType::PAYMENT)
                        ->where('payments.payment_type', PaymentAmountType::PENALTY)
                        ->whereRaw('YEAR(payments.due_date_at) = amortization_year')
                        ->whereRaw('MONTH(payments.due_date_at) = amortization_month_value');
                }, 'total_penalty')
                ->selectSub(function ($query) use ($loan) {
                    $query->from('collection_transactions as payments')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0) AS total_payment')
                        ->where('payments.loan_id', $loan->id)
                        ->where('payments.source_type', Payment::class)
                        ->where('payments.type', CollectionTransactionType::PAYMENT)
                        ->whereRaw('YEAR(payments.due_date_at) = amortization_year')
                        ->whereRaw('MONTH(payments.due_date_at) = amortization_month_value');
                }, 'total_payment')
                ->where(
                    'collection_transactions.source_type',
                    Payment::class
                )
                ->where('collection_transactions.due_date_at', '>=', $overDueStartingDate)
                ->where('collection_transactions.loan_id', $loan->id)
                ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                ->groupByRaw('year(collection_transactions.due_date_at)')
                ->groupByRaw('month(collection_transactions.due_date_at)')
                ->groupByRaw('amortization_month')
                ->get();

            return $overDueCollectionTransactionPayments;
        }
    }
}
