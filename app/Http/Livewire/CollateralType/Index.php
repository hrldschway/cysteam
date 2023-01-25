<?php

namespace App\Http\Livewire\CollateralType;

use App\Models\CollateralType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $collateralTypeId, $name;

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
            'collateralTypeId',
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

    public function openEditModal($collateralTypeId)
    {
        $this->reset('isButtonEnabled');

        $collateralType = CollateralType::find($collateralTypeId);
        $this->collateralTypeId = $collateralTypeId;

        $this->name = $collateralType->name;

        $this->isModal = true;
    }

    public function confirm($collateralTypeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['collateralTypeId' => $collateralTypeId]);
    }

    public function confirmDelete($collateralTypeId)
    {
        session()->flash('message', 'Collateral Type was deleted!');

        collateralType::find($collateralTypeId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        collateralType::updateOrCreate(['id' => $this->collateralTypeId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->collateralTypeId ? 'Collateral Type was updated.' : 'Collateral Type was created.');
        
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
        $collateralTypes = CollateralType::searchCollateralTypes($this->search)->latest()->paginate(15);

        return view('livewire.collateral-type.index', compact('collateralTypes'));
    }
}
