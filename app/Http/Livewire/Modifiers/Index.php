<?php

namespace App\Http\Livewire\Modifiers;

use App\Models\Modifier;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $modifierId, $name;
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
            'modifierId',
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

    public function openEditModal($modifierId)
    {
        $this->reset('isButtonEnabled');

        $modifier = Modifier::find($modifierId);
        $this->modifierId = $modifierId;

        $this->name = $modifier->name;

        $this->isModal = true;
    }

    public function confirm($modifierId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['modifierId' => $modifierId]);
    }
    
    public function confirmDelete($modifierId)
    {
        session()->flash('message', 'Modifier was deleted!');

        Modifier::find($modifierId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Modifier::updateOrCreate(['id' => $this->modifierId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->modifierId ? 'Modifier was updated.' : 'Modifier was created.');
        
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
        $modifiers = Modifier::where('name', 'LIKE', '%' . $this->search . '%')->paginate();

        return view('livewire.modifiers.index', compact('modifiers'));
    }
}
