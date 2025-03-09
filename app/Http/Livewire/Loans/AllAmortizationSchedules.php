<?php

namespace App\Http\Livewire\Loans;

use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class AllAmortizationSchedules extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    public $sortField = 'due_date_at';
    public $sortDirection = 'asc';
    public $filters = [
        'status' => '',
        'loan_number' => '',
        'borrower' => '',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'due_date_at'],
        'sortDirection' => ['except' => 'asc'],
        'filters'
    ];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function resetFilters()
    {
        $this->reset('filters');
    }

    public function render()
    {
        $query = CollectionTransaction::where('source_type', AmortizationSchedule::class)
            ->whereNotNull('due_date_at')
			->where('balance', '>', 0)
            ->with(['loan', 'loan.borrower', 'collection'])
            ->whereHas('loan', function($query) {
                if (!empty($this->filters['loan_number'])) {
                    $query->where('loan_number', 'like', '%' . $this->filters['loan_number'] . '%');
                }
                if (!empty($this->filters['borrower'])) {
                    $query->whereHas('borrower.customer', function($q) {
                        $q->where('name', 'like', '%' . $this->filters['borrower'] . '%')
                          ->orWhere('borrower_no', 'like', '%' . $this->filters['borrower'] . '%');
                    });
                }
            });

        if ($this->search) {
            $query->where(function($q) {
                $q->where('transaction_code', 'like', '%' . $this->search . '%')
                  ->orWhere('amount', 'like', '%' . $this->search . '%')
                  ->orWhereHas('loan', function($q) {
                      $q->where('loan_number', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('loan.borrower.customer', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('borrower_no', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->filters['status'] === 'paid') {
            $query->where('balance', 0);
        } elseif ($this->filters['status'] === 'unpaid') {
            $query->where('balance', '>', 0);
        }

        $amortizationTransactions = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.loans.all-amortization-schedules', [
            'amortizationTransactions' => $amortizationTransactions
        ]);
    }
}
