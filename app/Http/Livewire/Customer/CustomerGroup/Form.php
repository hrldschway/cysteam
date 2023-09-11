<?php

namespace App\Http\Livewire\Customer\CustomerGroup;

use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer;
    public $customerGroupId;
    public $customerGroupName;

    protected function rules()
    {
        return [
            'customerGroupId' => ['bail', 'required', 'exists:customer_groups,id']
        ];
    }

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);

        if ($this->customer->customerGroup) {
            $this->customerGroupId = $this->customer->customer_group_id;
            $this->customerGroupName = $this->customer->customerGroup->name;
        }
    }

    public function attach()
    {
        $this->validate();

        $statusMessage = $this->customer->customerGroup ? 
        'The customer group was successfully updated.' :
        'The customer group was successfully attached.';

        $this->customer->customer_group_id = $this->customerGroupId;
        $this->customer->save();

        $this->closeModal();
        $this->emitTo('customer.index', 'refresh');
        $this->emitTo('customer.customer-details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.customer.customer-group.form');
    }
}
