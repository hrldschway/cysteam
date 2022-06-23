<?php

namespace App\Http\Livewire\Municipality;

use App\Models\Municipality;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public $isModal = false;

    public $municipalityId ;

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
        $this->municipalityId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Municipality::updateOrCreate(['id' => $this->municipalityId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->municipalityId ? 'Municipality was updated.' : 'Municipality was created.');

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

    public function openEditModal($municipalityId)
    {
        $municipality = Municipality::find($municipalityId);
        $this->municipalityId = $municipalityId;

        $this->name = $municipality->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($municipalityId)
    {
        session()->flash('message', 'Municipality was deleted!');

        Municipality::find($municipalityId)->delete();
    }

    public function confirm($municipalityId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['municipalityId' => $municipalityId]);
    }
    public function updateSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $municipalities = Municipality::searchMunicipalities($this->search)->latest()->paginate(15);

        return view('livewire.municipality.index', compact('municipalities'));
    }
}
