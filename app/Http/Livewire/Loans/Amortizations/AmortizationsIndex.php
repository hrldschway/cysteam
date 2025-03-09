<?php

namespace App\Http\Livewire\Loans\Amortizations;

use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class AmortizationsIndex extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $paginatonTheme = 'bootstrap';

    public $loanId;
    public $collectionTransactionExists = [];

    protected function getAmortizationSchedules()
    {
        return AmortizationSchedule::select('amortization_schedules.*', 
                DB::raw('SUM(CASE WHEN collection_transactions.balance > 0 THEN 1 ELSE 0 END) as has_unpaid_transaction'))
            ->where('amortization_schedules.loan_id', $this->loanId)
            ->where('amortization_schedules.is_manual', false)
            ->leftJoin('collection_transactions', function($join) {
                $join->on('amortization_schedules.id', '=', 'collection_transactions.amortization_schedule_id')
                    ->where('collection_transactions.loan_id', '=', $this->loanId);
            })
            ->groupBy('amortization_schedules.id', 'amortization_schedules.loan_id', 'amortization_schedules.is_manual',
                     'amortization_schedules.due_date', 'amortization_schedules.principal_amount', 
                     'amortization_schedules.interest', 'amortization_schedules.vat',
                     'amortization_schedules.total_payment', 'amortization_schedules.running_balance',
                     'amortization_schedules.created_at', 'amortization_schedules.updated_at')
            ->orderByDesc('amortization_schedules.running_balance')
            ->paginate(10);
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = Loan::find($this->loanId);

        $loanAmortizationSchedules = $this->getAmortizationSchedules();
        
        // Set collection transaction status from join results
        foreach ($loanAmortizationSchedules as $schedule) {
            $this->collectionTransactionExists[$schedule->id] = (bool)$schedule->has_unpaid_transaction;
        }

        return view('livewire.loans.amortizations.amortizations-index', compact('loan', 'loanAmortizationSchedules'));
    }
}
