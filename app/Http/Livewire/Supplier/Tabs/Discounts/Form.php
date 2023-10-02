<?php

namespace App\Http\Livewire\Supplier\Tabs\Discounts;

use App\Models\Supplier;
use App\Models\SupplierDiscount;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $supplier;
    public $supplierDiscountId;
    public $discount, $description, $isPercentage = 1;

    protected function getRules()
    {
        return [
            'discount' => ['bail', 'required', 'numeric'],
            'description' => ['bail', 'required'],
            'isPercentage' => ['bail', 'boolean'],
        ];
    }

    public function mount($supplierId, $supplierDiscountId = null)
    {
        $this->supplier = Supplier::find($supplierId);
        $this->supplierDiscountId = $supplierDiscountId;

        if ($this->supplierDiscountId) {
            $supplierDiscount = SupplierDiscount::find($this->supplierDiscountId);
            $this->discount = $supplierDiscount->discount;
            $this->description = $supplierDiscount->description;
            $this->isPercentage = $supplierDiscount->is_percentage;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->supplierDiscountId ?
        'The supplier discount was successfully updated.' :
        'The supplier discount was successfully created.';

        SupplierDiscount::updateOrCreate(['id' => $this->supplierDiscountId], [
            'supplier_id' => $this->supplier->id,
            'discount' => $this->discount,
            'description' => $this->description,
            'is_percentage' => $this->isPercentage
        ]);

        $this->closeModal();
        $this->emitTo('supplier.tabs.discounts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.supplier.tabs.discounts.form');
    }
}
