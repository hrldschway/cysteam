<?php

namespace App\Http\Livewire\Loans\Amortizations;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class AmortizationsIndex extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $paginatonTheme = 'bootstrap';

    public $loanId;

    protected function getAmortizationSchedules()
    {
        return AmortizationSchedule::where('loan_id', $this->loanId)
            ->where('is_manual', false)
            ->orderByDesc('running_balance')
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

        return view('livewire.loans.amortizations.amortizations-index', compact('loan', 'loanAmortizationSchedules'));
    }
}
