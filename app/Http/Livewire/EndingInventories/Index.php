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

    public $isButtonEnabled = true;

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

        if (!$this->isButtonEnabled) {
            return;
        }

        EndingInventory::updateOrCreate(['id' => $this->endingInventoryId], [
            'requested_at' => $this->requested_at,
            'description' => $this->description,
            'user_id' => auth()->user()->id
        ]);

        session()->flash('message', $this->endingInventoryId ? 'Ending Inventory was updated.' : 'Ending Inventory was created.');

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

    public function render()
    {
        $endingInventories = EndingInventory::orderByDesc('requested_at')->paginate();

        return view('livewire.ending-inventories.index', compact('endingInventories'));
    }
}
