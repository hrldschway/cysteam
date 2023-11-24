<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'desc'],
        'selectedFilter' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    public $search;
    public $sortBy = 'desc';
    public $selectedFilter = 'All';
    public $startDateRange;
    public $endDateRange;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteExpense'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function fetchData()
    {
        $query =  Expense::searchExpenses($this->search)
            ->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('expense_at', '>=', $this->startDateRange)
                    ->whereDate('expense_at', '<=', $this->endDateRange);
            })->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function ($query) {
                $query->orderBy('expense_at', $this->sortBy);
            })->when($this->selectedFilter == 'submitted', function ($query) {
                $query->where('is_submitted', 1);
            })->when($this->selectedFilter == 'notSubmitted', function ($query) {
                $query->where('is_submitted', 0);
            })
            ->orderBy('expense_at', $this->sortBy)->paginate();
        
        return $query;
    }

    public function delete(Expense $expense)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Expense',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteExpense',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['expense' => $expense->id]
        ]);
    }

    public function deleteExpense($data)
    {
        if ($expense = Expense::find(Arr::get($data, 'data.expense'))) {

            foreach ($expense->expenseDistributions as $expenseDistribution) {
                $expenseDistribution->delete();
            }

            $expense->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The expense has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $expenses = $this->fetchData();
        $submitted = Expense::where('is_submitted', true)->count();
        $notSubmitted = Expense::where('is_submitted', false)->count();

        return view('livewire.expenses.index', 
            compact(
                'expenses', 
                'submitted', 
                'notSubmitted'
            ));
    }
}
