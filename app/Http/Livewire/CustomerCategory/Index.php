<?php

namespace App\Http\Livewire\CustomerCategory;

use App\Models\CustomerCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $customerCategoryId;

    public $category;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'category' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->category = '';
        $this->customerCategoryId = '';
        $this->isButtonEnabled = '';
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        CustomerCategory::updateOrCreate(['id' => $this->customerCategoryId], [
            'category' => $this->category,
        ]);

        session()->flash('message', $this->customerCategoryId ? 'Customer Category was updated.' : 'Customer Category was created.');

        $this->isButtonEnabled = false;

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($customerCategoryId)
    {
        $this->reset('isButtonEnabled');
        
        $customerCategory = CustomerCategory::find($customerCategoryId);
        $this->customerCategoryId = $customerCategoryId;

        $this->category = $customerCategory->category;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($customerCategoryId)
    {
        session()->flash('message', 'Customer Category was deleted!');

        CustomerCategory::find($customerCategoryId)->delete();
    }

    public function confirm($customerCategoryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerCategoryId' => $customerCategoryId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $customerCategories = CustomerCategory::searchCustomerCategories($this->search)->latest()->paginate(15);

        return view('livewire.customer-category.index', compact('customerCategories'));
    }
}
