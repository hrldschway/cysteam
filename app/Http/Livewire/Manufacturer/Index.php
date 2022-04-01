<?php

namespace App\Http\Livewire\Manufacturer;

use App\Models\Manufacturer;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;    
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;

    public $isModal = false;

    public $manufacturerId, $name;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required', 'unique:manufacturers,name,' . $this->manufacturerId],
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
            'manufacturerId',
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

    public function openEditModal($manufacturerId)
    {
        $this->reset('isButtonEnabled');

        $manufacturer = Manufacturer::find($manufacturerId);
        $this->manufacturerId = $manufacturerId;

        $this->name = $manufacturer->name;

        $this->isModal = true;
    }

    public function confirm($manufacturerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['manufacturerId' => $manufacturerId]);
    }
    
    public function confirmDelete($manufacturerId)
    {
        session()->flash('message', 'Manufacturer was deleted!');

        Manufacturer::find($manufacturerId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        Manufacturer::updateOrCreate(['id' => $this->manufacturerId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->manufacturerId ? 'Manufacturer was updated.' : 'Manufacturer was created.');
        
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
        $manufacturers = Manufacturer::searchManufacturers($this->search)->latest()->paginate();

        return view('livewire.manufacturer.index', compact('manufacturers'));
    }
}
