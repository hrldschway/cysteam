<?php

namespace App\Http\Livewire\Customer\Pricing;

use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer;
    public $pricingId;
    public $pricingName;

    protected function rules()
    {
        return [
            'pricingId' => ['bail', 'required', 'exists:pricings,id']
        ];
    }

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);

        if ($this->customer->pricing) {
            $this->pricingId = $this->customer->pricing->id;
            $this->pricingName = $this->customer->pricing->name;
        }
    }

    public function attach()
    {
        $this->validate();

        $statusMessage = $this->customer->pricing ? 
        'The pricing was successfully updated.' :
        'The pricing was successfully attached.';

        $this->customer->pricing_id = $this->pricingId;
        $this->customer->save();

        $this->closeModal();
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
        return view('livewire.customer.pricing.form');
    }
}
