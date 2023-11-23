<?php

namespace App\Http\Livewire\Trucking\Expenses;

use App\Models\Expense;
use App\Models\Trucking;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $trucking;
    public $expense;
    public $supplierName;
    public $assetName;

    protected function rules()
    {
        return [
            'expense.supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'expense.asset_id' => ['bail', 'nullable', 'exists:assets,id'],
            'expense.reference' => ['bail', 'required'],
            'expense.particulars' => ['bail', 'required'],
            'expense.expense_at' => ['bail', 'required', 'date'],
            'expense.is_paid' => ['bail', 'boolean']
        ];
    }

    public function mount($truckingId, $expenseId = null)
    {
        $this->trucking = Trucking::find($truckingId);
        $this->expense = Expense::findOrNew($expenseId);

        if ($this->expense->id) {
            $this->supplierName = $this->expense->supplier->name;
            $this->assetName = $this->expense->asset->name;
            $this->expense->expense_at = 
                Carbon::parse($this->expense->expense_at)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->expense->id ?
        'The trucking expense was successfully updated.' :
        'The trucking expense was successfully created.';
        
        $this->expense->user_id = auth()->user()->id;
        $this->expense->trucking_id = $this->trucking->id;
        $this->expense->expense_at = 
            Carbon::parse($this->expense->expense_at)->format('Y-m-d');
        $this->expense->save();

        $this->closeModal();
        $this->emitTo('trucking.expenses.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.trucking.expenses.form');
    }
}
