<?php

namespace App\Http\Livewire\Customer\Discounts;

use App\Models\CustomerDiscount;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customerId;
    public $customerDiscount;

    protected function rules()
    {
        return [
            'customerDiscount.discount' => ['bail', 'required', 'numeric', 'gt:0'],
            'customerDiscount.is_percentage' => ['bail', 'required', 'boolean'],
            'customerDiscount.notes' => ['bail', 'required']
        ];
    }

    public function mount($customerId, $customerDiscountId = null)
    {
        $this->customerId = $customerId;
        $this->customerDiscount = CustomerDiscount::findOrNew($customerDiscountId);
        $this->customerDiscount['is_percentage'] = true;
    }

    public function create()
    {
        $this->validate();

        $statusMessage = 'Customer discount has been created.';
        if ($this->customerDiscount->id) {
            $statusMessage = 'Customer discount has been updated.';
        }

        $this->customerDiscount->customer_id = $this->customerId;
        $this->customerDiscount->discount = $this->customerDiscount->discount;
        $this->customerDiscount->is_percentage = $this->customerDiscount->is_percentage;
        $this->customerDiscount->notes = $this->customerDiscount->notes;
        $this->customerDiscount->save();

        $this->closeModal();
        $this->emitTo('customer.discounts.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.customer.discounts.form');
    }
}
