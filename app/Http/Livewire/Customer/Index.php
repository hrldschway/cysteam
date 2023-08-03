<?php

namespace App\Http\Livewire\Customer;

use App\Enums\ModeOfPayment;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Municipality;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $modeOfPayments;

    public $search;

    public $customerCategory = 'All';

    public $municipality = 'All';

    public $selectedModeOfPayment = 'All';

    public $selectedAccount = 'All';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'selectedAccount' => ['except' => '', 'as' => 'accountType'],
        'customerCategory' => ['except' => '', 'as' => 'category'],
        'selectedModeOfPayment' => ['except' => '', 'as' => 'modeOfPayment'],
        'municipality' => ['except' => '']
    ];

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

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedModeOfPayment(): void
    {
        $this->resetPage();
    }

    public function confirmDelete($customerId)
    {
        session()->flash('status', 'Customer was deleted!');

        Customer::find($customerId)->delete();
    }

    public function confirm($customerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerId' => $customerId]);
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
