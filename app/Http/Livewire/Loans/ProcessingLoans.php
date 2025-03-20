<?php

namespace App\Http\Livewire\Loans;

use App\Enums\LoanState;
use App\Models\Loan;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ProcessingLoans extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $start;
    public $end;

    public function mount($start, $end)
    {
        $this->start = Carbon::parse($start)->format('Y-m-d');
        $this->end = Carbon::parse($end)->format('Y-m-d');
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getProcessingLoans()
    {
        return Loan::whereHas('borrower', function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })
        ->where('state', LoanState::PROCESSING)
        ->whereBetween('created_at', [$this->start . ' 00:00:00', $this->end . ' 23:59:59'])
        ->orderByDesc('id')
        ->paginate();
    }

    public function render()
    {
        $loans = $this->getProcessingLoans();

        return view('livewire.loans.processing-loans', compact('loans'));
    }
}
