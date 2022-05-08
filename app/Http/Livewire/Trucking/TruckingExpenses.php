<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Expense;
use App\Models\Trucking;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class TruckingExpenses extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $pageName = 'expensesPage';

    public $truckingId, $searchExpenses;

    protected function getListeners()
    {
        return [
            'deleteExpense',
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
        if ($this->searchExpenses) {
            $expenses = $expenses->where('payee', 'LIKE', '%' . $this->searchExpenses . '%')
                ->whereHas('supplier', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->searchExpenses . '%');
                });
        }
        return $expenses;
    }

    protected function getPaginatedExpenses()
    {
        return $this->getExpensesQuery()->paginate(10, ['*'], 'expensesPage');
    }

    public function updatedSearchExpenses()
    {
        $this->resetPage('expensesPage');
    }

    public function confirmDeleteExpense(Expense $expense)
    {
        $this->alert('warning', 'Delete Expense', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to delete the expense?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteExpense',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes',
            'data' => ['expense' => $expense->id]
        ]);
    }

    public function deleteExpense($data)
    {
        $expense = Expense::find($data['data']['expense']);
        if ($expense) {
            $expense->delete();

            $this->alert('success', 'Successfully Deleted Expense', [
                'position' => 'center',
                'timer' => '3000',
                'toast' => false,
                'text' => 'The expense has been deleted.',
            ]);
        } else {
            $this->alert('error', 'Cannot Delete Expense', [
                'position' => 'center',
                'timer' => '3000 ',
                'toast' => false,
                'text' => 'The expense does not exist or has been already deleted.',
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
        return view('livewire.trucking.trucking-expenses', compact('trucking', 'expenses'));
    }
}
