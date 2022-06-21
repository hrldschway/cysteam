<?php

namespace App\Http\Livewire\Shelves;

use App\Models\Shelve;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;
    public $shelveId;
    public $name;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required', 'unique:shelves,name,' . $this->shelveId],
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
        $this->reset(['name', 'shelveId', 'isButtonEnabled']);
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

    public function openEditModal($shelveId)
    {
        $this->reset('isButtonEnabled');

        $shelve = Shelve::find($shelveId);
        $this->shelveId = $shelveId;

        $this->name = $shelve->name;

        $this->isModal = true;
    }

    public function confirm($shelveId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['shelveId' => $shelveId]);
    }
    
    public function confirmDelete($shelveId)
    {
        session()->flash('message', 'Shelve was deleted!');

        Shelve::find($shelveId)->delete();
        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Shelve::updateOrCreate(['id' => $this->shelveId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->shelveId ? 'Shelves was updated.' : 'Shelves was created.');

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
        $shelves = Shelve::searchShelves($this->search)->latest()->paginate(15);

        return view('livewire.shelves.index', compact('shelves'));
    }
}
