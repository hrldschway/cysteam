<?php

namespace App\Http\Livewire\Customer\Salesman;

use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer;

    public $salesperson_id;

    public $selectedSalesperson;

    protected function rules()
    {
        return ['selectedSalesperson' => ['bail', 'required']];
    }

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
    }

    public function attachSalesperson()
    {
        $this->customer->salesperson_id = $this->selectedSalesperson;
        $this->customer->save();

        $this->closeModal();
        $this->emitTo('customer.salesman.button', 'refresh');

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The salesperson has been created.',
        ]);
    }
    
    public function render()
    {
        return view('livewire.customer.salesman.form');
    }
}
