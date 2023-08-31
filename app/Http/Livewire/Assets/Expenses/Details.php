<?php

namespace App\Http\Livewire\Assets\Expenses;

use App\Models\AccountTitle;
use App\Models\Asset;
use App\Models\Expense;
use App\Services\Accounting\AccountingTransactionService;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Details extends Component
{
    use LivewireAlert, PayableTransactionTrait;

    public $asset;
    public $expense;

    protected function getListeners()
    {
        return [
            'submitExpense'
        ];
    }

    public function mount($assetId, $expenseId)
    {
        $this->asset = Asset::find($assetId);
        $this->expense = Expense::find($expenseId);
    }

    public function submit(Expense $expense)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Submit Expense',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'submitExpense',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Submit',
            'reverseButtons' => true,
            'data' => ['expense' => $expense->id]
        ]);
    }

    public function submitExpense($data)
    {
        if ($expense = Expense::find(Arr::get($data, 'data.expense'))) {

            $this->createPayableTransaction($expense, $expense->supplier->payable->id, $expense->amount, 'add');
    
            $expense->is_submitted = 1;
            $expense->save();

            foreach($expense->expenseDistributions as $expenseDistribution) {
                $expenseDistribution->expense_at = $expense->expense_at;
                $expenseDistribution->save();
            }
            
            $accountingTransactionService = new AccountingTransactionService;
            $accountingTransactionService->create($expense, 'create', $expense->expense_at);

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The expense was successfully submitted.',
            ]);
        }
    }

    public function render()
    {
        $accountTitles = AccountTitle::all();

        return view('livewire.assets.expenses.details', 
            compact('accountTitles'));
    }
}
