<?php

namespace App\Http\Livewire\Accounting\CashFlow\AdvanceProjections;

use App\Enums\CashflowType;
use App\Models\AdvanceCashflowProjection;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $type;
    public $cashflowTemplateId;
    public $date, $inventoryWithdrawalDate, $description, $amount;

    protected function rules()
    {
        return [
            'date' => ['bail', 'required', 'date'],
			'inventoryWithdrawalDate' => ['bail', 'nullable', 'date'],
            'description' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($type, $cashflowTemplateId)
    {
        $this->type = $type;
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
    }

    public function save()
    {
        $this->validate();

        $advanceCashflowProjection = new AdvanceCashflowProjection();
        $advanceCashflowProjection->type = $this->type;
        $advanceCashflowProjection->cashflow_template_id = $this->cashflowTemplateId;
        $advanceCashflowProjection->description = $this->description;
        $advanceCashflowProjection->date = Carbon::parse($this->date)->format('Y-m-d');
        $advanceCashflowProjection->amount = $this->amount;
        if ($this->type == CashflowType::CASH_IN) {
            $advanceCashflowProjection->inventory_withdrawal_date = 
            ($this->inventoryWithdrawalDate != null && $this->inventoryWithdrawalDate != '') ?
                Carbon::parse($this->inventoryWithdrawalDate)->format('Y-m-d') : null;
        } else {
            $advanceCashflowProjection->inventory_withdrawal_date = null;
        }
        $advanceCashflowProjection->save();

        $advanceCashflowProjection->id = null;
        $this->resetInputs();

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.advance-projections.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The advance cashflow projection was successfully created.',
        ]);
    }

    public function resetInputs()
    {
        $this->date = null;
        $this->inventoryWithdrawalDate = null;
        $this->description = null;
        $this->amount = null;
        $this->dispatchBrowserEvent('reset-datepicker');
    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.advance-projections.form');
    }
}
