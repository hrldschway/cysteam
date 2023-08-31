<?php

namespace App\Http\Livewire\Assets\Expenses;

use App\Models\Expense;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $assetId;
    public $expense;
    public $supplierName;

    protected function rules()
    {
        return [
            'expense.supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'expense.reference' => ['bail', 'required'],
            'expense.particulars' => ['bail', 'required'],
            'expense.expense_at' => ['bail', 'required', 'date']
        ];
    }

    public function mount($assetId, $expenseId = null)
    {
        $this->assetId = $assetId;
        $this->expense = Expense::findOrNew($expenseId);

        if ($this->expense->id) {
            $this->supplierName = $this->expense->supplier->name;
            $this->expense->expense_at = 
                Carbon::parse($this->expense->expense_at)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->expense->id ?
        'The asset expense was successfully updated.' :
        'The asset expense was successfully created.';

        $this->expense->asset_id = $this->assetId;
        $this->expense->user_id = auth()->user()->id;
        $this->expense->expense_at = 
            Carbon::parse($this->expense->expense_at)->format('Y-m-d');
        $this->expense->save();

        $this->closeModal();
        $this->emitTo('assets.expenses.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.assets.expenses.form');
    }
}
