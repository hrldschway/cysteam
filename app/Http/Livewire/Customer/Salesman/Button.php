<?php

namespace App\Http\Livewire\Customer\Salesman;

use App\Models\Customer;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Button extends Component
{
    use LivewireAlert;

    public $customer;

    public function getListeners()
    {
        return [
            'refresh',
            'detach'
        ];
    }

    public function refresh()
    {
        $refresh;
    }

    public function detach()
    {
        $this->customer->salesperson_id = null;
        $this->customer->save(); 

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The salesperson has been detached.',
        ]);
    }

    public function mount($customerId)
    {
        $this->customer = Customer::find($customerId);
    }

    public function render()
    {
        return view('livewire.customer.salesman.button');
    }
}
