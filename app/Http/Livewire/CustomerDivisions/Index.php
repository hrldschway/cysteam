<?php

namespace App\Http\Livewire\CustomerDivisions;

use App\Models\CustomerDivision;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $customerDivisionId, $name;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
        ];
    }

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
            'name',
            'customerDivisionId',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }

    public function openEditModal($customerDivisionId)
    {
        $this->reset('isButtonEnabled');

        $customerDivision = CustomerDivision::find($customerDivisionId);
        $this->customerDivisionId = $customerDivisionId;

        $this->name = $customerDivision->name;

        $this->isModal = true;
    }

    public function confirm($customerDivisionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['customerDivisionId' => $customerDivisionId]);
    }

    public function confirmDelete($customerDivisionId)
    {
        session()->flash('message', 'Division was deleted!');

        CustomerDivision::find($customerDivisionId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        CustomerDivision::updateOrCreate(['id' => $this->customerDivisionId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->customerDivisionId ? 'Division was updated.' : 'Division was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $customerDivisions = CustomerDivision::searchCustomerDivisions($this->search)->latest()->paginate(15);

        return view('livewire.customer-divisions.index', compact('customerDivisions'));
    }
}
