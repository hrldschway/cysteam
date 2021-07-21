<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseDistribution extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $expenseId;
    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($expenseId)
    {
        $this->expenseId = $expenseId;
    }

    public function render()
    {
        $expense = Expense::find($this->expenseId);

        $expenseDistributions = $expense->expenseDistributions()->searchExpenseDistributions($this->search)->paginate();

        return view('livewire.expenses.expense-distribution', compact('expense', 'expenseDistributions'));
    }
}
