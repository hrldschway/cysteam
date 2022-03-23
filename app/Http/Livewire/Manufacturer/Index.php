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

    public $manufacturerId ;

    public $name;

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

    private function resetForm()
    {
        $this->name = '';
        $this->manufacturerId = '';
    }

    public function store()
    {
        $this->validate();

        Manufacturer::updateOrCreate(['id' => $this->manufacturerId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->manufacturerId ? 'Manufacturer was updated.' : 'Manufacturer was created.');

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

    public function openEditModal($manufacturerId)
    {
        $manufacturer = Manufacturer::find($manufacturerId);
        $this->manufacturerId = $manufacturerId;

        $this->name = $manufacturer->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmDelete($manufacturerId)
    {
        session()->flash('message', 'Manufacturer was deleted!');

        Manufacturer::find($manufacturerId)->delete();
    }

    public function confirm($manufacturerId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['manufacturerId' => $manufacturerId]);
    }

    public function render()
    {
        $manufacturers = Manufacturer::searchManufacturers($this->search)->latest()->paginate();

        return view('livewire.manufacturer.index', compact('manufacturers'));
    }
}
