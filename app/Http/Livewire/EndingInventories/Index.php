<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use App\Models\Inventory;
use App\Models\ReceiptEntry;
use App\Models\GeneralInventory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $isModal = false;

    public $endingInventoryId;

    public $user_id, $requested_at, $description;

    protected function rules()
    {
        return [
            'requested_at' => ['date', 'required'],
            'description' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->requested_at = '';
        $this->description = '';
        $this->endingInventoryId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        EndingInventory::updateOrCreate(['id' => $this->endingInventoryId], [
            'requested_at' => $this->requested_at,
            'description' => $this->description,
            'user_id' => auth()->user()->id
        ]);

        session()->flash('message', $this->endingInventoryId ? 'Department was updated.' : 'Department was created.');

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

    public function openEditModal($endingInventoryId)
    {
        $endingInventory = EndingInventory::find($endingInventoryId);
        $this->endingInventoryId = $endingInventoryId;

        $this->requested_at = $endingInventory->requested_at;
        $this->description = $endingInventory->description;

        $this->isModal = true;
    }

    public function confirmDelete($endingInventoryId)
    {
        session()->flash('message', 'Ending Inventory was deleted!');

        EndingInventory::find($endingInventoryId)->delete();
    }

    public function confirm($endingInventoryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['endingInventoryId' => $endingInventoryId]);
    }

    public function render()
    {
        $endingInventories = EndingInventory::orderByDesc('requested_at')->paginate();

        return view('livewire.ending-inventories.index', compact('endingInventories'));
    }
}
