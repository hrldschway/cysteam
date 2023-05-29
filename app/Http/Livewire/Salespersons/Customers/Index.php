<?php

namespace App\Http\Livewire\Salespersons\Customers;

use App\Models\Customer;
use App\Models\CustomerSalesperson;
use App\Models\Salesperson;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use App\Models\SyncFirestore;
use Illuminate\Support\Arr;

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

    public function getListeners()
    {
        return [
            'detachCustomer'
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

		$customerSalesperson = CustomerSalesperson::where('customer_id', $this->customer_id)->first();
		if ($customerSalesperson) {
			$syncFirestore = new SyncFirestore();
			$syncFirestore->source_id = $customerSalesperson->id;
			$syncFirestore->source_type = get_class($customerSalesperson);
			$syncFirestore->event = 'create';
			$syncFirestore->is_sync = 0;
			$syncFirestore->save();
		}
		
        session()->flash('message', '');
        $this->closeModal();
    }

    public function detach(Customer $customer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Detach Customer',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachCustomer',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Detach',
            'reverseButtons' => true,
            'data' => ['customer' => $customer->id]
        ]);
    }

    public function detachCustomer($data)
    {
        if ($customer = Customer::find(Arr::get($data, 'data.customer'))) {
			$customerSalesperson = CustomerSalesperson::where('customer_id', $customer->id)->first();
			if ($customerSalesperson) {
				$syncFirestore = new SyncFirestore();
				$syncFirestore->source_id = $customerSalesperson->id;
				$syncFirestore->source_type = get_class($customerSalesperson);
				$syncFirestore->event = 'delete';
				$syncFirestore->is_sync = 0;
				$syncFirestore->save();
			}

            $salesperson = Salesperson::find($this->salespersonId);
            $salesperson->customers()->updateExistingPivot($customer->id, ['deleted_at' => now()]);
			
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

        $customers = $salesperson->customers()->searchCustomers($this->search)
            ->whereNull('customer_salesperson.deleted_at')
                ->latest()->paginate();

        return view('livewire.salespersons.customers.index', compact('customers'));
    }
}
