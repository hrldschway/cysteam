<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'all'],
    ];

    public $search;

    public $sortBy = 'all';

    public $startDateRange;

    public $endDateRange;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirm($expenseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['expenseId' => $expenseId]);
    }

    public function render()
    {
        $expenses = Expense::searchExpenses($this->search)
            ->when($this->startDateRange && $this->endDateRange, function($query) {
                $query->whereDate('expense_at', '>=', $this->startDateRange)
                    ->whereDate('expense_at', '<=', $this->endDateRange);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                $query->orderBy('expense_at', $this->sortBy);
            })->orderByDesc('id')->paginate();

        return view('livewire.expenses.index', compact('expenses'));
    }
}
