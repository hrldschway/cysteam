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
    public $projectedInventoryWithdrawal;

    protected function rules()
    {
        return [
            'projectedInventoryWithdrawal.description' => ['bail', 'required'],
            'projectedInventoryWithdrawal.value' => ['bail', 'required', 'numeric', 'gt:0'],
            'projectedInventoryWithdrawal.date' => ['bail', 'required', 'date'],
            'projectedInventoryWithdrawal.claimed_date' => ['bail', 'nullable', 'date'],
			'projectedInventoryWithdrawal.is_confirmed' => ['bail', 'boolean'],
			'projectedInventoryWithdrawal.is_claimed' => ['bail', 'boolean'],
        ];
    }

    public function mount($cashflowTemplateId, $projectedInventoryWithdrawalId = null)
    {
        $this->projectedInventoryWithdrawal = ProjectedInventoryWithdrawal::findOrNew($projectedInventoryWithdrawalId);
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }

        if ($this->projectedInventoryWithdrawal->id) {
            $this->projectedInventoryWithdrawal->date = Carbon::parse($this->projectedInventoryWithdrawal->date)->format('F j, Y');
        }

        if ($this->projectedInventoryWithdrawal->id && $this->projectedInventoryWithdrawal->claimed_date) {
            $this->projectedInventoryWithdrawal->claimed_date = Carbon::parse($this->projectedInventoryWithdrawal->claimed_date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->projectedInventoryWithdrawal->id ?
        'The purchase inventory projection was successfully updated.' :
        'The purchase inventory projection was successfully created.';

        $this->projectedInventoryWithdrawal->cashflow_template_id = $this->cashflowTemplateId;
        $this->projectedInventoryWithdrawal->date = Carbon::parse($this->projectedInventoryWithdrawal->date)->format('Y-m-d');
        $this->projectedInventoryWithdrawal->claimed_date = isset($this->projectedInventoryWithdrawal->claimed_date) ? 
            Carbon::parse($this->projectedInventoryWithdrawal->claimed_date)->format('Y-m-d') : null;
        $this->projectedInventoryWithdrawal->save();

        $this->projectedInventoryWithdrawal->id = null;
        $this->projectedInventoryWithdrawal->date = null;
        $this->projectedInventoryWithdrawal->value = null;
        $this->projectedInventoryWithdrawal->description = null;
        $this->projectedInventoryWithdrawal->is_confirmed = 0;

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.projected-inventory-withdrawals.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.projected-inventory-withdrawals.form');
    }
}
