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

    public $modifierId ;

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
        $this->modifierId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Modifier::updateOrCreate(['id' => $this->modifierId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->modifierId ? 'Modifier was updated.' : 'Modifier was created.');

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

    public function openEditModal($modifierId)
    {
        $modifier = Modifier::find($modifierId);
        $this->modifierId = $modifierId;

        $this->name = $modifier->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($modifierId)
    {
        session()->flash('message', 'Modifier was deleted!');

        Modifier::find($modifierId)->delete();
    }

    public function confirm($modifierId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['modifierId' => $modifierId]);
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
