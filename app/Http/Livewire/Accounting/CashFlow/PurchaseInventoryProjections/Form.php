<?php

namespace App\Http\Livewire\Accounting\CashFlow\PurchaseInventoryProjections;

use App\Models\PurchaseInventoryProjection;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $type;
    public $cashflowTemplateId;
    public $description, $value, $date, $isConfirmed;

    protected function rules()
    {
        return [
            'description' => ['bail', 'required'],
            'value' => ['bail', 'required', 'numeric', 'gt:0'],
            'date' => ['bail', 'required', 'date'],
			'isConfirmed' => ['bail', 'boolean'],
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

        $purchaseInventoryProjection = new PurchaseInventoryProjection();
        $purchaseInventoryProjection->cashflow_template_id = $this->cashflowTemplateId;
        $purchaseInventoryProjection->description = $this->description;
        $purchaseInventoryProjection->value = $this->value;
        $purchaseInventoryProjection->is_confirmed = $this->isConfirmed;
        $purchaseInventoryProjection->date = Carbon::parse($this->date)->format('Y-m-d');
        $purchaseInventoryProjection->save();

        $purchaseInventoryProjection->id = null;
        $this->resetInputs();

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.purchase-inventory-projections.index', 'refresh');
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
        $this->isConfirmed = 0;
        $this->dispatchBrowserEvent('reset-datepicker');
    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.purchase-inventory-projections.form');
    }
}
