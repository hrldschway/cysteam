<?php

namespace App\Http\Livewire\Customer\Salesman;

use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer;

    public $salesman_id;

    public $selectedSalesman;

    protected function rules()
    {
        return ['selectedSalesman' => ['bail', 'required']];
    }

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
    }

    public function attachSalesman()
    {
        $this->customer->salesman_id = $this->selectedSalesman;
        $this->customer->save();

        $this->closeModal();
        $this->emitTo('customer.salesman.button', 'refresh');

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The salesman has been created.',
        ]);
    }
    
    public function render()
    {
        return view('livewire.customer.salesman.form');
    }
}
