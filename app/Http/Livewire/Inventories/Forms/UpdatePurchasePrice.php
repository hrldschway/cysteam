<?php

namespace App\Http\Livewire\Inventories\Forms;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Inventory;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class UpdatePurchasePrice extends ModalComponent
{
    use LivewireAlert;

    public $inventory;
    public $previousPurchasePrice;

    protected function rules()
    {
        return [
            'inventory.purchase_price' => ['bail', 'required', 'numeric', 'gt:0']
        ];
    }

    public function mount($inventoryId)
    {
        $this->inventory = Inventory::find($inventoryId);
        $this->previousPurchasePrice = $this->inventory->purchase_price;
    }

    public function save()
    {
        $this->validate();
        
        $this->inventory->save();

        event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $this->inventory->id, $this->previousPurchasePrice, $this->inventory->purchase_price, auth()->user()->id));
        
        $this->closeModal();
        $this->emitTo('inventories.item-inventories', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The purchase price was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.inventories.forms.update-purchase-price');
    }
}
