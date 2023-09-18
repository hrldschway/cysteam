<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Models\InventoryCountDiscrepancy;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdatePriceForm extends ModalComponent
{
    use LivewireAlert;

    public $inventoryCountDiscrepancy;
    public $purchasePrice;

    protected function rules()
    {
        return [
            'purchasePrice' => ['bail', 'required', 'numeric', 'gt:0']
        ];
    }

    public function mount($inventoryCountDiscrepancyId)
    {
        $this->inventoryCountDiscrepancy = InventoryCountDiscrepancy::find($inventoryCountDiscrepancyId);

        if ($this->inventoryCountDiscrepancy->inventory && $this->inventoryCountDiscrepancy->inventory->purchase_price) {
            $this->purchasePrice = $this->inventoryCountDiscrepancy->inventory->purchase_price;
        }
    }

    public function update()
    {
        $this->validate();

        $inventory = $this->inventoryCountDiscrepancy->inventory;
        $inventory->purchase_price = $this->purchasePrice;
        $inventory->save();

        $this->closeModal();
        $this->emitTo('inventory-count-discrepancies.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The Cost for ' 
            . $this->inventoryCountDiscrepancy->item->name . ($this->inventoryCountDiscrepancy->item->brand 
                    ? ' (' . object_get($this->inventoryCountDiscrepancy->item->brand, 'name', null) . ')' 
                    : null)
            . ' was updated!'
        ]);
    }

    public function render()
    {
        return view('livewire.inventory-count-discrepancies.update-price-form');
    }
}
