<?php

namespace App\Http\Livewire\Supplier\Tabs\SupplierItems;

use App\Models\Supplier;
use App\Models\SupplierItem as SupplierItemModel;
use App\Traits\HistoryTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, HistoryTrait;

    public $supplier;
    public $supplierItemId;
    public $itemName;
    public $itemId, $price, $remarks;

    protected function getRules()
    {
        return [
            'itemId' => ['bail', 'required', 'exists:items,id', function ($attribute, $value, $fail) {
                $exists = SupplierItemModel::where('item_id', $this->itemId)
                    ->where('supplier_id', $this->supplier->id)
                    ->where('id', '!=', $this->supplierItemId)
                    ->exists();
                if ($exists) $fail('The item is already selected.');
            }],
            'price' => ['bail', 'required', 'numeric'],
            'remarks' => ['bail', 'nullable']
        ];
    }

    protected function getMessages()
    {
        return [
            'itemId.required' => 'The item field is required.',
            'supplierItem.price.required' => 'The price field is required.',
            'supplierItem.price.numeric' => 'Please enter a valid value.',
        ];
    }

    public function mount($supplierId, $supplierItemId = null)
    {
        $this->supplier = Supplier::find($supplierId);
        $this->supplierItemId = $supplierItemId;

        if ($this->supplierItemId) {
            $supplierItem = SupplierItemModel::find($this->supplierItemId);
            $this->itemName = $supplierItem->item->name;
            $this->itemId = $supplierItem->item_id;
            $this->price = $supplierItem->price;
            $this->remarks = $supplierItem->remarks;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->supplierItemId ?
        'The supplier item was successfully updated.' :
        'The supplier item was successfully created.';

        $supplierItem = SupplierItemModel::updateOrCreate(['id' => $this->supplierItemId], [
            'supplier_id' => $this->supplier->id,
            'item_id' => $this->itemId,
            'price' => $this->price,
            'remarks' => $this->remarks,
            'discount' => 0
        ]);

        $this->generateSupplierItemHistory($supplierItem);

        $this->closeModal();
        $this->emitTo('supplier.tabs.supplier-items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.supplier.tabs.supplier-items.form');
    }
}
