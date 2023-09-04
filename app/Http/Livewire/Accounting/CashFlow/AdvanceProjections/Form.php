<?php

namespace App\Http\Livewire\Accounting\CashFlow\AdvanceProjections;

use App\Models\AdvanceCashflowProjection;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $type;
    public $cashflowTemplateId;
    public $advanceCashflowProjection;

    protected function rules()
    {
        return [
            'advanceCashflowProjection.date' => ['bail', 'required', 'date'],
			'advanceCashflowProjection.inventory_withdrawal_date' => ['bail', 'nullable', 'date'],
            'advanceCashflowProjection.description' => ['bail', 'required'],
            'advanceCashflowProjection.amount' => ['bail', 'required', 'numeric', 'gt:0'],
        ];
    }

    public function mount($type, $cashflowTemplateId, $advanceCashflowProjectionId = null)
    {
        $this->type = $type;
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }
        $this->advanceCashflowProjection = AdvanceCashflowProjection::findOrNew($advanceCashflowProjectionId);

        if ($this->advanceCashflowProjection->id) {
            $this->advanceCashflowProjection->date = Carbon::parse($this->advanceCashflowProjection->date)->format('F j, Y');
			$this->advanceCashflowProjection->inventory_withdrawal_date = Carbon::parse($this->advanceCashflowProjection->inventory_withdrawal_date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->advanceCashflowProjection->id ?
        'The advance cashflow projection was successfully updated.' :
        'The advance cashflow projection was successfully created.';

        $this->advanceCashflowProjection->type = $this->type;
        $this->advanceCashflowProjection->cashflow_template_id = $this->cashflowTemplateId;
        $this->advanceCashflowProjection->date = Carbon::parse($this->advanceCashflowProjection->date)->format('Y-m-d');
		$this->advanceCashflowProjection->inventory_withdrawal_date = isset($this->advanceCashflowProjection->inventory_withdrawal_date) ?
            Carbon::parse($this->advanceCashflowProjection->inventory_withdrawal_date)->format('Y-m-d') : null;
        $this->advanceCashflowProjection->save();

        $this->advanceCashflowProjection->id = null;
        $this->advanceCashflowProjection->date = null;
		$this->advanceCashflowProjection->inventory_withdrawal_date = null;
        $this->advanceCashflowProjection->amount = null;
        $this->advanceCashflowProjection->description = null;

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.advance-projections.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.advance-projections.form');
    }
}
