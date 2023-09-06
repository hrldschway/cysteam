<?php

namespace App\Http\Livewire\Accounting\CashFlow\ProjectedInventoryWithdrawals;

use App\Models\ProjectedInventoryWithdrawal;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $type;
    public $cashflowTemplateId;
    public $description, $value, $date,
        $claimedDate, $isConfirmed, $isClaimed;

    protected function rules()
    {
        return [
            'description' => ['bail', 'required'],
            'value' => ['bail', 'required', 'numeric', 'gt:0'],
            'date' => ['bail', 'required', 'date'],
            'claimedDate' => ['bail', 'nullable', 'date'],
			'isConfirmed' => ['bail', 'boolean'],
			'isClaimed' => ['bail', 'boolean'],
        ];
    }

    public function mount($cashflowTemplateId)
    {
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
    }

    public function save()
    {
        $this->validate();

        $projectedInventoryWithdrawal = new ProjectedInventoryWithdrawal();
        $projectedInventoryWithdrawal->cashflow_template_id = $this->cashflowTemplateId;
        $projectedInventoryWithdrawal->description = $this->description;
        $projectedInventoryWithdrawal->value = $this->value;
        $projectedInventoryWithdrawal->is_confirmed = $this->isConfirmed;
        $projectedInventoryWithdrawal->is_claimed = $this->isClaimed;
        $projectedInventoryWithdrawal->date = Carbon::parse($this->date)->format('Y-m-d');
        $projectedInventoryWithdrawal->claimed_date = isset($this->claimedDate) ? 
            Carbon::parse($this->claimedDate)->format('Y-m-d') : null;
        $projectedInventoryWithdrawal->save();

        $projectedInventoryWithdrawal->id = null;
        $this->resetInputs();

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.projected-inventory-withdrawals.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase inventory projection was successfully created.',
        ]);
    }

    public function resetInputs()
    {
        $this->description = null;
        $this->value = null;
        $this->date = null;
        $this->claimedDate = null;
        $this->isClaimed = 0;
        $this->isConfirmed = 0;
        $this->dispatchBrowserEvent('reset-datepicker');
    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.projected-inventory-withdrawals.form');
    }
}
