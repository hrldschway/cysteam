<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait AmortizationScheduleTrait
{
    public function getAmortizationPayments($loanId) {
        $payments = DB::table('amortization_schedules')
            ->select('amortization_schedules.year as amortization_year', 'amortization_schedules.month as amortization_month')
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Principal" 
                    AND collection_transactions.type <> "cancel" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_principal', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Interest" 
                    AND collection_transactions.type <> "cancel" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_interest', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Lending Loan Vat" 
                    AND collection_transactions.type <> "cancel" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_vat', [$loanId])
            ->selectRaw('COALESCE((
                SELECT SUM(amount) FROM collection_transactions 
                WHERE collection_transactions.payment_type = "Penalty" 
                    AND collection_transactions.type <> "cancel" 
                    AND collection_transactions.deleted_at IS NULL
                    AND DATE_FORMAT(collection_transactions.due_date_at, "%m%Y") = DATE_FORMAT(amortization_schedules.due_date, "%m%Y") 
                    AND collection_transactions.loan_id = ?
            ), 0) AS total_penalty', [$loanId])
            ->where('loan_id', $loanId)
			->where('deleted_at', null)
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
}