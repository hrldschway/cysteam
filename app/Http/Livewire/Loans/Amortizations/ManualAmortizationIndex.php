<?php

namespace App\Http\Livewire\Loans\Amortizations;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use Livewire\Component;

class ManualAmortizationIndex extends Component
{
    public $loanId;

    public function getListeners()
    {
        return [
            'refreshLoanAmortizations'
        ];
    }

    protected function getLoan(): Loan
    {
        return Loan::find($this->loanId);
    }

    protected function getManualAmortizationSchedules()
    {
        return AmortizationSchedule::where('loan_id', $this->loanId)
            ->where('is_manual', true)
            ->orderBy('due_date')
            ->paginate();
    }

    public function refreshLoanAmortizations()
    {
        $refresh;
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = $this->getLoan();
        $manualAmortizationSchedules = $this->getManualAmortizationSchedules();
        return view('livewire.loans.amortizations.manual-amortization-index', compact('loan', 'manualAmortizationSchedules'));
    }
}
