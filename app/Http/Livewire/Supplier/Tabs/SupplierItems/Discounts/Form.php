<?php

namespace App\Http\Livewire\Supplier\Tabs\SupplierItems\Discounts;

use App\Models\SupplierItem;
use App\Models\SupplierItemDiscount;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $supplierItem;
    public $supplierItemDiscount;

    protected function rules()
    {
        return [
            'supplierItemDiscount.discount' => ['bail', 'required', 'numeric', 'gt:0'],
            'supplierItemDiscount.is_percentage' => ['bail', 'boolean'],
            'supplierItemDiscount.description' => ['bail', 'required']
        ]; 
    }

    public function mount($supplierItemId, $supplierItemDiscountId = null)
    {
        $this->supplierItem = SupplierItem::find($supplierItemId);
        $this->supplierItemDiscount = SupplierItemDiscount::findOrNew($supplierItemDiscountId);
        
        if (!$this->supplierItemDiscount->id) {
            $this->supplierItemDiscount->is_percentage = true;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->supplierItemDiscount->id ?
        'The supplier item discount was successfully updated.' :
        'The supplier item discount was successfully created.';

        $this->supplierItemDiscount->supplier_item_id = $this->supplierItem->id;
        $this->supplierItemDiscount->save();

        $this->closeModal();
        $this->emitTo('supplier.tabs.supplier-items.discounts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.supplier.tabs.supplier-items.discounts.form');
    }
}
