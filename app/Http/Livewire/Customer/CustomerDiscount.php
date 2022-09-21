<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use App\Models\CustomerDiscount as ModelsCustomerDiscount;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerDiscount extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $customerId;
    public $isCreateModal = false;
    public $isEditModal = false;
    public $isButtonEnabled = true;

    public $customerDiscountId, $discount, $notes;

    public $is_percentage = true;

    protected $rules = [
        'discount' => ['required', 'numeric', 'gt:0'],
        'is_percentage' => ['bail', 'boolean', 'required'],
        'notes' => ['required']
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'customerDiscountId',
            'discount',
            'is_percentage',
            'notes',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        
        $this->isCreateModal = true;
    }

    public function openEditModal(ModelsCustomerDiscount $customerDiscount)
    {
        $this->resetForm();

        $this->customerDiscountId = $customerDiscount->id;
        $this->discount = $customerDiscount->discount;
        $this->is_percentage = $customerDiscount->is_percentage;
        $this->notes = $customerDiscount->notes;
        
        $this->isEditModal = true;
    }

    public function closeModal()
    {
        $this->isCreateModal = false;
        $this->isEditModal = false;
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $customerDiscount = ModelsCustomerDiscount::updateOrCreate(
            ['id' => $this->customerDiscountId], [
                'customer_id' => $this->customerId,
                'discount' => $this->validate()['discount'],
                'is_percentage' => $this->validate()['is_percentage'],
                'notes' => $this->validate()['notes']
            ]
        );
        
        $customerDiscount->save();

        session()->flash('message', $this->customerDiscountId ? 'Customer Discount was updated.' : 'Customer Discount was created.');

        $this->isButtonEnabled = false;

        $this->closeModal();
    }

    public function confirmDeleteCustomerDiscount($customerDiscountId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteCustomerDiscount', ['customerDiscountId' => $customerDiscountId]);
    }

    public function confirmDelete(ModelsCustomerDiscount $customerDiscount)
    {
        $customerDiscount->delete();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $customer = Customer::find($this->customerId);

        $customerDiscounts = $customer->customerDiscounts($this->search)
            ->paginate();

        return view('livewire.customer.customer-discount', compact('customer', 'customerDiscounts'));
    }
}
