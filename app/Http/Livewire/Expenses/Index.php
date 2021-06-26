<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use App\Enums\ExpenseCategory;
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
        'expenseCategory'
    ];

    public $search;

    public $sortBy = 'all';

    public $expenseCategory;

    public $expenseCategories;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($expenseId)
    {
        session()->flash('status', 'Expense was deleted!');

        Expense::find($expenseId)->delete();
    }

    public function confirm($expenseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['expenseId' => $expenseId]);
    }

    public function mount()
    {
        $this->expenseCategories = ExpenseCategory::getValues();
    }

    public function render()
    {
        $expenses = Expense::searchExpenses($this->search)
            ->when($this->expenseCategory, function($query) {
                $query->where('expense_category', $this->expenseCategory);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                $query->orderBy('date_expense', $this->sortBy);
            })->orderByDesc('id')->paginate();

        return view('livewire.expenses.index', compact('expenses'));
    }
}
