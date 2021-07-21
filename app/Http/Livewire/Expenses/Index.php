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

    public $startDate;

    public $endDate;

    public $filter;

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
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $expenses = Expense::searchExpenses($this->search)
        ->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
            $query->orderBy('created_at', $this->sortBy);
        })->orderByDesc('id')->paginate();


        return view('livewire.expenses.index', compact('expenses'));
    }
}
