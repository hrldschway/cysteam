<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\WorkingStatus;
use App\Exports\Borrowers\BorrowerLoanExport;
use App\Models\Borrower;
use App\Models\Loan;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => '']
    ];

    public $search;

    public $isModal = false;

    public $borrowerId;

    public $customers;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function checkIfCanImportBorrowers()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import');
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import borrowers.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function checkIfCanImportBorrowerLoans()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import-borrower-loans');
        } elseif ($hasNoBorrower = Borrower::doesntExist()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "Upload the list of borrowers first.",
                'timerProgressBar' => true,
            ]);
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import borrower loans.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function checkIfCanImportLoanAmortizations()
    {
        if (env('BORROWER_IMPORT')) {
            $this->emit('openModal', 'borrowers.import-loan-amortizations');
        } elseif ($hasNoLoan = Loan::doesntExist()) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "Upload the list of loans first.",
                'timerProgressBar' => true,
            ]);
        } else {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => "You don't have permission to import loan amortizations.",
                'timerProgressBar' => true,
            ]);
        }
    }

    public function exportBorrowerLoans()
    {
        return new BorrowerLoanExport();
    }

    public function checkIfExistsInPivotTable($customerId)
    {
        return Borrower::where('customer_id', $customerId)->exists();
    }

    public function confirmDelete($borrowerId)
    {
        session()->flash('message', 'Borrower was deleted!');

        Borrower::find($borrowerId)->delete();
    }

    public function confirm($borrowerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['borrowerId' => $borrowerId]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $borrowers = Borrower::select('borrowers.*')->searchBorrowers($this->search)
            ->leftJoin('customers', 'customers.id', 'borrowers.customer_id')
            ->orWhere(function ($query) {
                if (!$this->search) {
                    $query->whereNull('customers.company')
                        ->orWhere('customers.personnel_name', '=', null);
                } else {
                    $query->where('customers.company', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('customers.personnel_name', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('customers.name', 'LIKE', '%' . $this->search . '%');
                }
            })->orderByRaw('LENGTH(borrower_no)')->paginate();

        return view('livewire.borrowers.index', compact('borrowers'));
    }
}
