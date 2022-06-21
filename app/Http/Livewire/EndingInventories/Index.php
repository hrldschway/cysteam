<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $isModal = false;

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
        $this->reset([
            'requested_at',
            'description',
            'isButtonEnabled'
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

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        EndingInventory::updateOrCreate([
            'requested_at' => $validated['requested_at'],
            'description' => $validated['description'],
            'user_id' => auth()->user()->id
        ]);

        session()->flash('message', 'Ending Inventory was created.');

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
        $endingInventories = EndingInventory::orderByDesc('requested_at')->paginate();

        return view('livewire.ending-inventories.index', compact('endingInventories'));
    }
}
