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
        $this->name = '';
        $this->warehouseId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Warehouse::updateOrCreate(['id' => $this->warehouseId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->warehouseId ? 'Warehouse was updated.' : 'Warehouse was created.');

        $this->resetForm();

        $this->isButtonEnabled = false;
        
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

    public function openEditModal($warehouseId)
    {
        $warehouse = Warehouse::find($warehouseId);
        $this->warehouseId = $warehouseId;

        $this->name = $warehouse->name;

        $this->isModal = true;
    }

    public function confirmDelete($warehouseId)
    {
        session()->flash('message', 'Warehouse was deleted!');

        Warehouse::find($warehouseId)->delete();
    }

    public function confirm($warehouseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['warehouseId' => $warehouseId]);
    }
    
    public function render()
    {
        $warehouses = Warehouse::searchWarehouses($this->search)->latest()->paginate(15);

        return view('livewire.warehouse.index', compact('warehouses'));
    }
}
