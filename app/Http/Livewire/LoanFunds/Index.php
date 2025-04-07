<?php

namespace App\Http\Livewire\LoanFunds;

use App\Models\LoanFund;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected $listeners = [
        'refresh' => '$refresh',
        'deleteLoanFund'
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(LoanFund $loanFund)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Loan Fund',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoanFund',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['loanFund' => $loanFund->id]
        ]);
    }

    public function deleteLoanFund($data)
    {
        if ($loanFund = LoanFund::find(Arr::get($data, 'data.loanFund'))) {
            $loanFund->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The loan fund was successfully deleted.',
            ]);
        }
    }

    public function render()
    {
        $loanFunds = LoanFund::searchLoanFunds($this->search)
            ->orderByDesc('id')
            ->paginate();

        return view('livewire.loan-funds.index', 
            compact(
                'loanFunds'
            )
        );
    }
}
