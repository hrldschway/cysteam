<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public $isModal = false;

    public $warehouseId;
    public $name;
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

    private function resetForm()
    {
        $this->reset(['name', 'warehouseId', 'isButtonEnabled']);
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

    public function openEditModal($warehouseId)
    {
        $this->reset('isButtonEnabled');

        $warehouse = Warehouse::find($warehouseId);
        $this->warehouseId = $warehouseId;

        $this->name = $warehouse->name;

        $this->isModal = true;
    }

    public function confirm($warehouseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['warehouseId' => $warehouseId]);
    }
    
    public function confirmDelete($warehouseId)
    {
        session()->flash('message', 'Warehouse was deleted!');

        Warehouse::find($warehouseId)->delete();
        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Warehouse::updateOrCreate(['id' => $this->warehouseId], [
            'name' =>  $validated['name'],
        ]);

        session()->flash('message', $this->warehouseId ? 'Warehouse was updated.' : 'Warehouse was created.');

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
        $warehouses = Warehouse::searchWarehouses($this->search)->latest()->paginate(15);

        return view('livewire.warehouse.index', compact('warehouses'));
    }
}
