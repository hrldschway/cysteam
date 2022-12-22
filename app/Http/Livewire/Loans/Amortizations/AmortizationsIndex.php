<?php

namespace App\Http\Livewire\Loans\Amortizations;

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

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = Loan::find($this->loanId);

        $loanAmortizationSchedules = $loan->amortizationSchedules()->paginate(10);

        return view('livewire.loans.amortizations.amortizations-index', compact('loan', 'loanAmortizationSchedules'));
    }
}
