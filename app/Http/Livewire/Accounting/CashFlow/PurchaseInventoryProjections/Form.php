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
    public $purchaseInventoryProjection;

    protected function rules()
    {
        return [
            'purchaseInventoryProjection.description' => ['bail', 'required'],
            'purchaseInventoryProjection.value' => ['bail', 'required', 'numeric', 'gt:0'],
            'purchaseInventoryProjection.date' => ['bail', 'required', 'date'],
			'purchaseInventoryProjection.is_confirmed' => ['bail', 'boolean'],
        ];
    }

    public function mount($cashflowTemplateId, $purchaseInventoryProjectionId = null)
    {
        $this->purchaseInventoryProjection = PurchaseInventoryProjection::findOrNew($purchaseInventoryProjectionId);
        if ($cashflowTemplateId != 'Default') {
            $this->cashflowTemplateId = $cashflowTemplateId;
        } else {
            $this->cashflowTemplateId = null;
        }

        if ($this->purchaseInventoryProjection->id) {
            $this->purchaseInventoryProjection->date = Carbon::parse($this->purchaseInventoryProjection->date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->purchaseInventoryProjection->id ?
        'The purchase inventory projection was successfully updated.' :
        'The purchase inventory projection was successfully created.';

        $this->purchaseInventoryProjection->cashflow_template_id = $this->cashflowTemplateId;
        $this->purchaseInventoryProjection->date = Carbon::parse($this->purchaseInventoryProjection->date)->format('Y-m-d');
        $this->purchaseInventoryProjection->save();

        $this->purchaseInventoryProjection->id = null;
        $this->purchaseInventoryProjection->date = null;
        $this->purchaseInventoryProjection->value = null;
        $this->purchaseInventoryProjection->description = null;
        $this->purchaseInventoryProjection->is_confirmed = 0;

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->emitTo('accounting.cash-flow.purchase-inventory-projections.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.purchase-inventory-projections.form');
    }
}
