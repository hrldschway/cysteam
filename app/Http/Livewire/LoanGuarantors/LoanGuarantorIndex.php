<?php

namespace App\Http\Livewire\LoanGuarantors;

use App\Models\Loan;
use App\Models\LoanGuarantor;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanGuarantorIndex extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $pageName = 'guarantorPage';

    public $loanId;

    public $search;

    protected function getListeners()
    {
        return [
            'deleteLoanGuarantor',
            'refreshGuarantorList'
        ];
    }

    protected function getLoan()
    {
        return Loan::find($this->loanId);
    }

    protected function getLoanGuarantors()
    {
        $loanGuarantors = LoanGuarantor::select('id', 'name', 'email', 'contact_no')
            ->selectRaw("CONCAT(street, ', ', city, ', ', province) AS address")
            ->where('loan_id', $this->loanId);
        if ($this->search) {
            $loanGuarantors = $loanGuarantors->where('name', 'LIKE', '%' . $this->search . '%');
        }
        $loanGuarantors = $loanGuarantors->orderBy('name');
        return $loanGuarantors->paginate(10);
    }

    public function refreshGuarantorList()
    {
        $refresh;
    }

    public function confirmDeleteLoanGuarantor(LoanGuarantor $loanGuarantor)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Remove Guarantor?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoanGuarantor',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['loanGuarantor' => $loanGuarantor->id]
        ]);
    }

    public function deleteLoanGuarantor($data)
    {
        $loanGuarantor = LoanGuarantor::find(Arr::get($data, 'data.loanGuarantor'));
        if ($loanGuarantor) {
            $loanGuarantor->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Guarantor has been removed.',
            ]);
        }
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loanGuarantors = $this->getLoanGuarantors();
        return view('livewire.loan-guarantors.loan-guarantor-index', compact('loanGuarantors'));
    }
}
