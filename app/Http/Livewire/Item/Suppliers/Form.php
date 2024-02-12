<?php

namespace App\Http\Livewire\Item\Suppliers;

use App\Models\Item;
use App\Models\SupplierItem;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $item;
    public $supplierItem;
    public $supplierItemName;

    protected function rules()
    {
        return [
            'supplierItem.supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'supplierItem.price' => ['bail', 'required', 'numeric', 'min:0'],
            'supplierItem.remarks' => ['bail', 'nullable']
        ];
    }

    public function mount($itemId, $supplierItemId = null)
    {
        $this->item = Item::find($itemId);
        $this->supplierItem = SupplierItem::findOrNew($supplierItemId);

        if ($this->supplierItem->id) {
            $this->supplierItemName = $this->supplierItem->item->name;
        }
    }

    public function save()
    {
        $this->validate();
        
        $this->supplierItem->item_id = $this->item->id;
        $this->supplierItem->discount = 0;
        $this->supplierItem->save();
        
        $this->closeModal();
        $this->emitTo('item.suppliers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The size was successfully attached.',
        ]);
    }

    public function render()
    {
        return view('livewire.item.suppliers.form');
    }
}
