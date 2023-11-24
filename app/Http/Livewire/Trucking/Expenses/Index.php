<?php

namespace App\Http\Livewire\Trucking\Expenses;

use App\Models\Expense;
use App\Models\Trucking;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'expensesPage';
    protected $queryString = [
        'search' => ['except']
    ];

    public $search;
    public $truckingId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteExpense'
        ];
    }

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    protected function getExpensesQuery()
    {
        $trucking = $this->getTrucking();
        $expenses = $trucking->expenses();
        if ($this->search) {
            $expenses = $expenses->where('payee', 'LIKE', '%' . $this->search . '%')
                ->whereHas('supplier', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
        }
        return $expenses;
    }

    protected function getPaginatedExpenses()
    {
        return $this->getExpensesQuery()->paginate(10, ['*'], 'expensesPage');
    }

    public function updatedSearch()
    {
        $this->resetPage('expensesPage');
    }

    public function delete(Expense $expense)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Trucking Expense',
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
        if ($expense = expense::find(Arr::get($data, 'data.expense'))) {

            foreach ($expense->expenseDistributions as $expenseDistribution) {
                $expenseDistribution->delete();
            }

            $expense->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking item has been deleted.',
            ]);
        }
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = $this->getTrucking();
        $expenses = $this->getPaginatedExpenses();

        return view('livewire.trucking.expenses.index', 
            compact('trucking', 'expenses'));
    }
}
