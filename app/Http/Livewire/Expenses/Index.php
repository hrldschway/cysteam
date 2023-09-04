<?php

namespace App\Http\Livewire\Expenses;

use App\Models\Expense;
use App\Traits\CustomWithPagination;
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
            'refresh' => '$refresh'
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
            ->orderByDesc('id')->paginate();
        
        return $query;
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
