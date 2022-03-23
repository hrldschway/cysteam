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
            'name' => ['bail', 'required', 'unique:shelves,name'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->shelveId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Shelve::updateOrCreate(['id' => $this->shelveId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->shelveId ? 'Shelves was updated.' : 'Shelves was created.');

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

    public function openEditModal($shelveId)
    {
        $shelve = Shelve::find($shelveId);
        $this->shelveId = $shelveId;

        $this->name = $shelve->name;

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

    public function confirmDelete($shelveId)
    {
        session()->flash('message', 'Shelve was deleted!');

        Shelve::find($shelveId)->delete();
    }

    public function confirm($shelveId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['shelveId' => $shelveId]);
    }

    public function render()
    {
        $shelves = Shelve::searchShelves($this->search)->latest()->paginate(15);

        return view('livewire.shelves.index', compact('shelves'));
    }
}
