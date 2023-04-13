<?php

namespace App\Http\Livewire\Loans;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LoanStatistics extends Component
{
    public $loan;

    public function mount($loanId)
    {
        $this->loan = Loan::find($loanId);
    }

    public function render()
    {
        $nextDueDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->where('balance', '!=', 0)->where('due_date_at', '>=', Date('Y-m-d'))
            ->take(1)->first()->due_date_at ?? null;

        $maturityDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->max('due_date_at') ?? null;

        $loanPaymentAmount = $this->loan->total_paid_amount;

        $runningBalance = $this->loan->running_balance;

        $loanPenalty = LoanPenalty::where('loan_id', $this->loan->id)->sum('amount');

        $principalAmountBalance = $this->loan->principal_balance_amount;

        $vatTotalPaid = $this->loan->paid_vat_amount;

        $vatAmount = $this->loan->total_vat;

        $vatAmountBalance = $this->loan->vat_balance_amount;

        $interestAmount = Loan::where('id', $this->loan->id)->sum('total_interest');

        $interestAmountBalance = $this->loan->interest_balance_amount;

        $collectionTransactions = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('source_type', AmortizationSchedule::class)
            ->whereHas('payments')->get();

        $amortizationSchedules = AmortizationSchedule::select(
            'amortization_schedules.year as year',
            'amortization_schedules.month as month',
            'amortization_schedules.due_date',
            DB::raw('SUM(CASE WHEN ct.type = "payment" AND ct.payment_type = "Lending Loan Principal" THEN ct.amount ELSE 0 END) as principal'),
            DB::raw('SUM(CASE WHEN ct.type = "payment" AND ct.payment_type = "Lending Loan Interest" THEN ct.amount ELSE 0 END) as interest'),
            DB::raw('SUM(CASE WHEN ct.type = "payment" AND ct.payment_type = "Lending Loan Vat" THEN ct.amount ELSE 0 END) as vat'),
            DB::raw('SUM(CASE WHEN ct.type = "payment" THEN ct.amount ELSE 0 END) as totalPayment')
        )
            ->leftJoin('collection_transactions as ct', 'ct.amortization_schedule_id', '=', 'amortization_schedules.id')
            ->where('amortization_schedules.loan_id',  $this->loan->id)
            ->whereNull('amortization_schedules.deleted_at')
            ->groupBy(['amortization_schedules.year', 'amortization_schedules.month', 'amortization_schedules.due_date'])
            ->orderBy('amortization_schedules.due_date')
            ->get();

        return view('livewire.loans.loan-statistics',
            compact(
                'principalAmountBalance',
                'interestAmountBalance',
                'vatAmountBalance',
                'nextDueDate',
                'maturityDate',
                'runningBalance',
                'loanPenalty',
                'collectionTransactions',
                'amortizationSchedules'
            )
        );
    }
}
