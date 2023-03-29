<?php

namespace App\Http\Livewire\Salespersons\Customers;

use App\Models\Customer;
use App\Models\CustomerSalesperson;
use App\Models\Salesperson;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $search;

    public $salespersonId;

    public $isModal = false;

    public $customer_id;

    protected function rules()
    {
        return [
            'customer_id' => ['bail', 'required', function ($attribute, $value, $fail) {
                if ($this->checkIfExistsInPivotTable($value)) {
                    $fail('The customer is already attached.');
                }
            }]
        ];
    }

    public function checkIfExistsInPivotTable($customerId)
    {
        return CustomerSalesperson::where('customer_id', $customerId)->exists();
    }

    public function mount($salespersonId)
    {
        $this->salespersonId = $salespersonId;
    }

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    } 
    
    private function resetForm()
    {
        $this->reset([
            'customer_id'
        ]);
    }

    public function closeModal()
    {
        $this->isModal = false;

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        $this->resetForm();
    }

    public function openAttachModal()
    {
        $this->resetForm();
        $this->getCustomers();
        $this->isModal = true;
    }

    public function updatedCustomerId()
    {
        $this->validate(['customer_id' => [
                function ($attribute, $value, $fail) {
                    if ($this->checkIfExistsInPivotTable($value)) {
                        $fail('The customer is already attached.');
                    }
                }
            ]
        ]);
    }

    public function attachCustomer()
    {
        $this->validate();
        $salesperson = Salesperson::find($this->salespersonId);
        $salesperson->customers()->attach($this->customer_id);
        session()->flash('message', '');
        $this->closeModal();
    }

    public function detachCustomer($customerId)
    {
        $customer = Customer::find($customerId);
        if ($customer) {
            $salesperson = Salesperson::find($this->salespersonId);
            $salesperson->customers()->detach($customer->id);
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Customer has been detached.',
            ]);
        }
    }

    public function render()
    {
        $salesperson = Salesperson::find($this->salespersonId);

        $customers = $salesperson->customers()->searchCustomers($this->search)->latest()->paginate();

        return view('livewire.salespersons.customers.index', compact('customers'));
    }
}
