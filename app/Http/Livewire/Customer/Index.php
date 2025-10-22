<?php

namespace App\Http\Livewire\Customer;

use App\Enums\ManagerCodeUsageType;
use App\Enums\ModeOfPayment;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\ManagerCode;
use App\Models\Municipality;
use App\Traits\CustomWithPagination;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination, GenerateManagerCodeUsageTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedAccount' => ['except' => 'All', 'as' => 'accountType'],
        'customerCategory' => ['except' => 'All', 'as' => 'category'],
        'selectedModeOfPayment' => ['except' => 'All', 'as' => 'modeOfPayment'],
        'municipality' => ['except' => 'All'],
        'selectedGroup' => ['except' => 'All']
    ];

    public $search;
    public $modeOfPayments;
    public $municipality = 'All';
    public $selectedAccount = 'All';
    public $customerCategory = 'All';
    public $selectedModeOfPayment = 'All';
    public $selectedGroup = 'All';
    
    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    protected function getPaginatedCustomers()
    {
        return Customer::searchCustomers($this->search)
            ->when($this->customerCategory != 'All', function ($query) {
                $query->where('customer_category_id', $this->customerCategory);
            })
            ->when($this->municipality != 'All', function ($query) {
                $query->where('municipality_id', $this->municipality);
            })
            ->when($this->selectedGroup != 'All', function ($query) {
                $query->where('customer_group_id', $this->selectedGroup);
            })
            ->when($this->selectedAccount == 'isKeyAccount', function ($query) {
                $query->where('is_key_account', 1);
            })
            ->when($this->selectedAccount == 'isLocalAccount', function ($query) {
                $query->where('is_key_account', 0);
            })
            ->when(in_array($this->selectedModeOfPayment, ModeOfPayment::getValues()), function ($query) {
                $query->where('mode_of_payment', $this->selectedModeOfPayment);
            })
            ->orderBy('company')
            ->paginate(15);
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, [
            'search',
            'selectedModeOfPayment',
            'selectedAccount',
            'municipality',
            'customerCategory',
            'selectedGroup'
        ])) {
            $this->resetPage();
        }
    }

    public function confirmDeleteCustomer(int $customerId)
    {
        $customer = Customer::find($customerId);
        $this->dispatchBrowserEvent('delete-customer-password-input', compact('customer'));
    }

    public function deleteCustomer(Customer $customer)
    {
        $customer->delete();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The customer was successfully deleted.',
        ]);
    }

    public function validateUserPassword(int $customerId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($customerId, $data)
    {
        $customer = Customer::find($customerId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($customer, $managerCode, ManagerCodeUsageType::DELETE);

        return null; // Validation passed
    }

    public function mount()
    {
        $this->modeOfPayments = collect(ModeOfPayment::getValues())->prepend('All');
    }

    public function render()
    {
        $customerCategories = CustomerCategory::whereHas('customers')->get();
        $municipalities = Municipality::whereHas('customers')->get();
        $customers = $this->getPaginatedCustomers();

        return view('livewire.customer.index', compact('customers', 'customerCategories', 'municipalities'));
    }
}
